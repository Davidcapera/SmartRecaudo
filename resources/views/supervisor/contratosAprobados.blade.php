<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratos Aprobados - Supervisor</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Contratos Aprobados</h1>
                <p class="text-gray-600 mt-1">Gestiona las actividades de cada contrato</p>
            </div>
            <a href="{{ route('index') }}" 
               class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                ← Volver al Panel
            </a>
        </div>

        <!-- Mensajes de alerta -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-semibold">✓ {{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-semibold">✗ {{ session('error') }}</p>
            </div>
        @endif
        

        <!-- Lista de contratos -->
        @if($contratosAprobados->count() === 0)
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">No hay contratos aprobados disponibles</p>
            </div>
        @else
            <div class="grid gap-6">
                @foreach($contratosAprobados as $contrato)
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <div class="p-6">
                            <!-- Encabezado del contrato -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                                        {{ $contrato->objeto_contrato }}
                                    </h3>
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded font-medium">
                                            Aprobado
                                        </span>
                                        <span>•</span>
                                        <span>{{ $contrato->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del contrato -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div class="flex items-center gap-2 text-sm">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-gray-500">Contratista</p>
                                        <p class="font-semibold text-gray-800">{{ $contrato->contratista->name }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-sm">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    <div>
                                        <p class="text-gray-500">Número</p>
                                        <p class="font-semibold text-gray-800">{{ $contrato->numero_contrato }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-sm">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <div>
                                        <p class="text-gray-500">Actividades</p>
                                        <p class="font-semibold text-gray-800">
                                            {{ $contrato->actividades->count() }}
                                            @if($contrato->actividades->count() > 0)
                                                <span class="text-xs text-gray-500">asignadas</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Acciones -->
                            <div class="flex gap-3 pt-4 border-t">
                                <a href="{{ route('supervisor.actividades.contrato', $contrato) }}" 
                                   class="flex-1 px-4 py-2 bg-blue-600 text-white text-center rounded hover:bg-blue-700 transition font-medium">
                                    📋 Ver Actividades
                                </a>
                                <a href="{{ route('supervisor.actividad.crear', $contrato) }}" 
                                   class="flex-1 px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700 transition font-medium">
                                    ➕ Asignar Actividad
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="mt-6">
                {{ $contratosAprobados->links() }}
            </div>
        @endif
    </div>
</body>
</html>