<!-- Sidebar Overlay (Mobile) -->
<div x-show="sidebarOpen" 
     @click="sidebarOpen = false"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 lg:hidden"></div>

<!-- Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed top-0 left-0 z-40 w-64 h-screen pt-16 bg-white border-r border-gray-200 transition-transform lg:translate-x-0">
    
    <div class="h-full px-3 pb-4 overflow-y-auto">
        
        @if(auth()->user()->hasRole('contratista'))
            @include('layouts.sidebars.contratista')
        @elseif(auth()->user()->hasRole('supervisor'))
            @include('layouts.sidebars.supervisor')
        @elseif(auth()->user()->hasRole('tesoreria'))
            @include('layouts.sidebars.tesoreria')
        @elseif(auth()->user()->hasRole('alcalde'))
            @include('layouts.sidebars.alcalde')
        @elseif(auth()->user()->hasRole('admin'))
            @include('layouts.sidebars.admin')
        @endif
        
    </div>
</aside>