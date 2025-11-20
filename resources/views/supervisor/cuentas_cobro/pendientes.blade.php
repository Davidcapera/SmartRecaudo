@extends('layouts.app')

@section('title', 'Cuentas de Cobro Pendientes')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-500 to-purple-700 rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Cuentas de Cobro Pendientes</h1>
                <p class="mt-2 text-purple-100">Aprueba las cuentas y adjunta el informe de cumplimiento de metas</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg px-4 py-3">
                <p class="text-sm text-purple-100">Pendientes</p>
                <p class="text-3xl font-bold">{{ $cuentas->total() }}</p>
            </div>
        </div>
    </div>
    
    <!-- Lista de Cuentas de Cobro -->
    @if($cuentas->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($cuentas as $cuenta)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-invoice-dollar text-purple-600 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900">{{ $cuenta->numero_cuenta }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $cuenta->nombre }}</p>
                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-600">
                                    <span><i class="fas fa-user mr-1"></i>{{ $cuenta->contratista->nombre_completo }}</span>
                                    <span><i class="fas fa-file-contract mr-1"></i>{{ $cuenta->contrato->nombre }}</span>
                                    <span><i class="fas fa-tasks mr-1"></i>{{ $cuenta->actividad->nombre }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Detalles -->
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 bg-green-50 rounded-lg">
                                <p class="text-xs text-gray-600">Valor de la Cuenta</p>
                                <p class="text-2xl font-bold text-green-600">${{ number_format($cuenta->valor, 0) }}</p>
                            </div>
                            <div class="p-4 bg-blue-50 rounded-lg">
                                <p class="text-xs text-gray-600">Evidencia Adjunta</p>
                                <a href="{{ route('cuentas.evidencia.descargar', $cuenta) }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    <i class="fas fa-download mr-1"></i>Descargar
                                </a>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-600">Fecha de Envío</p>
                                <p class="text-sm font-medium text-gray-900">{{ $cuenta->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Acciones -->
                <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <a href="{{ route('cuentas.show', $cuenta) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-eye mr-2"></i>Ver Detalles
                    </a>
                    <button x-data @click="$dispatch('open-modal-aprobar', { cuentaId: {{ $cuenta->id }}, cuentaNumero: '{{ $cuenta->numero_cuenta }}' })"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i>Aprobar
                    </button>
                    <button x-data @click="$dispatch('open-modal-rechazar', { cuentaId: {{ $cuenta->id }}, cuentaNumero: '{{ $cuenta->numero_cuenta }}' })"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i>Rechazar
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $cuentas->links() }}</div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">¡Todo al día!</h3>
            <p class="text-gray-600">No hay cuentas de cobro pendientes</p>
        </div>
    @endif
</div>

<!-- Modal Aprobar con Informe -->
<div x-data="{ show: false, cuentaId: null, cuentaNumero: '' }" 
     @open-modal-aprobar.window="show = true; cuentaId = $event.detail.cuentaId; cuentaNumero = $event.detail.cuentaNumero"
     x-show="show" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="show = false"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold mb-4">Aprobar Cuenta de Cobro</h3>
            <form :action="`/supervisor/cuentas-cobro/${cuentaId}/aprobar`" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Informe de Cumplimiento de Metas <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="archivo_informe_cumplimiento" required accept=".pdf,.doc,.docx"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC o DOCX (Máx. 10MB)</p>
                </div>
                <div class="flex space-x-3">
                    <button type="button" @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancelar
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Aprobar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rechazar (similar a anteriores) -->
<div x-data="{ show: false, cuentaId: null }" 
     @open-modal-rechazar.window="show = true; cuentaId = $event.detail.cuentaId"
     x-show="show" x-cloak class="fixed inset-0 z-50" style="display: none;">
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="show = false"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <h3 class="text-lg font-bold mb-4">Rechazar Cuenta de Cobro</h3>
            <form :action="`/supervisor/cuentas-cobro/${cuentaId}/rechazar`" method="POST" class="space-y-4">
                @csrf
                <textarea name="motivo_rechazo" rows="4" required
                          class="w-full px-4 py-2 border rounded-lg"
                          placeholder="Motivo del rechazo..."></textarea>
                <div class="flex space-x-3">
                    <button type="button" @click="show = false"
                            class="flex-1 px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg">Rechazar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>[x-cloak] { display: none !important; }</style>
@endpush
@endsection