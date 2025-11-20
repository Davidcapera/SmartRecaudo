@extends('layouts.app')

@section('title', 'Dashboard - Tesorería')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-lg shadow-md p-6 text-white">
        <h1 class="text-3xl font-bold">Panel de Tesorería</h1>
        <p class="mt-2 text-green-100">Gestión de órdenes de pago y cuentas por pagar</p>
    </div>
    
    <!-- Estadísticas Financieras -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Órdenes Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['ordenes_pendientes_crear'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-file-invoice text-blue-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('tesoreria.ordenes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-4 inline-block">
                Ver órdenes <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Por Validar Fondos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['ordenes_aprobadas_alcalde'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-money-check-alt text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Cuentas por Pagar</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['cuentas_por_pagar_activas'] ?? 0 }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <i class="fas fa-clock text-orange-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('tesoreria.cuentas-por-pagar.index') }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium mt-4 inline-block">
                Ver cuentas <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pagado este Mes</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">${{ number_format($estadisticas['total_pagado_mes'] ?? 0, 0) }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Resumen Financiero -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Resumen Financiero del Mes</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <p class="text-2xl font-bold text-green-600">${{ number_format($resumenFinanciero['total_pagado'] ?? 0, 0) }}</p>
                <p class="text-sm text-gray-600 mt-2">Total Pagado</p>
            </div>
            <div class="text-center p-4 bg-orange-50 rounded-lg">
                <p class="text-2xl font-bold text-orange-600">${{ number_format($resumenFinanciero['total_pendiente_pagar'] ?? 0, 0) }}</p>
                <p class="text-sm text-gray-600 mt-2">Pendiente de Pago</p>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-2xl font-bold text-blue-600">{{ $resumenFinanciero['ordenes_pendientes'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-2">Órdenes en Proceso</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <p class="text-2xl font-bold text-purple-600">{{ $resumenFinanciero['pagos_realizados'] ?? 0 }}</p>
                <p class="text-sm text-gray-600 mt-2">Pagos Realizados</p>
            </div>
        </div>
    </div>
    
    <!-- Cuentas para Crear Orden y Órdenes Pendientes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Cuentas Aprobadas para Crear Orden -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Cuentas para Crear Orden</h2>
                <a href="{{ route('tesoreria.ordenes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if(isset($cuentasParaOrden) && $cuentasParaOrden->count() > 0)
                <div class="space-y-3">
                    @foreach($cuentasParaOrden->take(5) as $cuenta)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $cuenta->numero_cuenta }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $cuenta->nombre }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($cuenta->valor, 0) }}</span>
                                    <span class="text-xs text-gray-500">{{ $cuenta->fecha_aprobacion_supervisor->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                    <p>No hay cuentas pendientes</p>
                </div>
            @endif
        </div>
        
        <!-- Órdenes Aprobadas por Alcalde -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Órdenes Aprobadas por Alcalde</h2>
            </div>
            
            @if(isset($ordenesPendientes) && $ordenesPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($ordenesPendientes->take(5) as $orden)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $orden->numero_orden }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $orden->concepto }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($orden->valor, 0) }}</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                        Por Validar Fondos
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
                    <p>No hay órdenes pendientes</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection