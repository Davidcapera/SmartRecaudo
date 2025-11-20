@extends('layouts.app')

@section('title', 'Mis Contratos')

@section('content')
<div class="space-y-6">
    
    <!-- Header con Botón Cargar Contrato -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mis Contratos</h1>
            <p class="text-gray-600 mt-1">Administra todos tus contratos con la alcaldía</p>
        </div>
        <button type="button" 
                onclick="openUploadModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
            <i class="fas fa-upload mr-2"></i>
            Cargar Contrato
        </button>
    </div>
    
    <!-- Estadísticas Rápidas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-sm text-gray-600">Aprobados</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $contratos->where('estado', 'aprobado')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-600">Pendientes</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $contratos->where('estado', 'pendiente_aprobacion')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <p class="text-sm text-gray-600">Rechazados</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $contratos->where('estado', 'rechazado')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-600">En Ejecución</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $contratos->where('estado', 'en_ejecucion')->count() }}
            </p>
        </div>
    </div>
    
    <!-- Lista de Contratos -->
    <div class="bg-white rounded-lg shadow-md">
        @if($contratos->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($contratos as $contrato)
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-file-contract text-blue-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $contrato->nombre }}</h3>
                                    @if($contrato->descripcion)
                                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($contrato->descripcion, 150) }}</p>
                                    @endif
                                    
                                    <div class="flex flex-wrap items-center gap-3 mt-3">
                                        <!-- Estado -->
                                        @if($contrato->estado === 'aprobado')
                                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full font-semibold">
                                                <i class="fas fa-check-circle mr-1"></i>Aprobado
                                            </span>
                                        @elseif($contrato->estado === 'pendiente_aprobacion')
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded-full font-semibold">
                                                <i class="fas fa-clock mr-1"></i>Pendiente Aprobación
                                            </span>
                                        @elseif($contrato->estado === 'rechazado')
                                            <span class="px-3 py-1 bg-red-100 text-red-800 text-sm rounded-full font-semibold">
                                                <i class="fas fa-times-circle mr-1"></i>Rechazado
                                            </span>
                                        @elseif($contrato->estado === 'en_ejecucion')
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-semibold">
                                                <i class="fas fa-spinner mr-1"></i>En Ejecución
                                            </span>
                                        @elseif($contrato->estado === 'finalizado')
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-sm rounded-full font-semibold">
                                                <i class="fas fa-flag-checkered mr-1"></i>Finalizado
                                            </span>
                                        @endif
                                        
                                        <!-- Valor -->
                                        <span class="text-sm text-gray-600">
                                            <i class="fas fa-dollar-sign mr-1"></i>
                                            <span class="font-semibold text-green-600">${{ number_format($contrato->valor, 0) }}</span>
                                        </span>
                                        
                                        <!-- Fecha -->
                                        <span class="text-sm text-gray-600">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $contrato->created_at->format('d/m/Y') }}
                                        </span>
                                        
                                        @if($contrato->supervisor)
                                            <span class="text-sm text-gray-600">
                                                <i class="fas fa-user-tie mr-1"></i>
                                                {{ $contrato->supervisor->nombre_completo }}
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Mensaje de Rechazo -->
                                    @if($contrato->estado === 'rechazado' && $contrato->motivo_rechazo)
                                        <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                            <p class="text-sm font-semibold text-red-900">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Motivo del rechazo:
                                            </p>
                                            <p class="text-sm text-red-800 mt-1">{{ $contrato->motivo_rechazo }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Acciones -->
                        <div class="flex flex-col space-y-2 ml-4">
                            <a href="{{ route('contratos.show', $contrato) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center text-sm">
                                <i class="fas fa-eye mr-1"></i>Ver Detalles
                            </a>
                            
                            @if($contrato->archivo_contrato)
                                <a href="{{ route('contratos.descargar', $contrato) }}" 
                                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-center text-sm">
                                    <i class="fas fa-download mr-1"></i>Descargar
                                </a>
                            @endif
                            
                            @if($contrato->estado === 'rechazado')
                                <button type="button"
                                        onclick="openUpdateModal({{ $contrato->id }}, '{{ $contrato->nombre }}', {{ $contrato->valor }}, '{{ addslashes($contrato->descripcion ?? '') }}')"
                                        class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition text-center text-sm">
                                    <i class="fas fa-upload mr-1"></i>Recargar
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Paginación -->
            @if($contratos->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $contratos->links() }}
            </div>
            @endif
        @else
            <!-- Estado Vacío -->
            <div class="text-center py-12">
                <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No tienes contratos registrados</h3>
                <p class="text-gray-600 mb-6">Comienza cargando tu primer contrato</p>
                <button type="button" 
                        onclick="openUploadModal()"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-upload mr-2"></i>
                    Cargar Primer Contrato
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Modal Cargar Nuevo Contrato -->
<div id="uploadModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Cargar Nuevo Contrato</h3>
            <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form method="POST" action="{{ route('contratista.contratos.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nombre del Contrato <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nombre" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Ej: Contrato de Servicios Profesionales">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Valor del Contrato <span class="text-red-500">*</span>
                </label>
                <input type="number" name="valor" required min="0" step="0.01"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="0.00">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                <textarea name="descripcion" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          placeholder="Descripción opcional del contrato"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Archivo del Contrato (PDF) <span class="text-red-500">*</span>
                </label>
                <input type="file" name="archivo_contrato" required accept=".pdf,.doc,.docx"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Formatos: PDF, DOC, DOCX. Máximo 10MB</p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeUploadModal()"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-upload mr-2"></i>Cargar Contrato
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Actualizar Contrato Rechazado -->
<div id="updateModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Actualizar Contrato</h3>
            <button onclick="closeUpdateModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form id="updateForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nombre del Contrato <span class="text-red-500">*</span>
                </label>
                <input type="text" id="update_nombre" name="nombre" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Valor del Contrato <span class="text-red-500">*</span>
                </label>
                <input type="number" id="update_valor" name="valor" required min="0" step="0.01"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                <textarea id="update_descripcion" name="descripcion" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nuevo Archivo del Contrato (Opcional)
                </label>
                <input type="file" name="archivo_contrato" accept=".pdf,.doc,.docx"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Dejar vacío para mantener el archivo actual</p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeUpdateModal()"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Actualizar Contrato
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openUploadModal() {
    document.getElementById('uploadModal').classList.remove('hidden');
    document.getElementById('uploadModal').classList.add('flex');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
    document.getElementById('uploadModal').classList.remove('flex');
}

function openUpdateModal(id, nombre, valor, descripcion) {
    document.getElementById('updateForm').action = `/contratista/contratos/${id}`;
    document.getElementById('update_nombre').value = nombre;
    document.getElementById('update_valor').value = valor;
    document.getElementById('update_descripcion').value = descripcion;
    document.getElementById('updateModal').classList.remove('hidden');
    document.getElementById('updateModal').classList.add('flex');
}

function closeUpdateModal() {
    document.getElementById('updateModal').classList.add('hidden');
    document.getElementById('updateModal').classList.remove('flex');
}

// Cerrar modales al hacer click fuera
document.getElementById('uploadModal').addEventListener('click', function(e) {
    if (e.target === this) closeUploadModal();
});

document.getElementById('updateModal').addEventListener('click', function(e) {
    if (e.target === this) closeUpdateModal();
});
</script>
@endpush

@endsection