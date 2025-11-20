<!-- resources/views/layouts/sidebars/tesoreria.blade.php -->
<ul class="space-y-2 font-medium">
    <li>
        <a href="{{ route('dashboard') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-chart-line w-5"></i>
            <span class="ml-3">Dashboard</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('tesoreria.ordenes.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('tesoreria.ordenes.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-file-invoice w-5"></i>
            <span class="ml-3">Órdenes de Pago</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('tesoreria.cuentas-por-pagar.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('tesoreria.cuentas-por-pagar.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-money-check-alt w-5"></i>
            <span class="ml-3">Cuentas por Pagar</span>
        </a>
    </li>
    
    <li class="pt-4 mt-4 border-t border-gray-200">
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chart-pie w-5"></i>
            <span class="ml-3">Reportes Financieros</span>
        </a>
    </li>
</ul>

<!-- resources/views/layouts/sidebars/alcalde.blade.php -->
<ul class="space-y-2 font-medium">
    <li>
        <a href="{{ route('dashboard') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-chart-line w-5"></i>
            <span class="ml-3">Dashboard</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('alcalde.ordenes.pendientes') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('alcalde.ordenes.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-file-signature w-5"></i>
            <span class="ml-3">Órdenes Pendientes</span>
        </a>
    </li>
    
    <li class="pt-4 mt-4 border-t border-gray-200">
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chart-area w-5"></i>
            <span class="ml-3">Reportes Ejecutivos</span>
        </a>
    </li>
</ul>

<!-- resources/views/layouts/sidebars/admin.blade.php -->
<ul class="space-y-2 font-medium">
    <li>
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span class="ml-3">Dashboard Admin</span>
        </a>
    </li>
    
    <li>
        <a href="{{ route('admin.usuarios.index') }}" 
           class="flex items-center p-2 rounded-lg {{ request()->routeIs('admin.usuarios.*') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="fas fa-users w-5"></i>
            <span class="ml-3">Gestión de Usuarios</span>
        </a>
    </li>
    
    <li class="pt-4 mt-4 space-y-2 border-t border-gray-200">
        <span class="text-xs font-semibold text-gray-400 uppercase">Sistema</span>
    </li>
    
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-cog w-5"></i>
            <span class="ml-3">Configuración</span>
        </a>
    </li>
    
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-database w-5"></i>
            <span class="ml-3">Base de Datos</span>
        </a>
    </li>
    
    <li>
        <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100">
            <i class="fas fa-history w-5"></i>
            <span class="ml-3">Logs del Sistema</span>
        </a>
    </li>
</ul>