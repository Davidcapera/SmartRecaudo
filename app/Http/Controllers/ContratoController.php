<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Helpers\FtpHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContratoController extends Controller
{
    /**
     * Vista para contratistas - Mis contratos
     */
    public function misContratos()
    {
        $contratos = Contrato::where('contratista_id', Auth::id())
            ->with('supervisor')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('contratista.contratos.index', compact('contratos'));
    }

    /**
     * Vista para supervisores - Contratos pendientes de aprobación
     */
    public function pendientes()
    {
        $contratos = Contrato::pendientesAprobacion()
            ->with('contratista')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('supervisor.contratos.pendientes', compact('contratos'));
    }

    /**
     * Vista para supervisores - Contratos aprobados
     */
    public function aprobados()
    {
        $contratos = Contrato::aprobados()
            ->with(['contratista', 'supervisor', 'actividades'])
            ->orderBy('fecha_aprobacion', 'desc')
            ->paginate(10);

        return view('supervisor.contratos.aprobados', compact('contratos'));
    }

    /**
     * Crear un nuevo contrato (Contratista)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:200',
            'valor' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'archivo_contrato' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
        ]);

        try {
            DB::beginTransaction();

            // Subir archivo a FTP
            $rutaArchivo = null;
            if ($request->hasFile('archivo_contrato')) {
                $rutaArchivo = FtpHelper::subirArchivo(
                    $request->file('archivo_contrato'),
                    'contratos/' . Auth::id()
                );
            }

            // Crear contrato
            $contrato = Contrato::create([
                'contratista_id' => Auth::id(),
                'nombre' => $request->nombre,
                'valor' => $request->valor,
                'descripcion' => $request->descripcion,
                'archivo_contrato' => $rutaArchivo,
                'estado' => 'pendiente_aprobacion',
            ]);

            DB::commit();

            return redirect()
                ->route('contratista.contratos.index')
                ->with('success', 'Contrato creado exitosamente y enviado para aprobación.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Eliminar archivo si se subió
            if (isset($rutaArchivo)) {
                FtpHelper::eliminarArchivo($rutaArchivo);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al crear el contrato: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar/recargar un contrato rechazado (Contratista)
     */
    public function update(Request $request, Contrato $contrato)
    {
        // Verificar que sea el propietario
        if ($contrato->contratista_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }

        // Solo se puede actualizar si está rechazado
        if ($contrato->estado !== 'rechazado') {
            return back()->with('error', 'Solo se pueden actualizar contratos rechazados.');
        }

        $request->validate([
            'nombre' => 'required|string|max:200',
            'valor' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'archivo_contrato' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $rutaArchivo = $contrato->archivo_contrato;

            // Si hay un nuevo archivo, eliminar el anterior y subir el nuevo
            if ($request->hasFile('archivo_contrato')) {
                if ($rutaArchivo) {
                    FtpHelper::eliminarArchivo($rutaArchivo);
                }
                
                $rutaArchivo = FtpHelper::subirArchivo(
                    $request->file('archivo_contrato'),
                    'contratos/' . Auth::id()
                );
            }

            // Actualizar contrato
            $contrato->update([
                'nombre' => $request->nombre,
                'valor' => $request->valor,
                'descripcion' => $request->descripcion,
                'archivo_contrato' => $rutaArchivo,
                'estado' => 'pendiente_aprobacion',
                'motivo_rechazo' => null,
                'fecha_rechazo' => null,
            ]);

            DB::commit();

            return redirect()
                ->route('contratista.contratos.index')
                ->with('success', 'Contrato actualizado y reenviado para aprobación.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el contrato: ' . $e->getMessage());
        }
    }

    /**
     * Aprobar contrato (Supervisor)
     */
    public function aprobar(Contrato $contrato)
    {
        if ($contrato->estado !== 'pendiente_aprobacion') {
            return back()->with('error', 'El contrato no está pendiente de aprobación.');
        }

        try {
            $contrato->aprobar(Auth::id());

            return redirect()
                ->route('supervisor.contratos.pendientes')
                ->with('success', 'Contrato aprobado exitosamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al aprobar el contrato: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar contrato (Supervisor)
     */
    public function rechazar(Request $request, Contrato $contrato)
    {
        $request->validate([
            'motivo_rechazo' => 'required|string|min:10',
        ]);

        if ($contrato->estado !== 'pendiente_aprobacion') {
            return back()->with('error', 'El contrato no está pendiente de aprobación.');
        }

        try {
            $contrato->rechazar(Auth::id(), $request->motivo_rechazo);

            return redirect()
                ->route('supervisor.contratos.pendientes')
                ->with('success', 'Contrato rechazado. El contratista ha sido notificado.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al rechazar el contrato: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles de un contrato
     */
    public function show(Contrato $contrato)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $contrato->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        $contrato->load([
            'contratista',
            'supervisor',
            'actividades.creador',
            'cuentasCobro',
        ]);

        $historial = \App\Models\HistorialEstado::obtenerHistorial(
            Contrato::class,
            $contrato->id
        );

        return view('contratos.show', compact('contrato', 'historial'));
    }

    /**
     * Descargar archivo del contrato
     */
    public function descargar(Contrato $contrato)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $contrato->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        if (!$contrato->archivo_contrato) {
            return back()->with('error', 'El contrato no tiene archivo adjunto.');
        }

        try {
            $archivo = FtpHelper::descargarArchivo($contrato->archivo_contrato);
            
            if (!$archivo) {
                return back()->with('error', 'No se pudo descargar el archivo.');
            }

            $nombreArchivo = basename($contrato->archivo_contrato);
            
            return response($archivo)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al descargar el archivo: ' . $e->getMessage());
        }
    }
}