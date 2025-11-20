@extends('layouts.app')

@section('title', 'Cuenta de Cobro - ' . $cuenta->numero_cuenta)

@section('content')
<div class="space-y-6">
    
    <!-- Breadcrumb -->
    <nav class="text-sm">
        <ol class="flex items-center space-x-2 text-gray-600">
            <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
            <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
            @if(auth()->user()->esContratista())
                <li><a href="{{ route('contratista.cuentas.index') }}" class="hover:text-blue-600">Mis Cuentas</a></li>
            @else
                <li><a href="#" class="hover:text-blue-600">Cuentas de Cobro</a></li>
            @endif
            <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
            <li class="text-gray-900 font-medium">{{ $cuenta->numero_cuenta }}</li>
        </ol>
    </nav>
    
    <!-- Header con Estado -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $cuenta->numero_cuenta }}</h1>
                    
                    <!-- Badge de Estado -->
                    @if($cuenta->estado === 'pendiente_supervisor')
                        <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-clock mr-1"></i>Pendiente Aprobación
                        </span>
                    @elseif($cuenta->estado === 'aprobada_supervisor')
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-check mr-1"></i>Aprobada - En Proceso
                        </span>
                    @elseif($cuenta->estado === 'rechazada_supervisor')
                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-times-circle mr-1"></i>Rechazada
                        </span>
                    @elseif($cuenta->estado === 'pendiente_tesoreria')
                        <span class="px-4 py-2 bg-purple-100 text-purple-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-coins mr-1"></i>En Tesorería
                        </span>
                    @elseif($cuenta->estado === 'pendiente_alcalde')
                        <span class="px-4 py-2 bg-indigo-100 text-indigo-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-landmark mr-1"></i>Pendiente Alcalde
                        </span>
                    @elseif($cuenta->estado === 'aprobada_alcalde')
                        <span class="px-4 py-2 bg-teal-100 text-teal-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-signature mr-1"></i>Aprobada por Alcalde
                        </span>
                    @elseif($cuenta->estado === 'pagada')
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-double mr-1"></i>Pagada
                        </span>
                    @elseif($cuenta->estado === 'cuenta_por_pagar')
                        <span class="px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-hourglass-half mr-1"></i>Cuenta por Pagar
                        </span>
                    @endif
                </div>
                <h2 class="text-xl text-gray-700 mt-2">{{ $cuenta->nombre }}</h2>
                <p class="text-gray-600 mt-1">Creada el {{ $cuenta->created_at->format('d/m/Y H:i') }}</p>
            </div>
            
            <div class="text-right">
                <p class="text-sm text-gray-600">Valor</p>
                <p class="text-3xl font-bold text-green-600">${{ number_format($cuenta->valor, 0) }}</p>
            </div>
        </div>
    </div>
    
    <!-- Motivo de Rechazo (si aplica) -->
    @if($cuenta->estado === 'rechazada_supervisor' && $cuenta->motivo_rechazo)
    <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6">
        <div class="flex items-start">
            <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-4"></i>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-red-800 mb-2">Cuenta de Cobro Rechazada</h3>
                <p class="text-red-700 mb-3">{{ $cuenta->motivo_rechazo }}</p>
                @if($cuenta->fecha_rechazo_supervisor)
                    <p class="text-sm text-red-600">
                        Rechazada el {{ $cuenta->fecha_rechazo_supervisor->format('d/m/Y H:i') }}
                        @if($cuenta->supervisor)
                            por {{ $cuenta->supervisor->nombre_completo }}
                        @endif
                    </p>
                @endif
            </div>
        </div>
    </div>
    @endif
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Información Principal -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Detalles de la Cuenta -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Detalles de la Cuenta de Cobro
                </h3>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-200">
                        <div>
                            <p class="text-sm text-gray-600">Número de Cuenta</p>
                            <p class="font-semibold text-gray-900">{{ $cuenta->numero_cuenta }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Valor</p>
                            <p class="font-semibold text-green-600 text-lg">${{ number_format($cuenta->valor, 0) }}</p>
                        </div>
                    </div>
                    
                    <div class="py-3 border-b border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">Nombre</p>
                        <p class="font-semibold text-gray-900">{{ $cuenta->nombre }}</p>
                    </div>
                    
                    @if($cuenta->descripcion)
                    <div class="py-3 border-b border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">Descripción</p>
                        <p class="text-gray-900">{{ $cuenta->descripcion }}</p>
                    </div>
                    @endif
                    
                    <div class="py-3 border-b border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">Contrato</p>
                        <a href="{{ route('contratos.show', $cuenta->contrato) }}" class="font-semibold text-blue-600 hover:text-blue-800">
                            {{ $cuenta->contrato->nombre }}
                            <i class="fas fa-external-link-alt text-xs ml-1"></i>
                        </a>
                    </div>
                    
                    <div class="py-3 border-b border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">Actividad</p>
                        <a href="{{ route('actividades.show', $cuenta->actividad) }}" class="font-semibold text-blue-600 hover:text-blue-800">
                            {{ $cuenta->actividad->nombre }}
                            <i class="fas fa-external-link-alt text-xs ml-1"></i>
                        </a>
                    </div>
                    
                    <div class="py-3">
                        <p class="text-sm text-gray-600 mb-1">Contratista</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-user mr-2"></i>
                            {{ $cuenta->contratista->nombre_completo }}
                        </p>
                        <p class="text-sm text-gray-600">{{ $cuenta->contratista->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Documentos Adjuntos -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-paperclip mr-2 text-blue-600"></i>
                    Documentos Adjuntos
                </h3>
                
                <div class="space-y-3">
                    <!-- Evidencia -->
                    @if($cuenta->archivo_evidencia)
                    <div class="flex items-center justify-between p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file-pdf text-red-500 text-3xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-900">Evidencia de la Cuenta</p>
                                <p class="text-sm text-gray-600">{{ basename($cuenta->archivo_evidencia) }}</p>
                            </div>
                        </div>
                        <a href="{{ route('cuentas.evidencia.descargar', $cuenta) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                            <i class="fas fa-download mr-2"></i>Descargar
                        </a>
                    </div>
                    @endif
                    
                    <!-- Informe de Cumplimiento -->
                    @if($cuenta->archivo_informe_cumplimiento)
                    <div class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file-contract text-green-500 text-3xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-900">Informe de Cumplimiento de Metas</p>
                                <p class="text-sm text-gray-600">{{ basename($cuenta->archivo_informe_cumplimiento) }}</p>
                            </div>
                        </div>
                        <a href="{{ route('cuentas.informe.descargar', $cuenta) }}" 
                           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold">
                            <i class="fas fa-download mr-2"></i>Descargar
                        </a>
                    </div>
                    @endif
                    
                    @if(!$cuenta->archivo_evidencia && !$cuenta->archivo_informe_cumplimiento)
                    <p class="text-gray-500 text-center py-8">
                        <i class="fas fa-inbox text-4xl mb-2"></i><br>
                        No hay documentos adjuntos
                    </p>
                    @endif
                </div>
            </div>
            
            <!-- Historial de Estados -->
            @if($historial && $historial->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-history mr-2 text-blue-600"></i>
                    Historial de Estados
                </h3>
                
                <div class="space-y-4">
                    @foreach($historial as $registro)
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-sync text-blue-600"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-semibold text-gray-900">
                                {{ ucfirst(str_replace('_', ' ', $registro->estado_nuevo)) }}
                            </p>
                            @if($registro->observaciones)
                                <p class="text-sm text-gray-600 mt-1">{{ $registro->observaciones }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $registro->created_at->format('d/m/Y H:i') }} - 
                                {{ $registro->usuario->nombre_completo }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Timeline -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Progreso</h3>
                
                <div class="relative">
                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                    
                    <div class="space-y-6 relative">
                        <!-- Creación -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-sm text-gray-900">Creada</p>
                                <p class="text-xs text-gray-600">{{ $cuenta->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <!-- Aprobación Supervisor -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 {{ $cuenta->fecha_aprobacion_supervisor ? 'bg-green-500' : 'bg-gray-300' }} rounded-full flex items-center justify-center relative z-10">
                                <i class="fas {{ $cuenta->fecha_aprobacion_supervisor ? 'fa-check' : 'fa-clock' }} text-white text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-sm text-gray-900">Aprobación Supervisor</p>
                                @if($cuenta->fecha_aprobacion_supervisor)
                                    <p class="text-xs text-gray-600">{{ $cuenta->fecha_aprobacion_supervisor->format('d/m/Y H:i') }}</p>
                                @else
                                    <p class="text-xs text-gray-500">Pendiente</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Aprobación Alcalde -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 {{ $cuenta->fecha_aprobacion_alcalde ? 'bg-green-500' : 'bg-gray-300' }} rounded-full flex items-center justify-center relative z-10">
                                <i class="fas {{ $cuenta->fecha_aprobacion_alcalde ? 'fa-check' : 'fa-clock' }} text-white text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-sm text-gray-900">Aprobación Alcalde</p>
                                @if($cuenta->fecha_aprobacion_alcalde)
                                    <p class="text-xs text-gray-600">{{ $cuenta->fecha_aprobacion_alcalde->format('d/m/Y H:i') }}</p>
                                @else
                                    <p class="text-xs text-gray-500">Pendiente</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Pago -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 {{ $cuenta->fecha_pago ? 'bg-green-500' : 'bg-gray-300' }} rounded-full flex items-center justify-center relative z-10">
                                <i class="fas {{ $cuenta->fecha_pago ? 'fa-check-double' : 'fa-clock' }} text-white text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-sm text-gray-900">Pago</p>
                                @if($cuenta->fecha_pago)
                                    <p class="text-xs text-gray-600">{{ $cuenta->fecha_pago->format('d/m/Y H:i') }}</p>
                                @else
                                    <p class="text-xs text-gray-500">Pendiente</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información de Pago -->
            @if($cuenta->pago)
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-green-900 mb-4">
                    <i class="fas fa-money-check-alt mr-2"></i>
                    Información de Pago
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-green-700">Comprobante</p>
                        <p class="font-semibold text-green-900">{{ $cuenta->pago->numero_comprobante }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-green-700">Valor Pagado</p>
                        <p class="font-semibold text-green-900 text-lg">${{ number_format($cuenta->pago->valor_pagado, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-green-700">Fecha de Pago</p>
                        <p class="font-semibold text-green-900">{{ $cuenta->pago->fecha_pago->format('d/m/Y') }}</p>
                    </div>
                    @if($cuenta->pago->archivo_comprobante)
                    <a href="#" class="block w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-center font-semibold">
                        <i class="fas fa-download mr-2"></i>Descargar Comprobante
                    </a>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Cuenta por Pagar -->
            @if($cuenta->cuentaPorPagar)
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-orange-900 mb-4">
                    <i class="fas fa-hourglass-half mr-2"></i>
                    Cuenta por Pagar
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-orange-700">Número</p>
                        <p class="font-semibold text-orange-900">{{ $cuenta->cuentaPorPagar->numero_cuenta_pagar }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-orange-700">Valor Pendiente</p>
                        <p class="font-semibold text-orange-900 text-lg">${{ number_format($cuenta->cuentaPorPagar->valor_pendiente, 0) }}</p>
                    </div>
                    @if($cuenta->cuentaPorPagar->fecha_estimada_pago)
                    <div>
                        <p class="text-sm text-orange-700">Fecha Estimada</p>
                        <p class="font-semibold text-orange-900">{{ $cuenta->cuentaPorPagar->fecha_estimada_pago->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    <a href="{{ route('cuentas-por-pagar.show', $cuenta->cuentaPorPagar) }}" 
                       class="block w-full px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition text-center font-semibold">
                        <i class="fas fa-eye mr-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
            @endif
            
            <!-- Acciones -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Acciones</h3>
                <div class="space-y-2">
                    <button onclick="window.print()" 
                            class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-semibold">
                        <i class="fas fa-print mr-2"></i>Imprimir
                    </button>
                    
                    @if(auth()->user()->esContratista())
                    <a href="{{ route('contratista.cuentas.index') }}" 
                       class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Volver a Mis Cuentas
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection