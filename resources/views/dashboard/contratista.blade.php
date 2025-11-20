@extends('layouts.app')

@section('title', 'Dashboard - Contratista')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-900">¡Bienvenido, {{ auth()->user()->nombre }}!</h1>
        <p class="text-gray-600 mt-2">Este es tu panel de control como contratista</p>
    </div>
    
    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Contratos Activos -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Contratos Activos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['contratos_activos'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-file-contract text-blue-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('contratista.contratos.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-4 inline-block">
                Ver contratos <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Actividades Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Actividades Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['actividades_pendientes'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-tasks text-yellow-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('contratista.actividades.index') }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium mt-4 inline-block">
                Ver actividades <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Cuentas de Cobro -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Cuentas Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['cuentas_cobro_pendientes'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-file-invoice-dollar text-green-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('contratista.cuentas.index') }}" class="text-green-600 hover:text-green-800 text-sm font-medium mt-4 inline-block">
                Ver cuentas <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Total Pagado -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Pagado</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($estadisticas['total_pagado'], 0) }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-dollar-sign text-purple-600 text-2xl"></i>
                </div>
            </div>
            <p class="text-gray-500 text-sm mt-4">Histórico de pagos</p>
        </div>
    </div>
    
    <!-- Alertas Importantes -->
    @if($estadisticas['cuentas_por_pagar'] > 0)
    <div class="bg-orange-50 border-l-4 border-orange-500 p-4 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-orange-500 text-xl mr-3"></i>
            <div>
                <p class="font-semibold text-orange-800">Tienes {{ $estadisticas['cuentas_por_pagar'] }} cuenta(s) por pagar pendiente(s)</p>
                <p class="text-sm text-orange-700 mt-1">Estas cuentas están en espera de disponibilidad de fondos.</p>
            </div>
        </div>
    </div>
    @endif
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Contratos Recientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Mis Contratos</h2>
                <a href="{{ route('contratista.contratos.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todos <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($contratos->count() > 0)
                <div class="space-y-3">
                    @foreach($contratos as $contrato)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $contrato->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">Valor: ${{ number_format($contrato->valor, 0) }}</p>
                                <div class="flex items-center mt-2">
                                    @if($contrato->estado === 'aprobado')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Aprobado</span>
                                    @elseif($contrato->estado === 'pendiente_aprobacion')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pendiente</span>
                                    @elseif($contrato->estado === 'rechazado')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rechazado</span>
                                    @elseif($contrato->estado === 'en_ejecucion')
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">En Ejecución</span>
                                    @endif
                                    <span class="text-xs text-gray-500 ml-2">{{ $contrato->created_at->diffForHumans() }}</span>
                                </div>
                                @if($contrato->estado === 'rechazado' && $contrato->motivo_rechazo)
                                    <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs text-red-700">
                                        <strong>Motivo:</strong> {{ $contrato->motivo_rechazo }}
                                    </div>
                                @endif
                            </div>
                            <a href="{{ route('contratos.show', $contrato) }}" class="ml-4 text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p>No tienes contratos registrados</p>
                    <a href="{{ route('contratista.contratos.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-2 inline-block">
                        Cargar primer contrato
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Actividades Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Actividades Pendientes</h2>
                <a href="{{ route('contratista.actividades.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($actividadesPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($actividadesPendientes->take(5) as $actividad)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $actividad->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $actividad->contrato->nombre }}</p>
                                <div class="flex items-center mt-2">
                                    @if($actividad->estado === 'pendiente')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pendiente</span>
                                    @elseif($actividad->estado === 'en_progreso')
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">En Progreso</span>
                                    @elseif($actividad->estado === 'rechazada')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rechazada</span>
                                    @endif
                                    @if($actividad->fecha_limite)
                                        <span class="text-xs text-gray-500 ml-2">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $actividad->fecha_limite->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('actividades.show', $actividad) }}" class="ml-4 text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-4xl mb-3"></i>
                    <p>¡Excelente! No tienes actividades pendientes</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Cuentas de Cobro y Cuentas por Pagar -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Cuentas de Cobro Recientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Cuentas de Cobro</h2>
                <a href="{{ route('contratista.cuentas.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($cuentasCobro->count() > 0)
                <div class="space-y-3">
                    @foreach($cuentasCobro as $cuenta)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $cuenta->numero_cuenta }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $cuenta->nombre }}</p>
                                <p class="text-sm font-semibold text-green-600 mt-1">${{ number_format($cuenta->valor, 0) }}</p>
                                <div class="mt-2">
                                    @if($cuenta->estado === 'pendiente_supervisor')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pendiente Aprobación</span>
                                    @elseif($cuenta->estado === 'aprobada_supervisor')
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">En Proceso</span>
                                    @elseif($cuenta->estado === 'pagada')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Pagada</span>
                                    @elseif($cuenta->estado === 'rechazada_supervisor')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rechazada</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('cuentas.show', $cuenta) }}" class="ml-4 text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-file-invoice text-4xl mb-3"></i>
                    <p>No has creado cuentas de cobro</p>
                </div>
            @endif
        </div>
        
        <!-- Cuentas por Pagar -->
        @if($cuentasPorPagar->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Cuentas por Pagar</h2>
                <a href="{{ route('contratista.cuentas-por-pagar.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="space-y-3">
                @foreach($cuentasPorPagar as $cuentaPorPagar)
                <div class="border border-orange-200 bg-orange-50 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $cuentaPorPagar->numero_cuenta_pagar }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $cuentaPorPagar->motivo }}</p>
                            <p class="text-sm font-semibold text-orange-600 mt-1">${{ number_format($cuentaPorPagar->valor_pendiente, 0) }}</p>
                            @if($cuentaPorPagar->fecha_estimada_pago)
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Fecha estimada: {{ $cuentaPorPagar->fecha_estimada_pago->format('d/m/Y') }}
                                </p>
                            @endif
                        </div>
                        <a href="{{ route('cuentas-por-pagar.show', $cuentaPorPagar) }}" class="ml-4 text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection