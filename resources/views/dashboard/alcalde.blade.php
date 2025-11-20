@extends('layouts.app')

@section('title', 'Dashboard - Alcalde')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-lg shadow-md p-6 text-white">
        <h1 class="text-3xl font-bold">Panel Ejecutivo</h1>
        <p class="mt-2 text-purple-100">Aprobación de órdenes de pago y reportes ejecutivos</p>
    </div>
    
    <!-- Estadísticas Ejecutivas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Órdenes Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['ordenes_pendientes'] ?? 0 }}</p>
                    <p class="text-sm text-gray-600 mt-1">${{ number_format($resumenEjecutivo['total_pendiente'] ?? 0, 0) }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-file-signature text-yellow-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('alcalde.ordenes.pendientes') }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium mt-4 inline-block">
                Revisar <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Aprobadas este Mes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['aprobadas_mes'] ?? 0 }}</p>
                    <p class="text-sm text-gray-600 mt-1">${{ number_format($resumenEjecutivo['total_aprobado_mes'] ?? 0, 0) }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pagadas este Mes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $resumenEjecutivo['pagadas_mes'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-money-bill-wave text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gráfica de Órdenes por Mes -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Órdenes Aprobadas - Últimos 6 Meses</h2>
        @if(isset($ordenesPorMes) && count($ordenesPorMes) > 0)
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            @foreach($ordenesPorMes as $mes)
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-2xl font-bold text-blue-600">{{ $mes['cantidad'] }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ $mes['mes'] }}</p>
                <p class="text-xs font-semibold text-gray-700 mt-1">${{ number_format($mes['monto']/1000, 0) }}K</p>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-chart-bar text-4xl mb-3"></i>
            <p>No hay datos para mostrar</p>
        </div>
        @endif
    </div>
    
    <!-- Órdenes Pendientes y Aprobadas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Órdenes Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Órdenes Pendientes</h2>
                <a href="{{ route('alcalde.ordenes.pendientes') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if(isset($ordenesPendientes) && $ordenesPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($ordenesPendientes->take(5) as $orden)
                    <div class="border border-yellow-200 bg-yellow-50 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $orden->numero_orden }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $orden->concepto }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($orden->valor, 0) }}</span>
                                    <span class="text-xs text-gray-500">{{ $orden->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                    <p>No hay órdenes pendientes</p>
                </div>
            @endif
        </div>
        
        <!-- Órdenes Aprobadas Recientemente -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Aprobadas Recientemente</h2>
            </div>
            
            @if(isset($ordenesAprobadas) && $ordenesAprobadas->count() > 0)
                <div class="space-y-3">
                    @foreach($ordenesAprobadas->take(5) as $orden)
                    <div class="border border-green-200 bg-green-50 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $orden->numero_orden }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $orden->concepto }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($orden->valor, 0) }}</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                        {{ ucfirst(str_replace('_', ' ', $orden->estado)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p>No hay órdenes aprobadas aún</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection