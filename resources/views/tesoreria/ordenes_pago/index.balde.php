@extends('layouts.app')

@section('title', 'Órdenes de Pago - Tesorería')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Órdenes de Pago</h1>
            <p class="text-gray-600 mt-1">Gestiona órdenes de pago, valida fondos y realiza pagos</p>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Por Crear Orden</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $cuentasPendientes->count() }}</p>
                </div>
                <i class="fas fa-plus-circle text-blue-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pendientes Alcalde</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $ordenes->where('estado', 'pendiente_alcalde')->count() }}
                    </p>
                </div>
                <i class="fas fa-clock text-yellow-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Fondos Disponibles</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $ordenes->where('estado', 'fondos_disponibles')->count() }}
                    </p>
                </div>
                <i class="fas fa-money-bill-wave text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pagadas</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        {{ $ordenes->where('estado', 'pagada')->count() }}
                    </p>
                </div>
                <i class="fas fa-check-circle text-purple-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-md" x-data="{ tab: 'cuentas' }">
        <!-- Tab Headers -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button @click="tab = 'cuentas'" 
                        :class="tab === 'cuentas' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-list mr-2"></i>
                    Cuentas para Crear Orden ({{ $cuentasPendientes->count() }})
                </button>
                <button @click="tab = 'ordenes'" 
                        :class="tab === 'ordenes' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    <i class="fas fa-file-invoice mr-2"></i>
                    Órdenes de Pago ({{ $ordenes->count() }})
                </button>
            </nav>
        </div>
        
        <!-- Tab Content -->
        <div class="p-6">
            
            <!-- Tab: Cuentas para Crear Orden -->
            <div x-show="tab === 'cuentas'" x-cloak>
                @if($cuentasPendientes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cuenta</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contratista</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Aprobación</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($cuentasPendientes as $cuenta)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $cuenta->numero_cuenta }}</div>
                                    <div class="text-sm text-gray-500">{{ $cuenta->nombre }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $cuenta->contratista->nombre_completo }}</div>
                                    <div class="text-sm text-gray-500">{{ $cuenta->contrato->nombre }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">${{ number_format($cuenta->valor, 0) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $cuenta->fecha_aprobacion_supervisor->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $cuenta->fecha_aprobacion_supervisor->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('cuentas.show', $cuenta) }}" 
                                       class="text-blue-600 hover:text-blue-900" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button @click="$dispatch('open-modal', 'crear-orden-{{ $cuenta->id }}')" 
                                            class="text-green-600 hover:text-green-900" title="Crear orden">
                                        <i class="fas fa-file-invoice"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-12">
                    <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">¡Todo al día!</h3>
                    <p class="text-gray-600">No hay cuentas de cobro pendientes para crear orden</p>
                </div>
                @endif
            </div>
            
            <!-- Tab: Órdenes de Pago -->
            <div x-show="tab === 'ordenes'" x-cloak>
                @if($ordenes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Orden</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contratista</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($ordenes as $orden)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $orden->numero_orden }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($orden->concepto, 50) }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $orden->cuentaCobro->contratista->nombre_completo }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">${{ number_format($orden->valor, 0) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($orden->estado === 'pendiente_alcalde')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>Pendiente Alcalde
                                        </span>
                                    @elseif($orden->estado === 'aprobada_alcalde')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            <i class="fas fa-check mr-1"></i>Aprobada Alcalde
                                        </span>
                                    @elseif($orden->estado === 'validando_fondos')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">
                                            <i class="fas fa-spinner mr-1"></i>Validando Fondos
                                        </span>
                                    @elseif($orden->estado === 'fondos_disponibles')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-money-bill-wave mr-1"></i>Fondos Disponibles
                                        </span>
                                    @elseif($orden->estado === 'sin_fondos')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times mr-1"></i>Sin Fondos
                                        </span>
                                    @elseif($orden->estado === 'pagada')
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                            <i class="fas fa-check-circle mr-1"></i>Pagada
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('ordenes.show', $orden) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($orden->estado === 'aprobada_alcalde')
                                            <button @click="$dispatch('open-modal', 'validar-fondos-{{ $orden->id }}')" 
                                                    class="text-orange-600 hover:text-orange-900" title="Validar fondos">
                                                <i class="fas fa-search-dollar"></i>
                                            </button>
                                        @endif
                                        
                                        @if($orden->estado === 'fondos_disponibles')
                                            <a href="{{ route('tesoreria.ordenes.form-pago', $orden) }}" 
                                               class="text-green-600 hover:text-green-900" title="Realizar pago">
                                                <i class="fas fa-dollar-sign"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $ordenes->links() }}
                </div>
                @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No hay órdenes de pago</h3>
                    <p class="text-gray-600">Las órdenes aparecerán aquí cuando sean creadas</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modales Crear Orden -->
@foreach($cuentasPendientes as $cuenta)
    @include('tesoreria.ordenes_pago.modals.crear-orden', ['cuenta' => $cuenta])
@endforeach

<!-- Modales Validar Fondos -->
@foreach($ordenes->where('estado', 'aprobada_alcalde') as $orden)
    @include('tesoreria.ordenes_pago.modals.validar-fondos', ['orden' => $orden])
@endforeach

@endsection