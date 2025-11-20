@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-900">¡Bienvenido al Sistema!</h1>
        <p class="text-gray-600 mt-2">Sistema de Cobro - Alcaldía Municipal</p>
    </div>
    
    <!-- Mensaje de Información -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 text-2xl mr-4 mt-1"></i>
            <div>
                <h3 class="text-lg font-semibold text-blue-900 mb-2">No tienes un rol asignado</h3>
                <p class="text-blue-800 mb-4">
                    Parece que tu cuenta no tiene un rol asignado o no tienes permisos para acceder a ningún módulo del sistema.
                </p>
                <p class="text-blue-800">
                    Por favor, contacta al administrador del sistema para que te asigne los permisos necesarios.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Información de Contacto -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Información del Usuario -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-user-circle mr-2 text-blue-600"></i>
                Tu Información
            </h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Nombre:</span>
                    <span class="font-semibold text-gray-900">{{ auth()->user()->nombre_completo }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Email:</span>
                    <span class="font-semibold text-gray-900">{{ auth()->user()->email }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                    <span class="text-gray-600">Estado:</span>
                    @if(auth()->user()->activo)
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Activo
                        </span>
                    @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-times-circle mr-1"></i>Inactivo
                        </span>
                    @endif
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-gray-600">Roles:</span>
                    <div class="flex flex-wrap gap-2">
                        @if(auth()->user()->roles->count() > 0)
                            @foreach(auth()->user()->roles as $rol)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                    {{ ucfirst($rol->name) }}
                                </span>
                            @endforeach
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">
                                Sin rol asignado
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Soporte y Ayuda -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-question-circle mr-2 text-green-600"></i>
                ¿Necesitas Ayuda?
            </h2>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-semibold text-gray-900">Contacto por Email</h3>
                        <p class="text-sm text-gray-600 mt-1">soporte@alcaldia.gov.co</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-phone text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-semibold text-gray-900">Teléfono de Soporte</h3>
                        <p class="text-sm text-gray-600 mt-1">(601) 123-4567</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-semibold text-gray-900">Horario de Atención</h3>
                        <p class="text-sm text-gray-600 mt-1">Lunes a Viernes: 8:00 AM - 5:00 PM</p>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="#" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-book mr-2"></i>
                        Ver Documentación
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Acciones Disponibles -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Acciones Disponibles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <a href="#" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-user text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Mi Perfil</h3>
                    <p class="text-sm text-gray-600">Ver y editar información</p>
                </div>
            </a>
            
            <a href="#" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-cog text-green-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Configuración</h3>
                    <p class="text-sm text-gray-600">Ajustes de cuenta</p>
                </div>
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-sign-out-alt text-red-600 text-xl"></i>
                    </div>
                    <div class="text-left">
                        <h3 class="font-semibold text-gray-900">Cerrar Sesión</h3>
                        <p class="text-sm text-gray-600">Salir del sistema</p>
                    </div>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection