<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades del Contrato</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('supervisor.contratos.aprobados') }}" 
               class="text-blue-600 hover:text-blue-800 font-medium mb-2 inline-block">
                ← Volver a Contratos Aprobados
            </a>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Actividades del Contrato</h1>
            <p class="text-gray-600">{{ $contrato->objeto_contrato }}</p>
        </div>

        <!-- Información del contrato -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Contratista</p>
                    <p class="font-semibold text-gray-800">{{ $contrato->contratista->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Número de Contrato</p>
                    <p class="font-semibold text-gray-800">{{ $contrato->numero_contrato }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Actividades</p>
                    <p class="font-semibold text-gray-800">{{ $actividades->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Mensajes -->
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

        <!-- Botón para crear actividad -->
        <div class="mb-6">
            <a href="{{ route('supervisor.actividad.crear', $contrato) }}" 
               class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Asignar Nueva Actividad
            </a>
        </div>

        <!-- Lista de actividades -->
        @if($actividades->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg mb-4">No hay actividades asignadas a este contrato</p>
                <a href="{{ route('supervisor.actividad.crear', $contrato) }}" 
                   class="inline-block px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                    Asignar Primera Actividad
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($actividades as $actividad)
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <div class="p-6">
                            <!-- Header de la actividad -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-lg font-bold text-gray-800">
                                            Actividad #{{ $actividad->id }}
                                        </h3>
                                        @php
                                            $estadoConfig = [
                                                'pendiente' => ['clase' => 'bg-yellow-100 text-yellow-800', 'icono' => '⏳', 'texto' => 'Pendiente'],
                                                'informe_cargado' => ['clase' => 'bg-blue-100 text-blue-800', 'icono' => '📄', 'texto' => 'Informe Cargado'],
                                                'informe_aprobado' => ['clase' => 'bg-green-100 text-green-800', 'icono' => '✓', 'texto' => 'Informe Aprobado'],
                                                'informe_rechazado' => ['clase' => 'bg-red-100 text-red-800', 'icono' => '✗', 'texto' => 'Informe Rechazado'],
                                                'completada' => ['clase' => 'bg-purple-100 text-purple-800', 'icono' => '✓✓', 'texto' => 'Completada'],
                                            ];
                                            $config = $estadoConfig[$actividad->estado] ?? ['clase' => 'bg-gray-100 text-gray-800', 'icono' => '•', 'texto' => $actividad->estado];
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $config['clase'] }}">
                                            {{ $config['icono'] }} {{ $config['texto'] }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-2">
                                        Creada el {{ $actividad->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <!-- Acciones -->
                                @if($actividad->estado === 'pendiente')
                                    <form action="{{ route('supervisor.actividad.eliminar', $actividad) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta actividad?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Descripción -->
                            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                <p class="text-gray-700 whitespace-pre-line">{{ $actividad->descripcion }}</p>
                            </div>

                            <!-- Información del informe (si existe) -->
                            @if($actividad->informeActual)
                                <div class="border-t pt-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-700 mb-1">
                                                📄 Informe de Gestión
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                Cargado el {{ $actividad->informeActual->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </div>
                                        <span class="px-3 py-1 rounded text-sm font-medium
                                            {{ $actividad->informeActual->estado === 'aprobado' ? 'bg-green-100 text-green-800' : 
                                               ($actividad->informeActual->estado === 'rechazado' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($actividad->informeActual->estado) }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>