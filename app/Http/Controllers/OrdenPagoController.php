<?php

namespace App\Http\Controllers;

use App\Models\OrdenPago;
use App\Models\CuentaCobro;
use App\Models\Pago;
use App\Models\CuentaPorPagar;
use App\Helpers\FtpHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdenPagoController extends Controller
{
    /**
     * Vista para tesorería - Todas las órdenes de pago
     */
    public function index()
    {
        $ordenes = OrdenPago::with(['cuentaCobro.contratista', 'creador', 'alcalde'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Cuentas pendientes para crear orden
        $cuentasPendientes = CuentaCobro::where('estado', 'aprobada_supervisor')
            ->with(['contrato', 'contratista'])
            ->get();

        return view('tesoreria.ordenes_pago.index', compact('ordenes', 'cuentasPendientes'));
    }

    /**
     * Vista para alcalde - Órdenes pendientes de aprobación
     */
    public function pendientes()
    {
        $ordenes = OrdenPago::pendientesAlcalde()
            ->with(['cuentaCobro.contratista', 'cuentaCobro.contrato', 'creador'])
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('alcalde.ordenes_pago.pendientes', compact('ordenes'));
    }

    /**
     * Crear orden de pago (Tesorería)
     */
    public function store(Request $request)
    {
        $request->validate([
            'cuenta_cobro_id' => 'required|exists:cuentas_cobro,id',
            'concepto' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $cuentaCobro = CuentaCobro::findOrFail($request->cuenta_cobro_id);

            // Verificar que esté aprobada por supervisor
            if ($cuentaCobro->estado !== 'aprobada_supervisor') {
                return back()->with('error', 'La cuenta de cobro no está aprobada por el supervisor.');
            }

            // Verificar que no tenga ya una orden de pago
            if ($cuentaCobro->ordenPago()->exists()) {
                return back()->with('error', 'Esta cuenta de cobro ya tiene una orden de pago asociada.');
            }

            // Crear orden de pago
            $orden = OrdenPago::create([
                'cuenta_cobro_id' => $cuentaCobro->id,
                'numero_orden' => OrdenPago::generarNumeroOrden(),
                'valor' => $cuentaCobro->valor,
                'concepto' => $request->concepto ?? 'Pago de cuenta de cobro ' . $cuentaCobro->numero_cuenta,
                'estado' => 'pendiente_alcalde',
                'creado_por' => Auth::id(),
            ]);

            // Actualizar cuenta de cobro
            $cuentaCobro->update(['estado' => 'pendiente_alcalde']);

            DB::commit();

            return redirect()
                ->route('tesoreria.ordenes.index')
                ->with('success', 'Orden de pago creada exitosamente. Número: ' . $orden->numero_orden);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Error al crear la orden de pago: ' . $e->getMessage());
        }
    }

    /**
     * Aprobar orden de pago (Alcalde)
     */
    public function aprobar(OrdenPago $orden)
    {
        if ($orden->estado !== 'pendiente_alcalde') {
            return back()->with('error', 'La orden de pago no está pendiente de aprobación.');
        }

        try {
            $orden->aprobarPorAlcalde(Auth::id());

            return redirect()
                ->route('alcalde.ordenes.pendientes')
                ->with('success', 'Orden de pago aprobada exitosamente. Enviada a tesorería para validación de fondos.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al aprobar la orden de pago: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar orden de pago (Alcalde)
     */
    public function rechazar(Request $request, OrdenPago $orden)
    {
        if ($orden->estado !== 'pendiente_alcalde') {
            return back()->with('error', 'La orden de pago no está pendiente de aprobación.');
        }

        $request->validate([
            'observaciones' => 'required|string|min:10',
        ]);

        try {
            $orden->rechazarPorAlcalde(Auth::id(), $request->observaciones);

            return redirect()
                ->route('alcalde.ordenes.pendientes')
                ->with('success', 'Orden de pago rechazada.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al rechazar la orden de pago: ' . $e->getMessage());
        }
    }

    /**
     * Validar fondos y realizar pago o crear cuenta por pagar (Tesorería)
     */
    public function validarFondos(Request $request, OrdenPago $orden)
    {
        if ($orden->estado !== 'aprobada_alcalde') {
            return back()->with('error', 'La orden de pago no está aprobada por el alcalde.');
        }

        $request->validate([
            'tiene_fondos' => 'required|boolean',
            'observaciones' => 'nullable|string',
            'fecha_estimada_pago' => 'required_if:tiene_fondos,false|nullable|date|after:today',
        ]);

        try {
            DB::beginTransaction();

            $tieneFondos = $request->boolean('tiene_fondos');

            // Validar fondos en el modelo
            $orden->validarFondos($tieneFondos, Auth::id(), $request->observaciones);

            if ($tieneFondos) {
                // Tiene fondos - Redirigir a formulario de pago
                DB::commit();
                return redirect()
                    ->route('tesoreria.ordenes.form-pago', $orden)
                    ->with('success', 'Fondos validados. Proceda a realizar el pago.');
            } else {
                // No tiene fondos - Crear cuenta por pagar
                $cuentaPorPagar = CuentaPorPagar::crear(
                    $orden->id,
                    $orden->cuenta_cobro_id,
                    $orden->cuentaCobro->contratista_id,
                    $orden->valor,
                    'Sin fondos disponibles',
                    Auth::id(),
                    $request->fecha_estimada_pago
                );

                DB::commit();

                return redirect()
                    ->route('tesoreria.ordenes.index')
                    ->with('info', 'No hay fondos disponibles. Se ha creado la cuenta por pagar N° ' . $cuentaPorPagar->numero_cuenta_pagar);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Error al validar fondos: ' . $e->getMessage());
        }
    }

    /**
     * Formulario para realizar pago (Tesorería)
     */
    public function formPago(OrdenPago $orden)
    {
        if ($orden->estado !== 'fondos_disponibles') {
            return redirect()
                ->route('tesoreria.ordenes.index')
                ->with('error', 'La orden de pago no tiene fondos validados.');
        }

        return view('tesoreria.ordenes_pago.form_pago', compact('orden'));
    }

    /**
     * Realizar pago (Tesorería)
     */
    public function pagar(Request $request, OrdenPago $orden)
    {
        if ($orden->estado !== 'fondos_disponibles') {
            return back()->with('error', 'La orden de pago no tiene fondos validados.');
        }

        $request->validate([
            'metodo_pago' => 'required|string|max:100',
            'archivo_comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'observaciones' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Subir comprobante de pago
            $rutaComprobante = FtpHelper::subirArchivo(
                $request->file('archivo_comprobante'),
                'comprobantes_pago/' . date('Y/m')
            );

            // Registrar pago
            $pago = Pago::registrarPago(
                $orden->id,
                $orden->cuenta_cobro_id,
                $orden->valor,
                $request->metodo_pago,
                $rutaComprobante,
                Auth::id(),
                $request->observaciones
            );

            DB::commit();

            return redirect()
                ->route('tesoreria.ordenes.index')
                ->with('success', 'Pago realizado exitosamente. Comprobante N° ' . $pago->numero_comprobante);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($rutaComprobante)) {
                FtpHelper::eliminarArchivo($rutaComprobante);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al realizar el pago: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalles de orden de pago
     */
    public function show(OrdenPago $orden)
    {
        $orden->load([
            'cuentaCobro.contrato',
            'cuentaCobro.contratista',
            'cuentaCobro.actividad',
            'creador',
            'alcalde',
            'pago',
            'cuentaPorPagar',
        ]);

        $historial = \App\Models\HistorialEstado::obtenerHistorial(
            OrdenPago::class,
            $orden->id
        );

        return view('ordenes_pago.show', compact('orden', 'historial'));
    }

    /**
     * Previsualizar orden de pago (Alcalde)
     */
    public function preview(OrdenPago $orden)
    {
        $orden->load([
            'cuentaCobro.contrato',
            'cuentaCobro.contratista',
            'cuentaCobro.actividad',
            'creador',
        ]);

        return view('alcalde.ordenes_pago.preview', compact('orden'));
    }
}