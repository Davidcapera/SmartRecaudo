@extends('layouts.app')

@section('title', 'Dashboard - Supervisor')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-md p-6 text-white">
        <h1 class="text-3xl font-bold">Panel de Supervisión</h1>
        <p class="mt-2 text-blue-100">Gestiona contratos, actividades y cuentas de cobro</p>
    </div>
    
    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Contratos Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Contratos Pendientes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['contratos_pendientes'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('supervisor.contratos.pendientes') }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium mt-4 inline-block">
                Revisar <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Actividades Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Actividades por Validar</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['actividades_pendientes_validacion'] }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <i class="fas fa-tasks text-orange-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('supervisor.actividades.pendientes') }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium mt-4 inline-block">
                Validar <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Cuentas de Cobro Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Cuentas por Aprobar</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['cuentas_cobro_pendientes'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-file-invoice-dollar text-purple-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('supervisor.cuentas.pendientes') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium mt-4 inline-block">
                Revisar <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <!-- Contratos Supervisados -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Contratos Supervisados</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['contratos_supervisados'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('supervisor.contratos.aprobados') }}" class="text-green-600 hover:text-green-800 text-sm font-medium mt-4 inline-block">
                Ver todos <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    
    <!-- Resumen de Aprobaciones del Mes -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Resumen del Mes</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <p class="text-3xl font-bold text-green-600">{{ $resumenContratos['aprobados_mes'] }}</p>
                <p class="text-sm text-gray-600 mt-2">Contratos Aprobados</p>
            </div>
            <div class="text-center p-4 bg-red-50 rounded-lg">
                <p class="text-3xl font-bold text-red-600">{{ $resumenContratos['rechazados_mes'] }}</p>
                <p class="text-sm text-gray-600 mt-2">Contratos Rechazados</p>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <p class="text-3xl font-bold text-yellow-600">{{ $resumenContratos['pendientes'] }}</p>
                <p class="text-sm text-gray-600 mt-2">Pendientes de Revisión</p>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Contratos Pendientes de Aprobación -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Contratos Pendientes</h2>
                <a href="{{ route('supervisor.contratos.pendientes') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todos <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($contratosPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($contratosPendientes as $contrato)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $contrato->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $contrato->contratista->nombre_completo }}
                                </p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($contrato->valor, 0) }}</span>
                                    <span class="text-xs text-gray-500">{{ $contrato->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="ml-4 flex space-x-2">
                                <a href="{{ route('contratos.show', $contrato) }}" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                    <p>¡No hay contratos pendientes!</p>
                </div>
            @endif
        </div>
        
        <!-- Actividades Pendientes de Validación -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Actividades por Validar</h2>
                <a href="{{ route('supervisor.actividades.pendientes') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($actividadesPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($actividadesPendientes as $actividad)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $actividad->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $actividad->contrato->nombre }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $actividad->contrato->contratista->nombre_completo }}
                                </p>
                                <div class="mt-2">
                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">
                                        <i class="fas fa-clock mr-1"></i>
                                        Completada {{ $actividad->fecha_completada->diffForHumans() }}
                                    </span>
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
                    <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                    <p>¡Todas las actividades validadas!</p>
                </div>
            @endif
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Cuentas de Cobro Pendientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Cuentas de Cobro Pendientes</h2>
                <a href="{{ route('supervisor.cuentas.pendientes') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todas <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($cuentasPendientes->count() > 0)
                <div class="space-y-3">
                    @foreach($cuentasPendientes as $cuenta)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $cuenta->numero_cuenta }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $cuenta->nombre }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $cuenta->contratista->nombre_completo }}
                                </p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($cuenta->valor, 0) }}</span>
                                    <span class="text-xs text-gray-500">{{ $cuenta->created_at->diffForHumans() }}</span>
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
                    <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                    <p>¡No hay cuentas pendientes!</p>
                </div>
            @endif
        </div>
        
        <!-- Contratos Aprobados Recientemente -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Contratos Aprobados</h2>
                <a href="{{ route('supervisor.contratos.aprobados') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todos <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($contratosRecientes->count() > 0)
                <div class="space-y-3">
                    @foreach($contratosRecientes as $contrato)
                    <div class="border border-green-200 bg-green-50 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $contrato->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $contrato->contratista->nombre_completo }}
                                </p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm font-semibold text-green-600">${{ number_format($contrato->valor, 0) }}</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                        {{ $contrato->actividades->count() }} actividades
                                    </span>
                                </div>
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
                    <p>No hay contratos aprobados aún</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection