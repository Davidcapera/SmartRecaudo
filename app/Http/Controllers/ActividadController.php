<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Contrato;
use App\Helpers\FtpHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActividadController extends Controller
{
    /**
     * Vista para contratistas - Mis actividades
     */
    public function misActividades()
    {
        $actividades = Actividad::whereHas('contrato', function($query) {
            $query->where('contratista_id', Auth::id());
        })
        ->with(['contrato', 'creador'])
        ->orderByRaw("FIELD(estado, 'pendiente', 'en_progreso', 'completada_pendiente_validacion', 'aprobada', 'rechazada')")
        ->orderBy('fecha_limite', 'asc')
        ->paginate(15);

        return view('contratista.actividades.index', compact('actividades'));
    }

    /**
     * Vista para supervisores - Actividades pendientes de validación
     */
    public function pendientesValidacion()
    {
        $actividades = Actividad::pendientesValidacion()
            ->with(['contrato.contratista', 'creador'])
            ->orderBy('fecha_completada', 'asc')
            ->paginate(15);

        return view('supervisor.actividades.pendientes', compact('actividades'));
    }

    /**
     * Crear nueva actividad para un contrato (Supervisor)
     */
    public function store(Request $request, Contrato $contrato)
    {
        // Verificar que el contrato esté aprobado
        if (!$contrato->puedeCrearActividades()) {
            return back()->with('error', 'Solo se pueden agregar actividades a contratos aprobados.');
        }

        $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
        ]);

        try {
            $actividad = Actividad::create([
                'contrato_id' => $contrato->id,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'fecha_limite' => $request->fecha_limite,
                'estado' => 'pendiente',
                'creado_por' => Auth::id(),
            ]);

            // Actualizar estado del contrato a "en_ejecucion" si está en "aprobado"
            if ($contrato->estado === 'aprobado') {
                $contrato->update(['estado' => 'en_ejecucion']);
            }

            return redirect()
                ->route('supervisor.contratos.aprobados')
                ->with('success', 'Actividad creada exitosamente.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Error al crear la actividad: ' . $e->getMessage());
        }
    }

    /**
     * Cargar evidencia de una actividad (Contratista)
     */
    public function cargarEvidencia(Request $request, Actividad $actividad)
    {
        // Verificar que sea el contratista del contrato
        if ($actividad->contrato->contratista_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }

        // Verificar que la actividad esté pendiente
        if (!in_array($actividad->estado, ['pendiente', 'en_progreso', 'rechazada'])) {
            return back()->with('error', 'Esta actividad no puede ser modificada.');
        }

        $request->validate([
            'archivo_evidencia' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:20480', // 20MB
        ]);

        try {
            DB::beginTransaction();

            // Eliminar evidencia anterior si existe
            if ($actividad->archivo_evidencia) {
                FtpHelper::eliminarArchivo($actividad->archivo_evidencia);
            }

            // Subir nueva evidencia
            $rutaArchivo = FtpHelper::subirArchivo(
                $request->file('archivo_evidencia'),
                'actividades/' . $actividad->contrato_id
            );

            // Actualizar actividad
            $actividad->cargarEvidencia($rutaArchivo);

            DB::commit();

            return redirect()
                ->route('contratista.actividades.index')
                ->with('success', 'Evidencia cargada exitosamente. Pendiente de validación por el supervisor.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($rutaArchivo)) {
                FtpHelper::eliminarArchivo($rutaArchivo);
            }

            return back()->with('error', 'Error al cargar la evidencia: ' . $e->getMessage());
        }
    }

    /**
     * Aprobar actividad (Supervisor)
     */
    public function aprobar(Request $request, Actividad $actividad)
    {
        if ($actividad->estado !== 'completada_pendiente_validacion') {
            return back()->with('error', 'La actividad no está pendiente de validación.');
        }

        $request->validate([
            'observaciones_supervisor' => 'nullable|string|max:500',
        ]);

        try {
            $actividad->aprobar(Auth::id(), $request->observaciones_supervisor);

            return redirect()
                ->route('supervisor.actividades.pendientes')
                ->with('success', 'Actividad aprobada exitosamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al aprobar la actividad: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar actividad (Supervisor)
     */
    public function rechazar(Request $request, Actividad $actividad)
    {
        if ($actividad->estado !== 'completada_pendiente_validacion') {
            return back()->with('error', 'La actividad no está pendiente de validación.');
        }

        $request->validate([
            'observaciones_supervisor' => 'required|string|min:10',
        ]);

        try {
            $actividad->rechazar(Auth::id(), $request->observaciones_supervisor);

            return redirect()
                ->route('supervisor.actividades.pendientes')
                ->with('success', 'Actividad rechazada. El contratista deberá volver a cargar la evidencia.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al rechazar la actividad: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles de una actividad
     */
    public function show(Actividad $actividad)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $actividad->contrato->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        $actividad->load([
            'contrato.contratista',
            'contrato.supervisor',
            'creador',
            'cuentaCobro',
        ]);

        $historial = \App\Models\HistorialEstado::obtenerHistorial(
            Actividad::class,
            $actividad->id
        );

        return view('actividades.show', compact('actividad', 'historial'));
    }

    /**
     * Descargar evidencia de una actividad
     */
    public function descargarEvidencia(Actividad $actividad)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $actividad->contrato->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        if (!$actividad->archivo_evidencia) {
            return back()->with('error', 'La actividad no tiene evidencia adjunta.');
        }

        try {
            $archivo = FtpHelper::descargarArchivo($actividad->archivo_evidencia);
            
            if (!$archivo) {
                return back()->with('error', 'No se pudo descargar el archivo.');
            }

            $nombreArchivo = basename($actividad->archivo_evidencia);
            
            return response($archivo)
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al descargar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar una actividad (Supervisor)
     */
    public function update(Request $request, Actividad $actividad)
    {
        // Solo se puede editar si está pendiente
        if ($actividad->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden editar actividades pendientes.');
        }

        $request->validate([
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'fecha_limite' => 'nullable|date|after:today',
        ]);

        try {
            $actividad->update([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'fecha_limite' => $request->fecha_limite,
            ]);

            return back()->with('success', 'Actividad actualizada exitosamente.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar la actividad: ' . $e->getMessage());
        }
    }
}