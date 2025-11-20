@extends('layouts.app')

@section('title', 'Dashboard - Administrador')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-lg shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Panel de Administración</h1>
                <p class="mt-2 text-gray-300">Control total del sistema</p>
            </div>
            <a href="{{ route('admin.usuarios.index') }}" 
               class="bg-white text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-semibold">
                <i class="fas fa-users mr-2"></i>
                Gestionar Usuarios
            </a>
        </div>
    </div>
    
    <!-- Estadísticas de Usuarios -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        
        <!-- Total Usuarios -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Usuarios</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['total_usuarios'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Usuarios Activos -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Activos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['usuarios_activos'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-user-check text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Usuarios Inactivos -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Inactivos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['usuarios_inactivos'] }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-user-times text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Registros Hoy -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Registros Hoy</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['registros_hoy'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-user-plus text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Registros del Mes -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Registros del Mes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $estadisticas['registros_mes'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-calendar-check text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Distribución de Usuarios por Rol -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Usuarios por Rol</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            
            <!-- Contratistas -->
            <div class="text-center p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-2">
                    <i class="fas fa-briefcase text-blue-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-blue-600">{{ $usuariosPorRol['contratistas'] }}</p>
                <p class="text-sm text-gray-600 mt-1">Contratistas</p>
            </div>
            
            <!-- Supervisores -->
            <div class="text-center p-4 bg-green-50 rounded-lg border border-green-200">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mb-2">
                    <i class="fas fa-user-tie text-green-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-green-600">{{ $usuariosPorRol['supervisores'] }}</p>
                <p class="text-sm text-gray-600 mt-1">Supervisores</p>
            </div>
            
            <!-- Tesorería -->
            <div class="text-center p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-100 rounded-full mb-2">
                    <i class="fas fa-coins text-yellow-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-yellow-600">{{ $usuariosPorRol['tesoreria'] }}</p>
                <p class="text-sm text-gray-600 mt-1">Tesorería</p>
            </div>
            
            <!-- Alcaldes -->
            <div class="text-center p-4 bg-purple-50 rounded-lg border border-purple-200">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full mb-2">
                    <i class="fas fa-landmark text-purple-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-purple-600">{{ $usuariosPorRol['alcaldes'] }}</p>
                <p class="text-sm text-gray-600 mt-1">Alcaldes</p>
            </div>
            
            <!-- Admins -->
            <div class="text-center p-4 bg-red-50 rounded-lg border border-red-200">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mb-2">
                    <i class="fas fa-user-shield text-red-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-red-600">{{ $usuariosPorRol['admins'] }}</p>
                <p class="text-sm text-gray-600 mt-1">Administradores</p>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Usuarios Recientes -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Usuarios Recientes</h2>
                <a href="{{ route('admin.usuarios.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Ver todos <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($usuariosRecientes->count() > 0)
                <div class="space-y-3">
                    @foreach($usuariosRecientes as $usuario)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr($usuario->nombre, 0, 1) }}{{ substr($usuario->apellido, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $usuario->nombre_completo }}</p>
                                <p class="text-sm text-gray-600">{{ $usuario->email }}</p>
                                <div class="flex items-center mt-1 space-x-2">
                                    @foreach($usuario->roles as $rol)
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">
                                            {{ ucfirst($rol->name) }}
                                        </span>
                                    @endforeach
                                    @if($usuario->activo)
                                        <span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full">
                                            <i class="fas fa-check-circle mr-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 bg-red-100 text-red-800 text-xs rounded-full">
                                            <i class="fas fa-times-circle mr-1"></i>Inactivo
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.usuarios.show', $usuario) }}" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.usuarios.edit', $usuario) }}" 
                               class="text-green-600 hover:text-green-800">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-users text-4xl mb-3"></i>
                    <p>No hay usuarios registrados</p>
                </div>
            @endif
        </div>
        
        <!-- Actividad Reciente del Sistema -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Actividad Reciente del Sistema</h2>
            
            @if($actividadReciente->count() > 0)
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @foreach($actividadReciente as $actividad)
                    <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            @if(str_contains($actividad->estado_nuevo, 'aprobad'))
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                            @elseif(str_contains($actividad->estado_nuevo, 'rechazad'))
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-times text-red-600 text-sm"></i>
                                </div>
                            @else
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-sync text-blue-600 text-sm"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-900">
                                <span class="font-semibold">{{ $actividad->usuario->nombre_completo }}</span>
                                cambió el estado a
                                <span class="font-semibold text-blue-600">{{ str_replace('_', ' ', $actividad->estado_nuevo) }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $actividad->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-history text-4xl mb-3"></i>
                    <p>No hay actividad reciente</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Acciones Rápidas -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Acciones Rápidas</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            
            <a href="{{ route('admin.usuarios.create') }}" 
               class="flex flex-col items-center justify-center p-6 bg-blue-50 border-2 border-blue-200 rounded-lg hover:bg-blue-100 transition group">
                <i class="fas fa-user-plus text-blue-600 text-3xl mb-2 group-hover:scale-110 transition"></i>
                <span class="text-sm font-semibold text-gray-900">Crear Usuario</span>
            </a>
            
            <a href="{{ route('admin.usuarios.index') }}" 
               class="flex flex-col items-center justify-center p-6 bg-green-50 border-2 border-green-200 rounded-lg hover:bg-green-100 transition group">
                <i class="fas fa-users text-green-600 text-3xl mb-2 group-hover:scale-110 transition"></i>
                <span class="text-sm font-semibold text-gray-900">Ver Usuarios</span>
            </a>
            
            <a href="#" 
               class="flex flex-col items-center justify-center p-6 bg-purple-50 border-2 border-purple-200 rounded-lg hover:bg-purple-100 transition group">
                <i class="fas fa-chart-bar text-purple-600 text-3xl mb-2 group-hover:scale-110 transition"></i>
                <span class="text-sm font-semibold text-gray-900">Reportes</span>
            </a>
            
            <a href="#" 
               class="flex flex-col items-center justify-center p-6 bg-yellow-50 border-2 border-yellow-200 rounded-lg hover:bg-yellow-100 transition group">
                <i class="fas fa-cog text-yellow-600 text-3xl mb-2 group-hover:scale-110 transition"></i>
                <span class="text-sm font-semibold text-gray-900">Configuración</span>
            </a>
        </div>
    </div>
</div>
@endsection