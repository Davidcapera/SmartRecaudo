@extends('layouts.app')

@section('title', 'Contratos Aprobados')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Contratos Aprobados</h1>
        <p class="text-gray-600 mt-1">Gestiona actividades de los contratos aprobados</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Total Aprobados</p>
            <p class="text-2xl font-bold">{{ $contratos->total() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">En Ejecución</p>
            <p class="text-2xl font-bold">{{ $contratos->where('estado', 'en_ejecucion')->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Valor Total</p>
            <p class="text-2xl font-bold text-green-600">${{ number_format($contratos->sum('valor'), 0) }}</p>
        </div>
    </div>
    
    <div class="space-y-4">
        @forelse($contratos as $contrato)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full font-semibold">
                            {{ $contrato->estado === 'en_ejecucion' ? 'En Ejecución' : 'Aprobado' }}
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                            {{ $contrato->actividades->count() }} actividades
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $contrato->nombre }}</h3>
                    
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                        <span><i class="fas fa-user mr-1"></i>{{ $contrato->contratista->nombre_completo }}</span>
                        <span><i class="fas fa-dollar-sign text-green-600 mr-1"></i>
                            <span class="font-semibold text-green-600">${{ number_format($contrato->valor, 0) }}</span>
                        </span>
                        <span><i class="fas fa-calendar mr-1"></i>Aprobado: {{ $contrato->fecha_aprobacion->format('d/m/Y') }}</span>
                    </div>
                </div>
                
                <div class="flex flex-col space-y-2 ml-4">
                    <a href="{{ route('contratos.show', $contrato) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center text-sm">
                        <i class="fas fa-eye mr-1"></i>Ver Detalles
                    </a>
                    <button onclick="openActivityModal({{ $contrato->id }}, '{{ $contrato->nombre }}')"
                            class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-center text-sm">
                        <i class="fas fa-plus mr-1"></i>Agregar Actividad
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
            <p class="text-gray-600">No hay contratos aprobados aún</p>
        </div>
        @endforelse
    </div>
    
    @if($contratos->hasPages())
    <div class="bg-white rounded-lg shadow px-6 py-4">
        {{ $contratos->links() }}
    </div>
    @endif
</div>

<!-- Modal Agregar Actividad -->
<div id="activityModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold">Nueva Actividad</h3>
            <button onclick="closeActivityModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form id="activityForm" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nombre de la Actividad <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nombre" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                       placeholder="Ej: Entrega de informe mensual">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                <textarea name="descripcion" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                          placeholder="Descripción detallada de la actividad"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Límite</label>
                <input type="date" name="fecha_limite"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeActivityModal()"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                    <i class="fas fa-plus mr-2"></i>Crear Actividad
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openActivityModal(contratoId, nombre) {
    document.getElementById('activityForm').action = `/supervisor/contratos/${contratoId}/actividades`;
    document.getElementById('activityModal').classList.remove('hidden');
    document.getElementById('activityModal').classList.add('flex');
}

function closeActivityModal() {
    document.getElementById('activityModal').classList.add('hidden');
    document.getElementById('activityModal').classList.remove('flex');
}

document.getElementById('activityModal').addEventListener('click', function(e) {
    if (e.target === this) closeActivityModal();
});
</script>
@endpush
@endsection