<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contrato;
use App\Models\Actividad;
use App\Models\CuentaCobro;
use App\Models\OrdenPago;
use App\Models\CuentaPorPagar;

class DashboardController extends Controller
{
    /**
     * Dashboard principal - Redirige según rol
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->esContratista()) {
            return $this->dashboardContratista();
        }
        
        if ($user->esSupervisor()) {
            return $this->dashboardSupervisor();
        }
        
        if ($user->esTesoreria()) {
            return $this->dashboardTesoreria();
        }
        
        if ($user->esAlcalde()) {
            return $this->dashboardAlcalde();
        }
        
        // Dashboard por defecto para otros roles
        return view('dashboard.default');
    }

    /**
     * Dashboard para Contratista
     */
    private function dashboardContratista()
    {
        $user = Auth::user();
        $estadisticas = $user->getEstadisticasContratista();

        // Contratos recientes
        $contratos = Contrato::where('contratista_id', $user->id)
            ->with('supervisor')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Actividades pendientes
        $actividadesPendientes = Actividad::whereHas('contrato', function($query) use ($user) {
            $query->where('contratista_id', $user->id);
        })
        ->whereIn('estado', ['pendiente', 'en_progreso', 'rechazada'])
        ->with('contrato')
        ->orderBy('fecha_limite', 'asc')
        ->limit(10)
        ->get();

        // Cuentas de cobro recientes
        $cuentasCobro = CuentaCobro::where('contratista_id', $user->id)
            ->with(['contrato', 'actividad'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Cuentas por pagar
        $cuentasPorPagar = CuentaPorPagar::where('contratista_id', $user->id)
            ->where('estado', 'pendiente')
            ->with(['ordenPago', 'cuentaCobro'])
            ->orderBy('fecha_estimada_pago', 'asc')
            ->get();

        return view('dashboard.contratista', compact(
            'estadisticas',
            'contratos',
            'actividadesPendientes',
            'cuentasCobro',
            'cuentasPorPagar'
        ));
    }

    /**
     * Dashboard para Supervisor
     */
    private function dashboardSupervisor()
    {
        $user = Auth::user();
        $estadisticas = $user->getEstadisticasSupervisor();

        // Contratos pendientes de aprobación
        $contratosPendientes = Contrato::pendientesAprobacion()
            ->with('contratista')
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        // Actividades pendientes de validación
        $actividadesPendientes = Actividad::pendientesValidacion()
            ->with(['contrato.contratista', 'creador'])
            ->orderBy('fecha_completada', 'asc')
            ->limit(10)
            ->get();

        // Cuentas de cobro pendientes
        $cuentasPendientes = CuentaCobro::pendientesSupervisor()
            ->with(['contrato', 'actividad', 'contratista'])
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        // Contratos supervisados recientemente aprobados
        $contratosRecientes = Contrato::where('supervisor_id', $user->id)
            ->whereIn('estado', ['aprobado', 'en_ejecucion'])
            ->with(['contratista', 'actividades'])
            ->orderBy('fecha_aprobacion', 'desc')
            ->limit(5)
            ->get();

        // Resumen por estados
        $resumenContratos = [
            'pendientes' => Contrato::pendientesAprobacion()->count(),
            'aprobados_mes' => Contrato::where('supervisor_id', $user->id)
                ->whereMonth('fecha_aprobacion', now()->month)
                ->count(),
            'rechazados_mes' => Contrato::where('supervisor_id', $user->id)
                ->where('estado', 'rechazado')
                ->whereMonth('fecha_rechazo', now()->month)
                ->count(),
        ];

        return view('dashboard.supervisor', compact(
            'estadisticas',
            'contratosPendientes',
            'actividadesPendientes',
            'cuentasPendientes',
            'contratosRecientes',
            'resumenContratos'
        ));
    }

    /**
     * Dashboard para Tesorería
     */
    private function dashboardTesoreria()
    {
        $user = Auth::user();
        $estadisticas = $user->getEstadisticasTesoreria();

        // Cuentas de cobro aprobadas pendientes de crear orden
        $cuentasParaOrden = CuentaCobro::where('estado', 'aprobada_supervisor')
            ->with(['contrato', 'contratista', 'actividad'])
            ->orderBy('fecha_aprobacion_supervisor', 'asc')
            ->limit(10)
            ->get();

        // Órdenes aprobadas por alcalde pendientes de validar fondos
        $ordenesPendientes = OrdenPago::where('estado', 'aprobada_alcalde')
            ->with(['cuentaCobro.contratista', 'alcalde'])
            ->orderBy('fecha_aprobacion_alcalde', 'asc')
            ->limit(10)
            ->get();

        // Órdenes con fondos disponibles para pagar
        $ordenesParaPagar = OrdenPago::where('estado', 'fondos_disponibles')
            ->with(['cuentaCobro.contratista'])
            ->orderBy('fecha_validacion_fondos', 'asc')
            ->limit(10)
            ->get();

        // Cuentas por pagar activas
        $cuentasPorPagar = CuentaPorPagar::where('estado', 'pendiente')
            ->with(['contratista', 'ordenPago', 'cuentaCobro'])
            ->orderBy('fecha_estimada_pago', 'asc')
            ->limit(10)
            ->get();

        // Resumen financiero del mes
        $resumenFinanciero = [
            'total_pagado' => \App\Models\Pago::whereMonth('fecha_pago', now()->month)->sum('valor_pagado') ?? 0,
            'total_pendiente_pagar' => CuentaPorPagar::where('estado', 'pendiente')->sum('valor_pendiente') ?? 0,
            'ordenes_pendientes' => OrdenPago::whereIn('estado', ['aprobada_alcalde', 'fondos_disponibles'])->count(),
            'pagos_realizados' => \App\Models\Pago::whereMonth('fecha_pago', now()->month)->count(),
        ];

        return view('dashboard.tesoreria', compact(
            'estadisticas',
            'cuentasParaOrden',
            'ordenesPendientes',
            'ordenesParaPagar',
            'cuentasPorPagar',
            'resumenFinanciero'
        ));
    }

    /**
     * Dashboard para Alcalde
     */
    private function dashboardAlcalde()
    {
        $user = Auth::user();
        $estadisticas = $user->getEstadisticasAlcalde();

        // Órdenes de pago pendientes de aprobación
        $ordenesPendientes = OrdenPago::pendientesAlcalde()
            ->with(['cuentaCobro.contratista', 'cuentaCobro.contrato', 'creador'])
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        // Órdenes aprobadas recientemente
        $ordenesAprobadas = OrdenPago::where('alcalde_id', $user->id)
            ->where('estado', '!=', 'pendiente_alcalde')
            ->with(['cuentaCobro.contratista', 'pago'])
            ->orderBy('fecha_aprobacion_alcalde', 'desc')
            ->limit(10)
            ->get();

        // Resumen ejecutivo
        $resumenEjecutivo = [
            'ordenes_pendientes' => OrdenPago::pendientesAlcalde()->count(),
            'total_pendiente' => OrdenPago::pendientesAlcalde()->sum('valor'),
            'aprobadas_mes' => OrdenPago::where('alcalde_id', $user->id)
                ->whereMonth('fecha_aprobacion_alcalde', now()->month)
                ->count(),
            'total_aprobado_mes' => OrdenPago::where('alcalde_id', $user->id)
                ->whereMonth('fecha_aprobacion_alcalde', now()->month)
                ->sum('valor'),
            'pagadas_mes' => OrdenPago::where('alcalde_id', $user->id)
                ->where('estado', 'pagada')
                ->whereMonth('fecha_pago', now()->month)
                ->count(),
        ];

        // Gráfica de órdenes por mes (últimos 6 meses)
        $ordenesPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $ordenesPorMes[] = [
                'mes' => $fecha->format('M Y'),
                'cantidad' => OrdenPago::where('alcalde_id', $user->id)
                    ->whereYear('fecha_aprobacion_alcalde', $fecha->year)
                    ->whereMonth('fecha_aprobacion_alcalde', $fecha->month)
                    ->count(),
                'monto' => OrdenPago::where('alcalde_id', $user->id)
                    ->whereYear('fecha_aprobacion_alcalde', $fecha->year)
                    ->whereMonth('fecha_aprobacion_alcalde', $fecha->month)
                    ->sum('valor'),
            ];
        }

        return view('dashboard.alcalde', compact(
            'estadisticas',
            'ordenesPendientes',
            'ordenesAprobadas',
            'resumenEjecutivo',
            'ordenesPorMes'
        ));
    }

    /**
     * Obtener notificaciones para el usuario actual
     */
    public function notificaciones()
    {
        $user = Auth::user();
        $notificaciones = [];

        if ($user->esContratista()) {
            // Notificaciones para contratista
            $contratosRechazados = Contrato::where('contratista_id', $user->id)
                ->where('estado', 'rechazado')
                ->count();
            
            if ($contratosRechazados > 0) {
                $notificaciones[] = [
                    'tipo' => 'warning',
                    'mensaje' => "Tienes {$contratosRechazados} contrato(s) rechazado(s) que requieren revisión.",
                    'url' => route('contratista.contratos.index'),
                ];
            }

            $actividadesVencidas = Actividad::whereHas('contrato', function($query) use ($user) {
                $query->where('contratista_id', $user->id);
            })
            ->where('estado', 'pendiente')
            ->where('fecha_limite', '<', now())
            ->count();

            if ($actividadesVencidas > 0) {
                $notificaciones[] = [
                    'tipo' => 'danger',
                    'mensaje' => "Tienes {$actividadesVencidas} actividad(es) vencida(s).",
                    'url' => route('contratista.actividades.index'),
                ];
            }
        }

        if ($user->esSupervisor()) {
            // Notificaciones para supervisor
            $contratosPendientes = Contrato::pendientesAprobacion()->count();
            
            if ($contratosPendientes > 0) {
                $notificaciones[] = [
                    'tipo' => 'info',
                    'mensaje' => "Hay {$contratosPendientes} contrato(s) pendiente(s) de aprobación.",
                    'url' => route('supervisor.contratos.pendientes'),
                ];
            }
        }

        if ($user->esAlcalde()) {
            // Notificaciones para alcalde
            $ordenesPendientes = OrdenPago::pendientesAlcalde()->count();
            
            if ($ordenesPendientes > 0) {
                $notificaciones[] = [
                    'tipo' => 'info',
                    'mensaje' => "Hay {$ordenesPendientes} orden(es) de pago pendiente(s) de aprobación.",
                    'url' => route('alcalde.ordenes.pendientes'),
                ];
            }
        }

        return response()->json($notificaciones);
    }
}