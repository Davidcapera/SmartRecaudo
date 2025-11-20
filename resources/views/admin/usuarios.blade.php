<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Gestión de Usuarios</h1>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabla de usuarios --}}
        <h2 class="text-xl font-semibold mb-3">Usuarios Existentes</h2>
        <table class="w-full border border-gray-300 text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2">Nombre</th>
                    <th class="p-2">Correo</th>
                    <th class="p-2">Rol</th>
                    <th class="p-2">Estado</th>
                    <th class="p-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $u)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-2">{{ $u->nombre }} {{ $u->apellido }}</td>
                        <td class="p-2">{{ $u->email }}</td>
                        <td class="p-2">{{ $u->roles->pluck('name')->implode(', ') }}</td>
                        <td class="p-2">
                            @if ($u->activo)
                                <span class="text-green-600 font-semibold">Activo</span>
                            @else
                                <span class="text-red-600 font-semibold">Inactivo</span>
                            @endif
                        </td>
                        <td class="p-2 text-center">
                            <form action="{{ route('admin.usuarios.destroy', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Eliminar
                                </button>
                            </form>
                           <a href="{{ route('admin.usuarios.edit', $u->id) }}" 
                                class="!inline-block !bg-purple-600 !text-white px-3 py-1 rounded hover:!bg-purple-700 !no-underline">
                                Modificar
                            </a>
                           
                            
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 text-right">
                <a href="{{ route ('admin.usuarios.create')}}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Crear Usuario
                </a>
            </div>

        <div class="mt-6 text-right">
            <a href="{{ route('index') }}" class="text-blue-600 hover:underline">Volver al Dashboard</a>
        </div>
    </div>

</body>
</html>
