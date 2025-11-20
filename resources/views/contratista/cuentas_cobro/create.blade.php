@extends('layouts.app')
@section('title', 'Crear Cuenta de Cobro')
@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Crear Cuenta de Cobro</h1>
            <p class="text-gray-600 mt-2">{{ $actividad->nombre }}</p>
        </div>
        <a href="{{ route('contratista.actividades.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg">
            Volver
        </a>
    </div>
    
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
        <p class="text-sm text-blue-800">
            <i class="fas fa-info-circle mr-2"></i>
            Esta cuenta de cobro está relacionada con la actividad aprobada: <strong>{{ $actividad->nombre }}</strong>
        </p>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('contratista.cuentas.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="actividad_id" value="{{ $actividad->id }}">
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre de la Cuenta <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Valor a Cobrar <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">$</span>
                        <input type="number" name="valor" required min="0" step="0.01"
                               class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                    <textarea name="descripcion" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Evidencia de Cuenta <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="archivo_evidencia" required
                           accept=".pdf,.doc,.docx,.zip"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX, ZIP (Max 20MB)</p>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="{{ route('contratista.actividades.index') }}" 
                       class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg">Cancelar</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                        <i class="fas fa-save mr-2"></i> Crear Cuenta de Cobro
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection