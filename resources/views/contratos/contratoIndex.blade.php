<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Contratos</title>
    @vite('resources/css/app.css')
    <script>
        // Función para abrir/cerrar el modal
        function toggleModal() {
            const modal = document.getElementById('modalAgregarContrato');
            modal.classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    <div class="bg-white shadow-lg rounded-lg p-6 w-11/12 md:w-3/4 lg:w-1/2">
        <h1 class="text-2xl font-bold mb-6 text-center">Mis Contratos</h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Si no hay contratos, mostrar botón --}}
        @if ($contratos->isEmpty())
            <div class="text-center">
                <p class="text-gray-500 mb-4">No tienes contratos registrados.</p>
                <button onclick="toggleModal()"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Agregar Contrato
                </button>
            </div>
        @else
            {{-- Tabla con contratos existentes --}}
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="p-2">Contrato</th>
                        <th class="p-2">Objeto</th>
                        <th class="p-2">Estado</th>
                        <th class="p-2">Motivo Rechazo</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contratos as $contrato)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2">{{ $contrato->numero_contrato }}</td>
                            <td class="p-2">{{ $contrato->objeto }}</td>
                            <td class="p-2 capitalize">{{ $contrato->estado ?? 'pendiente' }}</td>
                            <td class="p-2 text-red-600">{{ $contrato->motivo_rechazo ?? '-' }}</td>
                            <td class="p-2">
                                {{-- Aquí van acciones futuras, por ahora solo texto --}}
                                @if (!$contrato->ruta_archivo)
                                    <span class="text-gray-500 text-sm">Pendiente subir</span>
                                @else
                                    <span class="text-gray-500 text-sm">Archivo cargado</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- Modal para agregar contrato --}}
        <div id="modalAgregarContrato" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg p-6 w-11/12 md:w-1/2 lg:w-1/3">
                <h2 class="text-xl font-bold mb-4 text-center">Agregar Nuevo Contrato</h2>

                <form action="{{ route('contratos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-gray-700 text-sm mb-1">Número de contrato</label>
                        <input type="text" name="numero_contrato" required
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                     <div>
                        <label class="block text-gray-700 text-sm mb-1">Objeto del contrato</label>
                        <input type="text" name="objeto" required
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm mb-1">Archivo del contrato</label>
                        <input type="file" name="archivo" accept=".pdf,.doc,.docx" required
                            class="w-full text-sm">
                    </div>

                    <div class="flex justify-between items-center mt-4">
                        <button type="button" onclick="toggleModal()"
                                class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Guardar Contrato
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cerrar sesión --}}
        <div class="mt-6 text-center">
            <a href="{{ route('logout') }}"
               class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Cerrar Sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>

</body>
</html>
