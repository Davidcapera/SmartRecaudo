@extends('layouts.app')
@section('title', 'Mis Cuentas de Cobro')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Mis Cuentas de Cobro</h1>
        <p class="text-gray-600 mt-2">Gestiona las cuentas de cobro de tus actividades completadas</p>
    </div>
    
    <!-- Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-600">Total</p>
            <p class="text-2xl font-bold">{{ $cuentas->total() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-600">Pendientes</p>
            <p class="text-2xl font-bold text-yellow-600">
                {{ $cuentas->where('estado', 'pendiente_supervisor')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-600">En Proceso</p>
            <p class="text-2xl font-bold text-blue-600">
                {{ $cuentas->whereIn('estado', ['aprobada_supervisor', 'pendiente_tesoreria', 'pendiente_alcalde'])->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-sm text-gray-600">Pagadas</p>
            <p class="text-2xl font-bold text-green-600">
                {{ $cuentas->where('estado', 'pagada')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
            <p class="text-sm text-gray-600">Total Pagado</p>
            <p class="text-xl font-bold text-green-600">
                ${{ number_format($cuentas->where('estado', 'pagada')->sum('valor'), 0) }}
            </p>
        </div>
    </div>
    
    <!-- Lista de Cuentas -->
    <div class="space-y-4">
        @forelse($cuentas as $cuenta)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h3 class="text-xl font-bold text-gray-900">{{ $cuenta->numero_cuenta }}</h3>
                        <!-- Badge de estado dinámico -->
                    </div>
                    <p class="text-sm text-gray-600 mb-2">{{ $cuenta->nombre }}</p>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <p class="text-xs text-gray-500">Contrato</p>
                            <p class="text-sm font-semibold">{{ $cuenta->contrato->nombre }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Valor</p>
                            <p class="text-sm font-semibold text-green-600">${{ number_format($cuenta->valor, 0) }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('cuentas.show', $cuenta) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Ver Detalles
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-file-invoice-dollar text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No tienes cuentas de cobro</h3>
            <p class="text-gray-600">Las cuentas de cobro se crean después de completar y aprobar actividades</p>
        </div>
        @endforelse
    </div>
    
    @if($cuentas->hasPages())
    <div class="bg-white rounded-lg shadow p-4">{{ $cuentas->links() }}</div>
    @endif
</div>
@endsection