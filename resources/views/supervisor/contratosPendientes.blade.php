<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de Contratos</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    <div class="bg-white shadow-lg rounded-lg p-6 w-11/12 md:w-5/6 lg:w-4/5">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-700">
            <i class="bi bi-file-earmark-check me-2"></i>
            Validación de Contratos
        </h1>
        <p class="text-center text-gray-500 mb-4">Contratos pendientes de aprobación</p>

        {{-- Mensajes Flash --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded mb-4">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabla de Contratos --}}
        @if($contratos->isEmpty())
            <div class="text-center py-10">
                <i class="bi bi-inbox text-6xl text-gray-400"></i>
                <p class="text-gray-500 mt-3">No hay contratos pendientes de validación</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-blue-100 text-blue-800">
                        <tr>
                            <th class="p-3 text-left">N° Contrato</th>
                            <th class="p-3 text-left">Contratista</th>
                            <th class="p-3 text-left">Objeto</th>
                            <th class="p-3 text-left">Fecha Carga</th>
                            <th class="p-3 text-left">Archivo</th>
                            <th class="p-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contratos as $contrato)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $contrato->numero_contrato }}</td>
                                <td class="p-3">
                                    <div>
                                        <span class="font-medium">{{ $contrato->contratista->name }}</span><br>
                                        <small class="text-gray-500">{{ $contrato->contratista->email }}</small>
                                    </div>
                                </td>
                                <td class="p-3">{{ Str::limit($contrato->objeto, 80) }}</td>
                                <td class="p-3 text-sm">{{ $contrato->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-3">
                                    <a href="{{ route('descargar.contrato', $contrato) }}" 
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                       Ver PDF
                                    </a>
                                </td>
                                <td class="p-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        {{-- Botón Aprobar --}}
                                        <form action="{{ route('supervisor.contratos.aprobar', $contrato->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de aprobar este contrato?')">
                                            @csrf
                                            <button type="submit" 
                                                    class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 flex items-center gap-1">
                                                <i class="bi bi-check-lg"></i> Aprobar
                                            </button>
                                        </form>

                                        {{-- Botón Rechazar --}}
                                        <button onclick="openModal({{ $contrato->id }})"
                                                class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 flex items-center gap-1">
                                            <i class="bi bi-x-lg"></i> Rechazar
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Rechazo --}}
                            <div id="modalRechazo{{ $contrato->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-1/2 lg:w-1/3 p-6">
                                    <h2 class="text-xl font-semibold text-red-600 mb-3 flex items-center gap-2">
                                        <i class="bi bi-exclamation-triangle"></i> Rechazar Contrato
                                    </h2>

                                    <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 px-3 py-2 rounded mb-4 text-sm">
                                        <p><strong>Contrato:</strong> {{ $contrato->numero_contrato }}</p>
                                        <p><strong>Contratista:</strong> {{ $contrato->contratista->name }}</p>
                                    </div>

                                    <form action="{{ route('supervisor.contratos.rechazar', $contrato->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="block text-gray-700 text-sm font-medium mb-1">
                                                Motivo del rechazo <span class="text-red-600">*</span>
                                            </label>
                                            <textarea name="motivo_rechazo" rows="4" required
                                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                                                placeholder="Describa detalladamente el motivo del rechazo"></textarea>
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                    onclick="closeModal({{ $contrato->id }})"
                                                    class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                                                Cancelar
                                            </button>
                                            <button type="submit"
                                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                                Confirmar Rechazo
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Botón cerrar sesión --}}
        <div class="mt-8 text-center">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Cerrar Sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>

    {{-- JS para modales --}}
    <script>
        function openModal(id) {
            document.getElementById('modalRechazo' + id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById('modalRechazo' + id).classList.add('hidden');
        }

        // Auto cerrar alertas después de 5 segundos
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelectorAll('.alert, .bg-green-100, .bg-red-100')
                    .forEach(alert => alert.classList.add('hidden'));
            }, 5000);
        });
    </script>
</body>
</html>
