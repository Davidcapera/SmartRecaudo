<ul class="space-y-2 font-medium">
    
    <!-- Dashboard -->
    <li>
        <a href="{{ route('dashboard') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-chart-line w-5"></i>
            <span class="ml-3">Dashboard</span>
        </a>
    </li>
    
    <!-- Mis Contratos -->
    <li>
        <a href="{{ route('contratista.contratos.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('contratista.contratos.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-file-contract w-5"></i>
            <span class="ml-3">Mis Contratos</span>
        </a>
    </li>
    
    <!-- Mis Actividades -->
    <li>
        <a href="{{ route('contratista.actividades.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('contratista.actividades.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-tasks w-5"></i>
            <span class="ml-3">Mis Actividades</span>
        </a>
    </li>
    
    <!-- Cuentas de Cobro -->
    <li>
        <a href="{{ route('contratista.cuentas.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('contratista.cuentas.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-file-invoice-dollar w-5"></i>
            <span class="ml-3">Cuentas de Cobro</span>
        </a>
    </li>
    
    <!-- Cuentas por Pagar -->
    <li>
        <a href="{{ route('contratista.cuentas-por-pagar.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('contratista.cuentas-por-pagar.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-clock w-5"></i>
            <span class="ml-3">Cuentas por Pagar</span>
        </a>
    </li>
    
    <!-- Divider -->
    <li class="pt-4 mt-4 space-y-2 border-t border-gray-200">
        <span class="text-xs font-semibold text-gray-400 uppercase">Ayuda</span>
    </li>
    
    <!-- Documentación -->
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-book w-5"></i>
            <span class="ml-3">Documentación</span>
        </a>
    </li>
    
    <!-- Soporte -->
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-question-circle w-5"></i>
            <span class="ml-3">Soporte</span>
        </a>
    </li>
</ul>