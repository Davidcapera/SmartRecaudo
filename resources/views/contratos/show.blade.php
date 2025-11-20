@extends('layouts.app')

@section('title', 'Detalles del Contrato')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex items-center space-x-4">
        <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-900">{{ $contrato->nombre }}</h1>
            <p class="text-gray-600 mt-1">Detalles completos del contrato</p>
        </div>
        @if($contrato->archivo_contrato)
        <a href="{{ route('contratos.descargar', $contrato) }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            <i class="fas fa-download mr-2"></i>Descargar Contrato
        </a>
        @endif
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Información Principal -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Datos del Contrato -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Información del Contrato</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Estado:</span>
                        @if($contrato->estado === 'aprobado')
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full font-semibold">Aprobado</span>
                        @elseif($contrato->estado === 'pendiente_aprobacion')
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-semibold">Pendiente</span>
                        @elseif($contrato->estado === 'rechazado')
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full font-semibold">Rechazado</span>
                        @elseif($contrato->estado === 'en_ejecucion')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold">En Ejecución</span>
                        @endif
                    </div>
                    
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Valor:</span>
                        <span class="font-bold text-green-600 text-lg">${{ number_format($contrato->valor, 0) }}</span>
                    </div>
                    
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Contratista:</span>
                        <span class="font-semibold">{{ $contrato->contratista->nombre_completo }}</span>
                    </div>
                    
                    @if($contrato->supervisor)
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Supervisor:</span>
                        <span class="font-semibold">{{ $contrato->supervisor->nombre_completo }}</span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Fecha de Carga:</span>
                        <span>{{ $contrato->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    
                    @if($contrato->fecha_aprobacion)
                    <div class="flex justify-between py-3">
                        <span class="text-gray-600">Fecha de Aprobación:</span>
                        <span>{{ $contrato->fecha_aprobacion->format('d/m/Y H:i') }}</span>
                    </div>
                    @endif
                </div>
                
                @if($contrato->descripcion)
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Descripción:</h3>
                    <p class="text-gray-600">{{ $contrato->descripcion }}</p>
                </div>
                @endif
                
                @if($contrato->estado === 'rechazado' && $contrato->motivo_rechazo)
                <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="font-semibold text-red-900 mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Motivo del Rechazo:
                    </h3>
                    <p class="text-red-800">{{ $contrato->motivo_rechazo }}</p>
                </div>
                @endif
            </div>
            
            <!-- Actividades -->
            @if($contrato->actividades->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Actividades ({{ $contrato->actividades->count() }})</h2>
                <div class="space-y-3">
                    @foreach($contrato->actividades as $actividad)
                    <div class="border rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold">{{ $actividad->nombre }}</h4>
                                @if($actividad->descripcion)
                                    <p class="text-sm text-gray-600 mt-1">{{ $actividad->descripcion }}</p>
                                @endif
                                <div class="flex items-center gap-3 mt-2">
                                    @if($actividad->estado === 'aprobada')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Aprobada</span>
                                    @elseif($actividad->estado === 'pendiente')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pendiente</span>
                                    @elseif($actividad->estado === 'completada_pendiente_validacion')
                                        <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">En Validación</span>
                                    @endif
                                    @if($actividad->fecha_limite)
                                        <span class="text-xs text-gray-500">
                                            <i class="fas fa-calendar mr-1"></i>{{ $actividad->fecha_limite->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('actividades.show', $actividad) }}" 
                               class="text-blue-600 hover:text-blue-800 ml-4">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Historial -->
            @if($historial->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="font-bold mb-4">Historial</h3>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @foreach($historial as $item)
                    <div class="text-sm p-3 bg-gray-50 rounded">
                        <p class="font-semibold">{{ $item->descripcion_cambio }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $item->usuario->nombre_completo }} - {{ $item->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection