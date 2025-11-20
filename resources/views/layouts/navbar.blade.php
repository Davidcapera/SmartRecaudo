<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="px-4 py-3">
        <div class="flex items-center justify-between">
            
            <!-- Logo y Toggle Sidebar -->
            <div class="flex items-center space-x-4">
                <!-- Toggle Sidebar (Mobile) -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 hover:text-gray-900">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <i class="fas fa-landmark text-blue-600 text-2xl"></i>
                    <span class="text-xl font-bold text-gray-900 hidden sm:block">SmartRecaudo</span>
                </a>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                
                <!-- Notificaciones -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="relative text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            3
                        </span>
                    </button>
                    
                    <!-- Dropdown Notificaciones -->
                    <div x-show="open" @click.away="open = false" 
                         x-transition
                         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-900">Notificaciones</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <!-- Ejemplo de notificación -->
                            <a href="#" class="block p-4 hover:bg-gray-50 border-b border-gray-100">
                                <div class="flex items-start space-x-3">
                                    <div class="bg-blue-100 rounded-full p-2">
                                        <i class="fas fa-file-alt text-blue-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">Nuevo contrato pendiente</p>
                                        <p class="text-xs text-gray-600 mt-1">Hace 5 minutos</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="p-3 text-center border-t border-gray-200">
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Ver todas las notificaciones
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- User Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ substr(auth()->user()->nombre, 0, 1) }}{{ substr(auth()->user()->apellido, 0, 1) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-semibold">{{ auth()->user()->nombre_completo }}</p>
                            <p class="text-xs text-gray-600">
                                @if(auth()->user()->hasRole('contratista'))
                                    Contratista
                                @elseif(auth()->user()->hasRole('supervisor'))
                                    Supervisor
                                @elseif(auth()->user()->hasRole('tesoreria'))
                                    Tesorería
                                @elseif(auth()->user()->hasRole('alcalde'))
                                    Alcalde
                                @elseif(auth()->user()->hasRole('admin'))
                                    Administrador
                                @endif
                            </p>
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" 
                         x-transition
                         class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200">
                        <div class="p-3 border-b border-gray-200">
                            <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->nombre_completo }}</p>
                            <p class="text-xs text-gray-600">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="py-2">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user-circle mr-2"></i> Mi Perfil
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i> Configuración
                            </a>
                        </div>
                        <div class="border-t border-gray-200">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>