@extends('layouts.app')
@section('title', 'Cuentas por Pagar')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Cuentas por Pagar</h1>
        <p class="text-gray-600 mt-2">Seguimiento de pagos pendientes por disponibilidad de fondos</p>
    </div>
    
    @if($cuentas->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-orange-500">
            <p class="text-sm text-gray-600">Total Pendiente</p>
            <p class="text-2xl font-bold text-orange-600">
                ${{ number_format($cuentas->sum('valor_pendiente'), 0) }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-600">Cantidad</p>
            <p class="text-2xl font-bold">{{ $cuentas->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-sm text-gray-600">Pagadas</p>
            <p class="text-2xl font-bold text-green-600">
                {{ $cuentas->where('estado', 'pagada_total')->count() }}
            </p>
        </div>
    </div>
    
    <div class="space-y-4">
        @foreach($cuentas as $cuenta)
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900">{{ $cuenta->numero_cuenta_pagar }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ $cuenta->motivo }}</p>
                    <div class="grid grid-cols-3 gap-4 mt-4">
                        <div>
                            <p class="text-xs text-gray-500">Valor Pendiente</p>
                            <p class="text-lg font-bold text-orange-600">
                                ${{ number_format($cuenta->valor_pendiente, 0) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Fecha Estimada</p>
                            <p class="text-sm font-semibold">
                                {{ $cuenta->fecha_estimada_pago ? $cuenta->fecha_estimada_pago->format('d/m/Y') : 'Por definir' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Estado</p>
                            <!-- Badge estado -->
                        </div>
                    </div>
                </div>
                <a href="{{ route('cuentas-por-pagar.show', $cuenta) }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg">Ver Detalles</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-check-circle text-6xl text-green-300 mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">¡Todo al día!</h3>
        <p class="text-gray-600">No tienes cuentas por pagar pendientes</p>
    </div>
    @endif
</div>
@endsection