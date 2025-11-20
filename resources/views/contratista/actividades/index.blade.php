@extends('layouts.app')

@section('title', 'Mis Actividades')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Mis Actividades</h1>
        <p class="text-gray-600 mt-2">Gestiona las actividades asignadas a tus contratos</p>
    </div>
    
    <!-- Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-600">Pendientes</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">
                {{ $actividades->where('estado', 'pendiente')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-600">En Validación</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">
                {{ $actividades->where('estado', 'completada_pendiente_validacion')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-sm text-gray-600">Aprobadas</p>
            <p class="text-2xl font-bold text-green-600 mt-1">
                {{ $actividades->where('estado', 'aprobada')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <p class="text-sm text-gray-600">Rechazadas</p>
            <p class="text-2xl font-bold text-red-600 mt-1">
                {{ $actividades->where('estado', 'rechazada')->count() }}
            </p>
        </div>
    </div>
    
    <!-- Lista de Actividades -->
    <div class="space-y-4">
        @forelse($actividades as $actividad)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-xl font-bold text-gray-900">{{ $actividad->nombre }}</h3>
                            
                            @if($actividad->estado === 'pendiente')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-clock mr-1"></i> Pendiente
                                </span>
                            @elseif($actividad->estado === 'en_progreso')
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-spinner mr-1"></i> En Progreso
                                </span>
                            @elseif($actividad->estado === 'completada_pendiente_validacion')
                                <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-hourglass-half mr-1"></i> En Validación
                                </span>
                            @elseif($actividad->estado === 'aprobada')
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-check-circle mr-1"></i> Aprobada
                                </span>
                            @elseif($actividad->estado === 'rechazada')
                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-times-circle mr-1"></i> Rechazada
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-file-contract mr-1"></i>
                            Contrato: <span class="font-semibold">{{ $actividad->contrato->nombre }}</span>
                        </p>
                        
                        @if($actividad->descripcion)
                        <p class="text-sm text-gray-700 mb-3">{{ $actividad->descripcion }}</p>
                        @endif
                        
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            @if($actividad->fecha_limite)
                            <span class="{{ $actividad->fecha_limite->isPast() && $actividad->estado === 'pendiente' ? 'text-red-600 font-semibold' : '' }}">
                                <i class="fas fa-calendar mr-1"></i>
                                Límite: {{ $actividad->fecha_limite->format('d/m/Y') }}
                                @if($actividad->fecha_limite->isPast() && $actividad->estado === 'pendiente')
                                    <span class="text-red-600">(Vencida)</span>
                                @endif
                            </span>
                            @endif
                            
                            <span>
                                <i class="fas fa-user mr-1"></i>
                                Asignada por: {{ $actividad->creador->nombre_completo }}
                            </span>
                        </div>
                        
                        <!-- Observaciones del Supervisor -->
                        @if($actividad->estado === 'rechazada' && $actividad->observaciones_supervisor)
                        <div class="mt-4 p-3 bg-red-50 border-l-4 border-red-500 rounded">
                            <p class="text-sm font-semibold text-red-900 mb-1">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Observaciones del Supervisor:
                            </p>
                            <p class="text-sm text-red-800">{{ $actividad->observaciones_supervisor }}</p>
                        </div>
                        @endif
                        
                        @if($actividad->estado === 'aprobada' && $actividad->observaciones_supervisor)
                        <div class="mt-4 p-3 bg-green-50 border-l-4 border-green-500 rounded">
                            <p class="text-sm font-semibold text-green-900 mb-1">
                                <i class="fas fa-check-circle mr-1"></i>
                                Observaciones del Supervisor:
                            </p>
                            <p class="text-sm text-green-800">{{ $actividad->observaciones_supervisor }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="flex flex-col items-end space-y-2 ml-4">
                        <!-- Ver Detalles -->
                        <a href="{{ route('actividades.show', $actividad) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-eye mr-1"></i> Ver Detalles
                        </a>
                        
                        <!-- Cargar Evidencia -->
                        @if(in_array($actividad->estado, ['pendiente', 'en_progreso', 'rechazada']))
                        <button @click="$dispatch('open-modal-cargar-evidencia', { actividadId: {{ $actividad->id }}, actividadNombre: '{{ $actividad->nombre }}' })" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                            <i class="fas fa-upload mr-1"></i>
                            {{ $actividad->archivo_evidencia ? 'Actualizar' : 'Cargar' }} Evidencia
                        </button>
                        @endif
                        
                        <!-- Descargar Evidencia -->
                        @if($actividad->archivo_evidencia)
                        <a href="{{ route('actividades.evidencia.descargar', $actividad) }}" 
                           class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-sm">
                            <i class="fas fa-download mr-1"></i> Descargar
                        </a>
                        @endif
                        
                        <!-- Crear Cuenta de Cobro -->
                        @if($actividad->puedeGenerarCuentaCobro())
                        <a href="{{ route('contratista.cuentas.create', $actividad) }}" 
                           class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> Crear Cuenta
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-tasks text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No tienes actividades asignadas</h3>
            <p class="text-gray-600">Las actividades serán asignadas por el supervisor una vez que tus contratos sean aprobados</p>
        </div>
        @endforelse
    </div>
    
    <!-- Paginación -->
    @if($actividades->hasPages())
    <div class="bg-white rounded-lg shadow-md p-4">
        {{ $actividades->links() }}
    </div>
    @endif
</div>

<!-- Modal Cargar Evidencia -->
<div x-data="{ 
        open: false, 
        actividadId: null, 
        actividadNombre: '' 
     }" 
     @open-modal-cargar-evidencia.window="
        open = true; 
        actividadId = $event.detail.actividadId; 
        actividadNombre = $event.detail.actividadNombre;
     "
     x-show="open" 
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4">
        <!-- Overlay -->
        <div x-show="open" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             @click="open = false"
             class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
        
        <!-- Modal -->
        <div x-show="open" 
             x-transition
             class="relative bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
            
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Cargar Evidencia</h3>
                    <p class="text-sm text-gray-600 mt-1" x-text="actividadNombre"></p>
                </div>
                <button @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form :action="`{{ url('contratista/actividades') }}/${actividadId}/evidencia`" 
                    method="POST" 
                    enctype="multipart/form-data" 
                    class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Archivo de Evidencia <span class="text-red-500">*</span>
                    </label>
                    <input type="file" 
                           name="archivo_evidencia" 
                           required
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle"></i>
                        Formatos: PDF, DOC, DOCX, JPG, PNG, ZIP (Máx. 20MB)
                    </p>
                </div>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-lightbulb mr-2"></i>
                        La evidencia será revisada por el supervisor antes de aprobar la actividad.
                    </p>
                </div>
                
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" 
                            @click="open = false"
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                        <i class="fas fa-upload mr-2"></i>
                        Cargar Evidencia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection