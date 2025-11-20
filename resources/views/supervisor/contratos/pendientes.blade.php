@extends('layouts.app')

@section('title', 'Contratos Pendientes de Aprobación')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Contratos Pendientes de Aprobación</h1>
                <p class="mt-2 text-yellow-100">Revisa y aprueba los contratos enviados por contratistas</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg px-4 py-3">
                <p class="text-sm text-yellow-100">Pendientes</p>
                <p class="text-3xl font-bold">{{ $contratos->total() }}</p>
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
                       placeholder="Buscar por nombre de contrato o contratista..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i>Buscar
            </button>
            <a href="{{ route('supervisor.contratos.pendientes') }}" 
               class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                <i class="fas fa-times mr-2"></i>Limpiar
            </a>
        </form>
    </div>
    
    <!-- Lista de Contratos -->
    @if($contratos->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($contratos as $contrato)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- Encabezado -->
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-file-contract text-yellow-600 text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900">{{ $contrato->nombre }}</h3>
                                    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-600">
                                        <span>
                                            <i class="fas fa-user mr-1"></i>
                                            {{ $contrato->contratista->nombre_completo }}
                                        </span>
                                        <span>
                                            <i class="fas fa-envelope mr-1"></i>
                                            {{ $contrato->contratista->email }}
                                        </span>
                                        <span>
                                            <i class="fas fa-calendar mr-1"></i>
                                            Enviado {{ $contrato->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Descripción -->
                            @if($contrato->descripcion)
                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-700">{{ Str::limit($contrato->descripcion, 200) }}</p>
                            </div>
                            @endif
                            
                            <!-- Detalles -->
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-dollar-sign text-green-600"></i>
                                    <div>
                                        <p class="text-xs text-gray-600">Valor</p>
                                        <p class="font-bold text-gray-900">${{ number_format($contrato->valor, 0) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-paperclip text-blue-600"></i>
                                    <div>
                                        <p class="text-xs text-gray-600">Documento</p>
                                        @if($contrato->archivo_contrato)
                                            <a href="{{ route('contratos.descargar', $contrato) }}" 
                                               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                                <i class="fas fa-download mr-1"></i>Descargar
                                            </a>
                                        @else
                                            <p class="text-sm text-gray-500">Sin archivo</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clock text-orange-600"></i>
                                    <div>
                                        <p class="text-xs text-gray-600">Estado</p>
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-semibold">
                                            Pendiente Aprobación
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones -->
                    <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-end space-x-3">
                        <a href="{{ route('contratos.show', $contrato) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-eye mr-2"></i>Ver Detalles
                        </a>
                        
                        <!-- Botón Aprobar -->
                        <button x-data @click="$dispatch('open-modal-aprobar', { contratoId: {{ $contrato->id }}, contratoNombre: '{{ $contrato->nombre }}' })"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check mr-2"></i>Aprobar
                        </button>
                        
                        <!-- Botón Rechazar -->
                        <button x-data @click="$dispatch('open-modal-rechazar', { contratoId: {{ $contrato->id }}, contratoNombre: '{{ $contrato->nombre }}' })"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-times mr-2"></i>Rechazar
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Paginación -->
        <div class="mt-6">
            {{ $contratos->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">¡Excelente!</h3>
            <p class="text-gray-600">No hay contratos pendientes de aprobación</p>
        </div>
    @endif
</div>

<!-- Modal Aprobar -->
<div x-data="{ 
    show: false, 
    contratoId: null, 
    contratoNombre: '' 
}" 
     @open-modal-aprobar.window="show = true; contratoId = $event.detail.contratoId; contratoNombre = $event.detail.contratoNombre"
     x-show="show"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="show = false"></div>
    
    <!-- Modal -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6" @click.away="show = false">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-green-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Aprobar Contrato</h3>
                <p class="text-sm text-gray-600 mb-4">
                    ¿Estás seguro de aprobar el contrato <strong x-text="contratoNombre"></strong>?
                </p>
                <p class="text-xs text-gray-500 mb-6">
                    Una vez aprobado, podrás asignar actividades a este contrato.
                </p>
            </div>
            
            <form :action="`/supervisor/contratos/${contratoId}/aprobar`" method="POST" class="space-y-4">
                @csrf
                <div class="flex space-x-3">
                    <button type="button" 
                            @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Sí, Aprobar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rechazar -->
<div x-data="{ 
    show: false, 
    contratoId: null, 
    contratoNombre: '' 
}" 
     @open-modal-rechazar.window="show = true; contratoId = $event.detail.contratoId; contratoNombre = $event.detail.contratoNombre"
     x-show="show"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="show = false"></div>
    
    <!-- Modal -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6" @click.away="show = false">
            <div class="text-center mb-4">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-times text-red-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Rechazar Contrato</h3>
                <p class="text-sm text-gray-600">
                    ¿Por qué rechazas el contrato <strong x-text="contratoNombre"></strong>?
                </p>
            </div>
            
            <form :action="`/supervisor/contratos/${contratoId}/rechazar`" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Motivo del Rechazo <span class="text-red-500">*</span>
                    </label>
                    <textarea name="motivo_rechazo" 
                              rows="4"
                              required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                              placeholder="Explica detalladamente el motivo del rechazo..."></textarea>
                    <p class="text-xs text-gray-500 mt-2">
                        El contratista recibirá este mensaje y podrá corregir el contrato.
                    </p>
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" 
                            @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Rechazar Contrato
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