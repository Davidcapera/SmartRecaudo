<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Cobro Alcaldía')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col" x-data="{ sidebarOpen: false }">
        
        <!-- Navbar -->
        @include('layouts.navbar')
        
        <div class="flex flex-1">
            <!-- Sidebar -->
            @include('layouts.sidebar')
            
            <!-- Main Content -->
            <main class="flex-1 p-6 lg:ml-64 overflow-y-auto">
                
                <!-- Breadcrumbs -->
                @if(isset($breadcrumbs))
                <nav class="mb-4 text-sm">
                    <ol class="flex items-center space-x-2 text-gray-600">
                        @foreach($breadcrumbs as $breadcrumb)
                            @if(!$loop->last)
                                <li class="flex items-center">
                                    <a href="{{ $breadcrumb['url'] }}" class="hover:text-blue-600">
                                        {{ $breadcrumb['name'] }}
                                    </a>
                                    <i class="fas fa-chevron-right mx-2 text-xs"></i>
                                </li>
                            @else
                                <li class="text-gray-900 font-medium">{{ $breadcrumb['name'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
                @endif
                
                <!-- Alertas -->
                @include('components.alerts')
                
                <!-- Page Header -->
                @if(isset($header))
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $header }}</h1>
                    @if(isset($description))
                        <p class="mt-1 text-gray-600">{{ $description }}</p>
                    @endif
                </div>
                @endif
                
                <!-- Content -->
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>