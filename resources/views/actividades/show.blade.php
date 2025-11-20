@extends('layouts.app')

@section('title', 'Detalles de Actividad')

@section('content')
<div class="space-y-6">
    
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <span class="mx-2">/</span>
        @if(auth()->user()->esContratista())
            <a href="{{ route('contratista.actividades.index') }}" class="hover:text-blue-600">Mis Actividades</a>
        @elseif(auth()->user()->esSupervisor())
            <a href="{{ route('supervisor.actividades.pendientes') }}" class="hover:text-blue-600">Actividades</a>
        @endif
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $actividad->nombre }}</span>
    </nav>
    
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-2">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $actividad->nombre }}</h1>
                    
                    <!-- Badge de Estado -->
                    @if($actividad->estado === 'pendiente')
                        <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-clock mr-1"></i>Pendiente
                        </span>
                    @elseif($actividad->estado === 'en_progreso')
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-spinner mr-1"></i>En Progreso
                        </span>
                    @elseif($actividad->estado === 'completada_pendiente_validacion')
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-hourglass-half mr-1"></i>En Validación
                        </span>
                    @elseif($actividad->estado === 'aprobada')
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Aprobada
                        </span>
                    @elseif($actividad->estado === 'rechazada')
                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-times-circle mr-1"></i>Rechazada
                        </span>
                    @endif
                </div>
                
                <p class="text-gray-600">
                    <i class="fas fa-file-contract mr-2"></i>
                    <a href="{{ route('contratos.show', $actividad->contrato) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        {{ $actividad->contrato->nombre }}
                    </a>
                </p>
            </div>
            
            <!-- Acciones Principales -->
            <div class="flex space-x-2">
                @if(auth()->user()->esContratista())
                    <!-- Botones para Contratista -->
                    @if(in_array($actividad->estado, ['pendiente', 'en_progreso', 'rechazada']))
                        <button @click="$dispatch('open-modal', 'cargar-evidencia-{{ $actividad->id }}')"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            <i class="fas fa-upload mr-2"></i>
                            {{ $actividad->archivo_evidencia ? 'Actualizar' : 'Cargar' }} Evidencia
                        </button>
                    @endif
                    
                    @if($actividad->puedeGenerarCuentaCobro())
                        <a href="{{ route('contratista.cuentas.create', $actividad) }}" 
                           class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Crear Cuenta de Cobro
                        </a>
                    @endif
                @elseif(auth()->user()->esSupervisor())
                    <!-- Botones para Supervisor -->
                    @if($actividad->estado === 'completada_pendiente_validacion')
                        <button @click="$dispatch('open-modal', 'aprobar-actividad')"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                            <i class="fas fa-check mr-2"></i>
                            Aprobar
                        </button>
                        <button @click="$dispatch('open-modal', 'rechazar-actividad')"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold">
                            <i class="fas fa-times mr-2"></i>
                            Rechazar
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Información Principal -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Descripción -->
            @if($actividad->descripcion)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-align-left mr-2 text-blue-600"></i>
                    Descripción
                </h2>
                <p class="text-gray-700 leading-relaxed">{{ $actividad->descripcion }}</p>
            </div>
            @endif
            
            <!-- Evidencia Cargada -->
            @if($actividad->archivo_evidencia)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                    Evidencia
                </h2>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                                @php
                                    $extension = pathinfo($actividad->archivo_evidencia, PATHINFO_EXTENSION);
                                @endphp
                                @if(in_array($extension, ['pdf']))
                                    <i class="fas fa-file-pdf text-red-500 text-3xl"></i>
                                @elseif(in_array($extension, ['doc', 'docx']))
                                    <i class="fas fa-file-word text-blue-500 text-3xl"></i>
                                @elseif(in_array($extension, ['jpg', 'jpeg', 'png']))
                                    <i class="fas fa-file-image text-green-500 text-3xl"></i>
                                @elseif(in_array($extension, ['zip']))
                                    <i class="fas fa-file-archive text-yellow-500 text-3xl"></i>
                                @else
                                    <i class="fas fa-file text-gray-500 text-3xl"></i>
                                @endif
                            </div>
                            <div class="ml-4">
                                <p class="font-semibold text-gray-900">{{ basename($actividad->archivo_evidencia) }}</p>
                                <p class="text-sm text-gray-600">
                                    Cargado el {{ $actividad->fecha_completada->format('d/m/Y') }} a las {{ $actividad->fecha_completada->format('H:i') }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('actividades.evidencia.descargar', $actividad) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            <i class="fas fa-download mr-2"></i>
                            Descargar
                        </a>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Observaciones del Supervisor -->
            @if($actividad->observaciones_supervisor)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-comment-alt mr-2 {{ $actividad->estado === 'rechazada' ? 'text-red-600' : 'text-blue-600' }}"></i>
                    Observaciones del Supervisor
                </h2>
                
                <div class="p-4 {{ $actividad->estado === 'rechazada' ? 'bg-red-50 border border-red-200' : 'bg-blue-50 border border-blue-200' }} rounded-lg">
                    <p class="text-sm {{ $actividad->estado === 'rechazada' ? 'text-red-800' : 'text-blue-800' }} leading-relaxed">
                        {{ $actividad->observaciones_supervisor }}
                    </p>
                </div>
            </div>
            @endif
            
            <!-- Cuenta de Cobro Asociada -->
            @if($actividad->cuentaCobro)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-file-invoice-dollar mr-2 text-purple-600"></i>
                    Cuenta de Cobro
                </h2>
                
                <div class="border border-purple-200 bg-purple-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $actividad->cuentaCobro->numero_cuenta }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $actividad->cuentaCobro->nombre }}</p>
                            <p class="text-sm font-semibold text-green-600 mt-2">
                                ${{ number_format($actividad->cuentaCobro->valor, 0) }}
                            </p>
                        </div>
                        <a href="{{ route('cuentas.show', $actividad->cuentaCobro) }}" 
                           class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
                            Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Historial de Cambios -->
            @if($historial->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-history mr-2 text-gray-600"></i>
                    Historial de Cambios
                </h2>
                
                <div class="space-y-4">
                    @foreach($historial as $cambio)
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-history text-gray-500"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $cambio->usuario->nombre_completo }}
                                </p>
                                <span class="text-xs text-gray-500">
                                    {{ $cambio->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-700 mt-1">
                                Cambió el estado a: 
                                <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $cambio->estado_nuevo)) }}</span>
                            </p>
                            @if($cambio->observaciones)
                            <p class="text-sm text-gray-600 mt-1 italic">
                                "{{ $cambio->observaciones }}"
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Información Lateral -->
        <div class="space-y-6">
            
            <!-- Detalles de la Actividad -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Información</h2>
                
                <div class="space-y-4">
                    <!-- Contratista -->
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Contratista</p>
                        <p class="font-semibold text-gray-900">
                            {{ $actividad->contrato->contratista->nombre_completo }}
                        </p>
                    </div>
                    
                    <!-- Creada por -->
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Asignada por</p>
                        <p class="font-semibold text-gray-900">
                            {{ $actividad->creador->nombre_completo }}
                        </p>
                    </div>
                    
                    <!-- Fecha Límite -->
                    @if($actividad->fecha_limite)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Fecha Límite</p>
                        <p class="font-semibold {{ $actividad->fecha_limite->isPast() && $actividad->estado !== 'aprobada' ? 'text-red-600' : 'text-gray-900' }}">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            {{ $actividad->fecha_limite->format('d/m/Y') }}
                        </p>
                        @if($actividad->fecha_limite->isPast() && $actividad->estado !== 'aprobada')
                        <p class="text-xs text-red-600 mt-1">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Vencida hace {{ $actividad->fecha_limite->diffForHumans() }}
                        </p>
                        @else
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $actividad->fecha_limite->diffForHumans() }}
                        </p>
                        @endif
                    </div>
                    @endif
                    
                    <!-- Fecha de Completado -->
                    @if($actividad->fecha_completada)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Completada</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-check mr-1 text-green-600"></i>
                            {{ $actividad->fecha_completada->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @endif
                    
                    <!-- Fecha de Aprobación -->
                    @if($actividad->fecha_aprobada)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Aprobada</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-thumbs-up mr-1 text-green-600"></i>
                            {{ $actividad->fecha_aprobada->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @endif
                    
                    <!-- Fecha de Rechazo -->
                    @if($actividad->fecha_rechazada)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Rechazada</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-times mr-1 text-red-600"></i>
                            {{ $actividad->fecha_rechazada->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Acciones</h2>
                
                <div class="space-y-2">
                    <a href="{{ route('contratos.show', $actividad->contrato) }}" 
                       class="block w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-center font-semibold">
                        <i class="fas fa-file-contract mr-2"></i>
                        Ver Contrato
                    </a>
                    
                    @if($actividad->archivo_evidencia)
                    <a href="{{ route('actividades.evidencia.descargar', $actividad) }}" 
                       class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                        <i class="fas fa-download mr-2"></i>
                        Descargar Evidencia
                    </a>
                    @endif
                    
                    @if(auth()->user()->esContratista())
                        @if(in_array($actividad->estado, ['pendiente', 'en_progreso', 'rechazada']))
                        <button @click="$dispatch('open-modal', 'cargar-evidencia-{{ $actividad->id }}')"
                                class="block w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-center font-semibold">
                            <i class="fas fa-upload mr-2"></i>
                            {{ $actividad->archivo_evidencia ? 'Actualizar' : 'Cargar' }} Evidencia
                        </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modales -->
@if(auth()->user()->esContratista())
    @include('contratista.actividades.modals.cargar-evidencia', ['actividad' => $actividad])
@endif

@if(auth()->user()->esSupervisor() && $actividad->estado === 'completada_pendiente_validacion')
    <!-- Modales de Supervisor (por crear) -->
@endif

@endsection