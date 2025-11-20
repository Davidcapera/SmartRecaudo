@extends('layouts.app')

@section('title', 'Detalles del Usuario')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.usuarios.index') }}" class="text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $usuario->nombre_completo }}</h1>
                <p class="text-gray-600 mt-1">{{ $usuario->email }}</p>
            </div>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.usuarios.edit', $usuario) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-edit mr-2"></i>Editar
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Información del Usuario -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Datos Personales -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información Personal</h2>
                <div class="space-y-4">
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Nombre Completo:</span>
                        <span class="font-semibold">{{ $usuario->nombre_completo }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-semibold">{{ $usuario->email }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Rol:</span>
                        <div>
                            @foreach($usuario->roles as $rol)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                    {{ ucfirst($rol->name) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-between py-3 border-b">
                        <span class="text-gray-600">Estado:</span>
                        @if($usuario->activo)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                Activo
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                                Inactivo
                            </span>
                        @endif
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-gray-600">Fecha de Registro:</span>
                        <span class="font-semibold">{{ $usuario->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Estadísticas -->
            @if(!empty($estadisticas))
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Estadísticas</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($estadisticas as $key => $value)
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ $value }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar con Acciones -->
        <div class="space-y-6">
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="font-bold text-gray-900 mb-4">Acciones</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" 
                       class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Editar Usuario
                    </a>
                    <form method="POST" action="{{ route('admin.usuarios.toggle-activo', $usuario) }}">
                        @csrf
                        <button type="submit" class="block w-full text-center bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                            <i class="fas fa-power-off mr-2"></i>
                            {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Actividad Reciente -->
            @if($actividadReciente->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="font-bold text-gray-900 mb-4">Actividad Reciente</h3>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @foreach($actividadReciente->take(10) as $actividad)
                    <div class="text-sm p-3 bg-gray-50 rounded">
                        <p class="font-semibold text-gray-900">{{ $actividad->descripcion_cambio }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $actividad->created_at->diffForHumans() }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection