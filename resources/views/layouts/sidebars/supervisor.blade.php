<ul class="space-y-2 font-medium">
    
    <!-- Dashboard -->
    <li>
        <a href="{{ route('dashboard') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-chart-line w-5"></i>
            <span class="ml-3">Dashboard</span>
        </a>
    </li>
    
    <!-- Contratos -->
    <li x-data="{ open: {{ request()->routeIs('supervisor.contratos.*') ? 'true' : 'false' }} }">
        <button @click="open = !open" 
                class="flex items-center justify-between w-full p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <div class="flex items-center">
                <i class="fas fa-file-contract w-5"></i>
                <span class="ml-3">Contratos</span>
            </div>
            <i class="fas fa-chevron-down text-xs" :class="{ 'rotate-180': open }"></i>
        </button>
        <ul x-show="open" x-collapse class="pl-8 mt-2 space-y-2">
            <li>
                <a href="{{ route('supervisor.contratos.pendientes') }}" 
                   class="flex items-center p-2 rounded-lg {{ request()->routeIs('supervisor.contratos.pendientes') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-clock text-xs mr-2"></i>
                    Pendientes
                </a>
            </li>
            <li>
                <a href="{{ route('supervisor.contratos.aprobados') }}" 
                   class="flex items-center p-2 rounded-lg {{ request()->routeIs('supervisor.contratos.aprobados') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-check-circle text-xs mr-2"></i>
                    Aprobados
                </a>
            </li>
        </ul>
    </li>
    
    <!-- Actividades -->
    <li>
        <a href="{{ route('supervisor.actividades.pendientes') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('supervisor.actividades.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-tasks w-5"></i>
            <span class="ml-3">Actividades</span>
        </a>
    </li>
    
    <!-- Cuentas de Cobro -->
    <li>
        <a href="{{ route('supervisor.cuentas.pendientes') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('supervisor.cuentas.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-file-invoice-dollar w-5"></i>
            <span class="ml-3">Cuentas de Cobro</span>
        </a>
    </li>
    
    <!-- Divider -->
    <li class="pt-4 mt-4 space-y-2 border-t border-gray-200">
        <span class="text-xs font-semibold text-gray-400 uppercase">Reportes</span>
    </li>
    
    <!-- Reportes -->
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chart-bar w-5"></i>
            <span class="ml-3">Estadísticas</span>
        </a>
    </li>
</ul>