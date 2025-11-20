@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Mi Perfil</h1>
        <p class="text-gray-600 mt-1">Gestiona tu información personal y configuración de cuenta</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Información Principal -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Información Personal -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">
                        <i class="fas fa-user mr-2"></i>
                        Información Personal
                    </h2>
                </div>
                
                <form action="{{ route('perfil.actualizar') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nombre y Apellido -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre', auth()->user()->nombre) }}"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="apellido" class="block text-sm font-medium text-gray-700 mb-2">
                                Apellido <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="apellido" 
                                   name="apellido" 
                                   value="{{ old('apellido', auth()->user()->apellido) }}"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', auth()->user()->email) }}"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Este correo se usa para iniciar sesión</p>
                    </div>
                    
                    <!-- Botón Guardar -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                            <i class="fas fa-save mr-2"></i>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Cambiar Contraseña -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">
                        <i class="fas fa-lock mr-2"></i>
                        Cambiar Contraseña
                    </h2>
                </div>
                
                <form action="{{ route('perfil.cambiar-password') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Contraseña Actual -->
                    <div x-data="{ show: false }">
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña Actual <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" 
                                   id="current_password" 
                                   name="current_password" 
                                   required
                                   class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <button type="button" 
                                    @click="show = !show"
                                    class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Nueva Contraseña -->
                    <div x-data="{ show: false }">
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                            Nueva Contraseña <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" 
                                   id="new_password" 
                                   name="new_password" 
                                   required
                                   minlength="8"
                                   class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <button type="button" 
                                    @click="show = !show"
                                    class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Mínimo 8 caracteres</p>
                    </div>
                    
                    <!-- Confirmar Nueva Contraseña -->
                    <div x-data="{ show: false }">
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmar Nueva Contraseña <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" 
                                   id="new_password_confirmation" 
                                   name="new_password_confirmation" 
                                   required
                                   minlength="8"
                                   class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <button type="button" 
                                    @click="show = !show"
                                    class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Alerta de Seguridad -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-yellow-600 mt-0.5 mr-3"></i>
                            <div class="text-sm text-yellow-800">
                                <p class="font-semibold mb-1">Recomendaciones de seguridad:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Usa al menos 8 caracteres</li>
                                    <li>Combina letras mayúsculas y minúsculas</li>
                                    <li>Incluye números y símbolos</li>
                                    <li>No uses información personal</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botón Cambiar -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
                            <i class="fas fa-key mr-2"></i>
                            Cambiar Contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Foto de Perfil -->
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full mx-auto flex items-center justify-center text-white text-4xl font-bold mb-4">
                    {{ substr(auth()->user()->nombre, 0, 1) }}{{ substr(auth()->user()->apellido, 0, 1) }}
                </div>
                <h3 class="text-xl font-bold text-gray-900">{{ auth()->user()->nombre_completo }}</h3>
                <p class="text-gray-600 mt-1">{{ auth()->user()->email }}</p>
                
                <div class="mt-4 flex justify-center space-x-2">
                    @foreach(auth()->user()->roles as $rol)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                            {{ ucfirst($rol->name) }}
                        </span>
                    @endforeach
                </div>
                
                <div class="mt-4">
                    @if(auth()->user()->activo)
                        <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Cuenta Activa
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                            <i class="fas fa-times-circle mr-1"></i>Cuenta Inactiva
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Información de la Cuenta -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Información de la Cuenta</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Miembro desde</p>
                        <p class="font-semibold text-gray-900">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->created_at->diffForHumans() }}</p>
                    </div>
                    
                    @if(auth()->user()->last_login)
                    <div>
                        <p class="text-sm text-gray-600">Último acceso</p>
                        <p class="font-semibold text-gray-900">{{ auth()->user()->last_login->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->last_login->diffForHumans() }}</p>
                    </div>
                    @endif
                    
                    @if(auth()->user()->esContratista())
                    <div>
                        <p class="text-sm text-gray-600">Contratos registrados</p>
                        <p class="font-semibold text-gray-900">{{ auth()->user()->contratos()->count() }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Acciones Rápidas</h3>
                
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}" 
                       class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                        <i class="fas fa-home mr-2"></i>Ir al Dashboard
                    </a>
                    
                    <a href="{{ route('configuracion') }}" 
                       class="block w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-center font-semibold">
                        <i class="fas fa-cog mr-2"></i>Configuración
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold">
                            <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Soporte -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-blue-900 mb-3">
                    <i class="fas fa-question-circle mr-2"></i>
                    ¿Necesitas Ayuda?
                </h3>
                <p class="text-sm text-blue-800 mb-4">
                    Si tienes problemas con tu cuenta o necesitas asistencia, contáctanos.
                </p>
                <a href="#" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold text-sm">
                    <i class="fas fa-envelope mr-2"></i>Contactar Soporte
                </a>
            </div>
        </div>
    </div>
</div>
@endsection