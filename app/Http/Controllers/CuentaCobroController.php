<?php

namespace App\Http\Controllers;

use App\Models\CuentaCobro;
use App\Models\Actividad;
use App\Helpers\FtpHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CuentaCobroController extends Controller
{
    /**
     * Vista para contratistas - Mis cuentas de cobro
     */
    public function misCuentas()
    {
        $cuentas = CuentaCobro::where('contratista_id', Auth::id())
            ->with(['contrato', 'actividad', 'supervisor'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('contratista.cuentas_cobro.index', compact('cuentas'));
    }

    /**
     * Vista para supervisores - Cuentas pendientes de aprobación
     */
    public function pendientes()
    {
        $cuentas = CuentaCobro::pendientesSupervisor()
            ->with(['contrato', 'actividad', 'contratista'])
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('supervisor.cuentas_cobro.pendientes', compact('cuentas'));
    }

    /**
     * Formulario para crear cuenta de cobro (Contratista)
     */
    public function create(Actividad $actividad)
    {
        // Verificar que sea el contratista del contrato
        if ($actividad->contrato->contratista_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }

        // Verificar que la actividad pueda generar cuenta de cobro
        if (!$actividad->puedeGenerarCuentaCobro()) {
            return back()->with('error', 'La actividad debe estar aprobada y no debe tener una cuenta de cobro asociada.');
        }

        return view('contratista.cuentas_cobro.create', compact('actividad'));
    }

    /**
     * Crear nueva cuenta de cobro (Contratista)
     */
    public function store(Request $request)
    {
        $request->validate([
            'actividad_id' => 'required|exists:actividades,id',
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'valor' => 'required|numeric|min:0',
            'archivo_evidencia' => 'required|file|mimes:pdf,doc,docx,zip|max:20480', // 20MB
        ]);

        try {
            DB::beginTransaction();

            $actividad = Actividad::findOrFail($request->actividad_id);

            // Verificar que sea el contratista del contrato
            if ($actividad->contrato->contratista_id !== Auth::id()) {
                abort(403, 'No autorizado');
            }

            // Verificar que la actividad pueda generar cuenta de cobro
            if (!$actividad->puedeGenerarCuentaCobro()) {
                return back()->with('error', 'La actividad debe estar aprobada y no debe tener una cuenta de cobro asociada.');
            }

            // Subir archivo
            $rutaArchivo = FtpHelper::subirArchivo(
                $request->file('archivo_evidencia'),
                'cuentas_cobro/' . Auth::id()
            );

            // Crear cuenta de cobro
            $cuenta = CuentaCobro::create([
                'contrato_id' => $actividad->contrato_id,
                'actividad_id' => $actividad->id,
                'contratista_id' => Auth::id(),
                'numero_cuenta' => CuentaCobro::generarNumeroCuenta(),
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'valor' => $request->valor,
                'archivo_evidencia' => $rutaArchivo,
                'estado' => 'pendiente_supervisor',
            ]);

            DB::commit();

            return redirect()
                ->route('contratista.cuentas.index')
                ->with('success', 'Cuenta de cobro creada exitosamente. Número: ' . $cuenta->numero_cuenta);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($rutaArchivo)) {
                FtpHelper::eliminarArchivo($rutaArchivo);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al crear la cuenta de cobro: ' . $e->getMessage());
        }
    }

    /**
     * Aprobar cuenta de cobro (Supervisor)
     */
    public function aprobar(Request $request, CuentaCobro $cuenta)
    {
        if ($cuenta->estado !== 'pendiente_supervisor') {
            return back()->with('error', 'La cuenta de cobro no está pendiente de aprobación.');
        }

        $request->validate([
            'archivo_informe_cumplimiento' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
        ]);

        try {
            DB::beginTransaction();

            // Subir informe de cumplimiento de metas
            $rutaInforme = FtpHelper::subirArchivo(
                $request->file('archivo_informe_cumplimiento'),
                'informes_cumplimiento/' . $cuenta->contrato_id
            );

            // Aprobar cuenta de cobro
            $cuenta->aprobarPorSupervisor(Auth::id(), $rutaInforme);

            // Enviar a tesorería
            $cuenta->enviarATesoreria();

            DB::commit();

            return redirect()
                ->route('supervisor.cuentas.pendientes')
                ->with('success', 'Cuenta de cobro aprobada y enviada a tesorería.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($rutaInforme)) {
                FtpHelper::eliminarArchivo($rutaInforme);
            }

            return back()->with('error', 'Error al aprobar la cuenta de cobro: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar cuenta de cobro (Supervisor)
     */
    public function rechazar(Request $request, CuentaCobro $cuenta)
    {
        if ($cuenta->estado !== 'pendiente_supervisor') {
            return back()->with('error', 'La cuenta de cobro no está pendiente de aprobación.');
        }

        $request->validate([
            'motivo_rechazo' => 'required|string|min:10',
        ]);

        try {
            $cuenta->rechazarPorSupervisor(Auth::id(), $request->motivo_rechazo);

            return redirect()
                ->route('supervisor.cuentas.pendientes')
                ->with('success', 'Cuenta de cobro rechazada. El contratista ha sido notificado.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al rechazar la cuenta de cobro: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles de una cuenta de cobro
     */
    public function show(CuentaCobro $cuenta)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $cuenta->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        $cuenta->load([
            'contrato.contratista',
            'actividad',
            'supervisor',
            'ordenPago',
            'pago',
            'cuentaPorPagar',
        ]);

        $historial = \App\Models\HistorialEstado::obtenerHistorial(
            CuentaCobro::class,
            $cuenta->id
        );

        return view('cuentas_cobro.show', compact('cuenta', 'historial'));
    }

    /**
     * Descargar evidencia de cuenta de cobro
     */
    public function descargarEvidencia(CuentaCobro $cuenta)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $cuenta->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        if (!$cuenta->archivo_evidencia) {
            return back()->with('error', 'La cuenta de cobro no tiene evidencia adjunta.');
        }

        try {
            $archivo = FtpHelper::descargarArchivo($cuenta->archivo_evidencia);
            
            if (!$archivo) {
                return back()->with('error', 'No se pudo descargar el archivo.');
            }

            $nombreArchivo = basename($cuenta->archivo_evidencia);
            
            return response($archivo)
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al descargar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Descargar informe de cumplimiento
     */
    public function descargarInformeCumplimiento(CuentaCobro $cuenta)
    {
        if (!$cuenta->archivo_informe_cumplimiento) {
            return back()->with('error', 'La cuenta de cobro no tiene informe de cumplimiento adjunto.');
        }

        try {
            $archivo = FtpHelper::descargarArchivo($cuenta->archivo_informe_cumplimiento);
            
            if (!$archivo) {
                return back()->with('error', 'No se pudo descargar el archivo.');
            }

            $nombreArchivo = basename($cuenta->archivo_informe_cumplimiento);
            
            return response($archivo)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al descargar el archivo: ' . $e->getMessage());
        }
    }
}