<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminUsuariosController extends Controller
{
    /**
     * Constructor - Solo admin puede acceder
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Lista de todos los usuarios
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Filtros
        if ($request->filled('rol')) {
            $query->role($request->rol);
        }

        if ($request->filled('activo')) {
            $query->where('activo', $request->activo);
        }

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('apellido', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        $usuarios = $query->orderBy('created_at', 'desc')->paginate(15);
        $roles = Role::all();

        // Estadísticas
        $estadisticas = [
            'total' => User::count(),
            'activos' => User::where('activo', true)->count(),
            'inactivos' => User::where('activo', false)->count(),
            'contratistas' => User::role('contratista')->count(),
            'supervisores' => User::role('supervisor')->count(),
            'tesoreria' => User::role('tesoreria')->count(),
            'alcaldes' => User::role('alcalde')->count(),
            'admins' => User::role('admin')->count(),
        ];

        return view('admin.usuarios.index', compact('usuarios', 'roles', 'estadisticas'));
    }

    /**
     * Formulario para crear nuevo usuario
     */
    public function create()
    {
        // Roles disponibles (excluyendo contratista porque se auto-registran)
        $roles = Role::whereNotIn('name', ['contratista'])->get();
        
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Crear nuevo usuario (Supervisor, Tesorería, Alcalde, Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|max:120|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|exists:roles,name',
            'activo' => 'required|boolean',
        ]);

        // No permitir crear contratistas desde admin
        if ($request->rol === 'contratista') {
            return back()
                ->withInput()
                ->with('error', 'Los contratistas deben registrarse desde el formulario público.');
        }

        try {
            DB::beginTransaction();

            // Crear usuario
            $user = User::create([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'activo' => $request->activo,
            ]);

            // Asignar rol
            $user->assignRole($request->rol);

            DB::commit();

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuario creado exitosamente: ' . $user->nombre_completo);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Error al crear usuario: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles de un usuario
     */
    public function show(User $usuario)
    {
        $usuario->load(['roles', 'permissions']);

        // Estadísticas según el rol
        $estadisticas = [];

        if ($usuario->esContratista()) {
            $estadisticas = $usuario->getEstadisticasContratista();
        } elseif ($usuario->esSupervisor()) {
            $estadisticas = $usuario->getEstadisticasSupervisor();
        } elseif ($usuario->esTesoreria()) {
            $estadisticas = $usuario->getEstadisticasTesoreria();
        } elseif ($usuario->esAlcalde()) {
            $estadisticas = $usuario->getEstadisticasAlcalde();
        }

        // Actividad reciente
        $actividadReciente = \App\Models\HistorialEstado::where('usuario_id', $usuario->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.usuarios.show', compact('usuario', 'estadisticas', 'actividadReciente'));
    }

    /**
     * Formulario para editar usuario
     */
    public function edit(User $usuario)
    {
        $roles = Role::all();
        
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|max:120|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => 'required|exists:roles,name',
            'activo' => 'required|boolean',
        ]);

        try {
            DB::beginTransaction();

            // Actualizar datos básicos
            $usuario->update([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'email' => $request->email,
                'activo' => $request->activo,
            ]);

            // Actualizar contraseña solo si se proporcionó
            if ($request->filled('password')) {
                $usuario->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            // Actualizar rol (sincronizar = elimina roles anteriores y asigna el nuevo)
            $usuario->syncRoles([$request->rol]);

            DB::commit();

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuario actualizado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar usuario: ' . $e->getMessage());
        }
    }

    /**
     * Activar/Desactivar usuario
     */
    public function toggleActivo(User $usuario)
    {
        try {
            $nuevoEstado = !$usuario->activo;
            
            $usuario->update(['activo' => $nuevoEstado]);

            $mensaje = $nuevoEstado 
                ? 'Usuario activado exitosamente.' 
                : 'Usuario desactivado exitosamente.';

            return back()->with('success', $mensaje);

        } catch (\Exception $e) {
            return back()->with('error', 'Error al cambiar estado del usuario: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar usuario (soft delete)
     */
    public function destroy(User $usuario)
    {
        // No permitir eliminar el propio usuario
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // No permitir eliminar si tiene contratos, actividades, etc. activos
        if ($usuario->esContratista()) {
            $contratosActivos = $usuario->contratos()
                ->whereIn('estado', ['pendiente_aprobacion', 'aprobado', 'en_ejecucion'])
                ->count();

            if ($contratosActivos > 0) {
                return back()->with('error', 'No se puede eliminar. El usuario tiene contratos activos.');
            }
        }

        try {
            // Desactivar en lugar de eliminar
            $usuario->update(['activo' => false]);

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuario desactivado exitosamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar usuario: ' . $e->getMessage());
        }
    }

    /**
     * Restablecer contraseña de un usuario
     */
    public function resetPassword(Request $request, User $usuario)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $usuario->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('success', 'Contraseña restablecida exitosamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al restablecer contraseña: ' . $e->getMessage());
        }
    }

    /**
     * Dashboard de administración
     */
    public function dashboard()
    {
        $estadisticas = [
            'total_usuarios' => User::count(),
            'usuarios_activos' => User::where('activo', true)->count(),
            'usuarios_inactivos' => User::where('activo', false)->count(),
            'registros_hoy' => User::whereDate('created_at', today())->count(),
            'registros_mes' => User::whereMonth('created_at', now()->month)->count(),
        ];

        // Usuarios por rol
        $usuariosPorRol = [
            'contratistas' => User::role('contratista')->count(),
            'supervisores' => User::role('supervisor')->count(),
            'tesoreria' => User::role('tesoreria')->count(),
            'alcaldes' => User::role('alcalde')->count(),
            'admins' => User::role('admin')->count(),
        ];

        // Usuarios recientes
        $usuariosRecientes = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Actividad reciente del sistema
        $actividadReciente = \App\Models\HistorialEstado::with(['usuario'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.dashboard', compact(
            'estadisticas',
            'usuariosPorRol',
            'usuariosRecientes',
            'actividadReciente'
        ));
    }
}