<?php

namespace App\Http\Controllers;

use App\Models\CuentaPorPagar;
use App\Helpers\FtpHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CuentaPorPagarController extends Controller
{
    /**
     * Vista para contratistas - Mis cuentas por pagar
     */
    public function misCuentas()
    {
        $cuentas = CuentaPorPagar::where('contratista_id', Auth::id())
            ->with(['ordenPago', 'cuentaCobro.contrato', 'creador'])
            ->orderByRaw("FIELD(estado, 'pendiente', 'pagada_parcial', 'pagada_total', 'cancelada')")
            ->orderBy('fecha_estimada_pago', 'asc')
            ->paginate(15);

        return view('contratista.cuentas_por_pagar.index', compact('cuentas'));
    }

    /**
     * Vista para tesorería - Todas las cuentas por pagar
     */
    public function index()
    {
        $cuentas = CuentaPorPagar::with([
            'contratista',
            'ordenPago',
            'cuentaCobro.contrato',
            'creador'
        ])
        ->orderByRaw("FIELD(estado, 'pendiente', 'pagada_parcial', 'pagada_total', 'cancelada')")
        ->orderBy('fecha_estimada_pago', 'asc')
        ->paginate(15);

        $estadisticas = [
            'total_pendiente' => CuentaPorPagar::where('estado', 'pendiente')->sum('valor_pendiente'),
            'cantidad_pendiente' => CuentaPorPagar::where('estado', 'pendiente')->count(),
            'vencidas_hoy' => CuentaPorPagar::where('estado', 'pendiente')
                ->where('fecha_estimada_pago', '<=', now())
                ->count(),
        ];

        return view('tesoreria.cuentas_por_pagar.index', compact('cuentas', 'estadisticas'));
    }

    /**
     * Ver detalles de una cuenta por pagar
     */
    public function show(CuentaPorPagar $cuenta)
    {
        // Verificar autorización
        $user = Auth::user();
        
        if ($user->esContratista() && $cuenta->contratista_id !== $user->id) {
            abort(403, 'No autorizado');
        }

        $cuenta->load([
            'contratista',
            'ordenPago.cuentaCobro.contrato',
            'ordenPago.cuentaCobro.actividad',
            'cuentaCobro',
            'creador',
        ]);

        $historial = \App\Models\HistorialEstado::obtenerHistorial(
            CuentaPorPagar::class,
            $cuenta->id
        );

        return view('cuentas_por_pagar.show', compact('cuenta', 'historial'));
    }

    /**
     * Registrar pago parcial o total (Tesorería)
     */
    public function registrarPago(Request $request, CuentaPorPagar $cuenta)
    {
        if ($cuenta->estado === 'pagada_total') {
            return back()->with('error', 'Esta cuenta ya está pagada totalmente.');
        }

        $request->validate([
            'monto_pago' => 'required|numeric|min:0.01|max:' . $cuenta->valor_pendiente,
            'metodo_pago' => 'required|string|max:100',
            'archivo_comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'observaciones' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Subir comprobante
            $rutaComprobante = FtpHelper::subirArchivo(
                $request->file('archivo_comprobante'),
                'comprobantes_pago_cxp/' . date('Y/m')
            );

            $montoPagado = $request->monto_pago;
            $nuevoSaldo = $cuenta->valor_pendiente - $montoPagado;

            // Registrar pago en tabla de pagos (si se pagó completamente)
            if ($nuevoSaldo <= 0) {
                \App\Models\Pago::create([
                    'orden_pago_id' => $cuenta->orden_pago_id,
                    'cuenta_cobro_id' => $cuenta->cuenta_cobro_id,
                    'numero_comprobante' => \App\Models\Pago::generarNumeroComprobante(),
                    'valor_pagado' => $montoPagado,
                    'metodo_pago' => $request->metodo_pago,
                    'archivo_comprobante' => $rutaComprobante,
                    'observaciones' => $request->observaciones,
                    'fecha_pago' => now(),
                    'procesado_por' => Auth::id(),
                ]);

                $cuenta->marcarComoPagadaTotal(Auth::id());

                // Actualizar orden de pago y cuenta de cobro
                $cuenta->ordenPago->marcarComoPagada();
                $cuenta->cuentaCobro->marcarComoPagada();
            } else {
                $cuenta->registrarPagoParcial($montoPagado, Auth::id());
            }

            DB::commit();

            $mensaje = $nuevoSaldo <= 0 
                ? 'Cuenta por pagar pagada totalmente.' 
                : "Pago parcial registrado. Saldo pendiente: $" . number_format($nuevoSaldo, 2);

            return redirect()
                ->route('tesoreria.cuentas-por-pagar.index')
                ->with('success', $mensaje);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($rutaComprobante)) {
                FtpHelper::eliminarArchivo($rutaComprobante);
            }

            return back()
                ->withInput()
                ->with('error', 'Error al registrar el pago: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar fecha estimada de pago (Tesorería)
     */
    public function actualizarFecha(Request $request, CuentaPorPagar $cuenta)
    {
        if ($cuenta->estado !== 'pendiente') {
            return back()->with('error', 'Solo se puede actualizar la fecha de cuentas pendientes.');
        }

        $request->validate([
            'fecha_estimada_pago' => 'required|date|after:today',
            'observaciones' => 'nullable|string',
        ]);

        try {
            $cuenta->update([
                'fecha_estimada_pago' => $request->fecha_estimada_pago,
                'observaciones' => $request->observaciones,
            ]);

            return back()->with('success', 'Fecha estimada de pago actualizada.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar la fecha: ' . $e->getMessage());
        }
    }

    /**
     * Cancelar cuenta por pagar (Tesorería - Solo con autorización)
     */
    public function cancelar(Request $request, CuentaPorPagar $cuenta)
    {
        if ($cuenta->estado === 'cancelada') {
            return back()->with('error', 'Esta cuenta ya está cancelada.');
        }

        $request->validate([
            'motivo_cancelacion' => 'required|string|min:20',
        ]);

        try {
            DB::beginTransaction();

            $cuenta->update([
                'estado' => 'cancelada',
                'observaciones' => 'CANCELADA: ' . $request->motivo_cancelacion,
            ]);

            // Registrar en historial
            \App\Models\HistorialEstado::create([
                'modelo_tipo' => CuentaPorPagar::class,
                'modelo_id' => $cuenta->id,
                'estado_anterior' => 'pendiente',
                'estado_nuevo' => 'cancelada',
                'observaciones' => $request->motivo_cancelacion,
                'usuario_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()
                ->route('tesoreria.cuentas-por-pagar.index')
                ->with('success', 'Cuenta por pagar cancelada.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al cancelar la cuenta: ' . $e->getMessage());
        }
    }
}