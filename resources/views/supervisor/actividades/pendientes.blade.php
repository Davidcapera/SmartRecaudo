<!-- ============================================
     resources/views/supervisor/actividades/pendientes.blade.php
     ============================================ -->
@extends('layouts.app')

@section('title', 'Actividades Pendientes de Validación')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Actividades Pendientes de Validación</h1>
                <p class="mt-2 text-orange-100">Revisa y valida las evidencias enviadas por contratistas</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg px-4 py-3">
                <p class="text-sm text-orange-100">Por Validar</p>
                <p class="text-3xl font-bold">{{ $actividades->total() }}</p>
            </div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" 
                       name="buscar" 
                       value="{{ request('buscar') }}"
                       placeholder="Buscar por actividad, contrato o contratista..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i>Buscar
            </button>
        </form>
    </div>
    
    <!-- Lista de Actividades -->
    @if($actividades->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($actividades as $actividad)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clipboard-check text-orange-600 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900">{{ $actividad->nombre }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-file-contract mr-1"></i>
                                    {{ $actividad->contrato->nombre }}
                                </p>
                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-600">
                                    <span>
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $actividad->contrato->contratista->nombre_completo }}
                                    </span>
                                    <span>
                                        <i class="fas fa-calendar mr-1"></i>
                                        Completada {{ $actividad->fecha_completada->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        @if($actividad->descripcion)
                        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-700">{{ $actividad->descripcion }}</p>
                        </div>
                        @endif
                        
                        <!-- Evidencia -->
                        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                <i class="fas fa-paperclip text-blue-600 mr-2"></i>
                                Evidencia Adjunta
                            </h4>
                            <a href="{{ route('actividades.evidencia.descargar', $actividad) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-download mr-2"></i>
                                Descargar Evidencia
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Acciones -->
                <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <a href="{{ route('actividades.show', $actividad) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-eye mr-2"></i>Ver Detalles
                    </a>
                    
                    <!-- Botón Aprobar -->
                    <button x-data @click="$dispatch('open-modal-aprobar', { actividadId: {{ $actividad->id }}, actividadNombre: '{{ $actividad->nombre }}' })"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check mr-2"></i>Aprobar
                    </button>
                    
                    <!-- Botón Rechazar -->
                    <button x-data @click="$dispatch('open-modal-rechazar', { actividadId: {{ $actividad->id }}, actividadNombre: '{{ $actividad->nombre }}' })"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-times mr-2"></i>Rechazar
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6">{{ $actividades->links() }}</div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">¡Todo al día!</h3>
            <p class="text-gray-600">No hay actividades pendientes de validación</p>
        </div>
    @endif
</div>

<!-- Modales (similar a contratos pendientes) -->
<!-- Modal Aprobar -->
<div x-data="{ show: false, actividadId: null, actividadNombre: '', observaciones: '' }" 
     @open-modal-aprobar.window="show = true; actividadId = $event.detail.actividadId; actividadNombre = $event.detail.actividadNombre"
     x-show="show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="show = false"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold mb-4">Aprobar Actividad</h3>
            <form :action="`/supervisor/actividades/${actividadId}/aprobar`" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Observaciones (Opcional)
                    </label>
                    <textarea name="observaciones_supervisor" rows="3" x-model="observaciones"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                              placeholder="Comentarios adicionales..."></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="button" @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Aprobar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rechazar -->
<div x-data="{ show: false, actividadId: null, actividadNombre: '' }" 
     @open-modal-rechazar.window="show = true; actividadId = $event.detail.actividadId; actividadNombre = $event.detail.actividadNombre"
     x-show="show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="show = false"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold mb-4">Rechazar Actividad</h3>
            <form :action="`/supervisor/actividades/${actividadId}/rechazar`" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Motivo del Rechazo <span class="text-red-500">*</span>
                    </label>
                    <textarea name="observaciones_supervisor" rows="4" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                              placeholder="Explica por qué rechazas la actividad..."></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="button" @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Rechazar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>[x-cloak] { display: none !important; }</style>
@endpush
@endsection