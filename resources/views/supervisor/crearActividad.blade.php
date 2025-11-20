<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Nueva Actividad</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('supervisor.actividades.contrato', $contrato) }}" 
               class="text-blue-600 hover:text-blue-800 font-medium mb-2 inline-block">
                ← Volver a Actividades
            </a>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Asignar Nueva Actividad</h1>
            <p class="text-gray-600">Al contratista {{ $contrato->contratista->name }}</p>
        </div>

        <!-- Información del contrato -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Información del Contrato
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 mb-1">Objeto del Contrato</p>
                    <p class="font-semibold text-gray-800">{{ $contrato->objeto_contrato }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Número de Contrato</p>
                    <p class="font-semibold text-gray-800">{{ $contrato->numero_contrato }}</p>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('supervisor.actividad.guardar', $contrato) }}" 
                  method="POST"
                  id="formActividad">
                @csrf

                <div class="mb-6">
                    <label for="descripcion" class="block text-gray-700 font-semibold mb-2">
                        Descripción de la Actividad
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea id="descripcion" 
                              name="descripcion" 
                              required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('descripcion') border-red-500 @enderror"
                              rows="8"
                              placeholder="Describe claramente la actividad que debe realizar el contratista...&#10;&#10;Ejemplo:&#10;- Elaborar informe mensual de gestión&#10;- Realizar capacitación al personal&#10;- Implementar mejoras en el sistema">{{ old('descripcion') }}</textarea>
                    
                    @error('descripcion')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-sm text-gray-500">
                            Sea específico sobre lo que se espera del contratista
                        </p>
                        <p id="contadorCaracteres" class="text-sm text-gray-500">
                            0 / 1000 caracteres
                        </p>
                    </div>
                </div>

                <!-- Información importante -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-blue-800 mb-2">
                                Flujo de la Actividad
                            </h3>
                            <ol class="text-sm text-blue-700 space-y-1 list-decimal list-inside">
                                <li>La actividad se asignará al contratista</li>
                                <li>El contratista cargará un informe de gestión</li>
                                <li>Tú revisarás y aprobarás/rechazarás el informe</li>
                                <li>Si es aprobado, el contratista podrá cargar la cuenta de cobro</li>
                                <li>Finalmente aprobarás/rechazarás la cuenta de cobro</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="flex gap-3">
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow-md">
                        ✓ Asignar Actividad al Contratista
                    </button>
                    <a href="{{ route('supervisor.actividades.contrato', $contrato) }}" 
                       class="flex-1 px-6 py-3 bg-gray-300 text-gray-800 text-center rounded-lg hover:bg-gray-400 transition font-semibold">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Contador de caracteres
        const textarea = document.getElementById('descripcion');
        const contador = document.getElementById('contadorCaracteres');

        function actualizarContador() {
            const longitud = textarea.value.length;
            contador.textContent = `${longitud} / 1000 caracteres`;
            
            if (longitud > 1000) {
                contador.classList.add('text-red-500', 'font-semibold');
                contador.classList.remove('text-gray-500');
            } else if (longitud > 900) {
                contador.classList.add('text-yellow-600', 'font-semibold');
                contador.classList.remove('text-gray-500', 'text-red-500');
            } else {
                contador.classList.remove('text-red-500', 'text-yellow-600', 'font-semibold');
                contador.classList.add('text-gray-500');
            }
        }

        textarea.addEventListener('input', actualizarContador);

        // Validación del formulario
        document.getElementById('formActividad').addEventListener('submit', function(e) {
            const descripcion = textarea.value.trim();
            
            if (!descripcion) {
                e.preventDefault();
                alert('Por favor, describe la actividad');
                textarea.focus();
                return false;
            }

            if (descripcion.length > 1000) {
                e.preventDefault();
                alert('La descripción no puede exceder los 1000 caracteres');
                textarea.focus();
                return false;
            }

            if (!confirm('¿Asignar esta actividad al contratista?\n\nEl contratista será notificado y deberá cargar el informe de gestión correspondiente.')) {
                e.preventDefault();
                return false;
            }
        });

        // Auto-resize del textarea
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>
</body>
</html>