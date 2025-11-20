<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro usuarios</title>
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

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 mb-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif   

        {{-- Formulario para crear usuario --}}
        <form action="{{ route('admin.usuarios.store') }}" method="POST" class="mb-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Nombre</label>
                    <input type="text" name="nombre" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block font-semibold">Apellido</label>
                    <input type="text" name="apellido" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block font-semibold">Correo Electrónico</label>
                    <input type="email" name="email" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block font-semibold">Contraseña</label>
                    <input type="password" name="password" class="w-full border rounded p-2" required>
                </div>

                <div class="col-span-2">
                    <label class="block font-semibold">Rol</label>
                    <select name="rol" class="w-full border rounded p-2" required>
                        <option value="">Seleccione un rol</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->name }}">{{ ucfirst($rol->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 text-right">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Crear Usuario
                </button>
            </div>
            <div class="mt-4 text-right">
                <a href="{{ route ('admin.usuarios.index')}}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Cancelar Registro
                </a>
            </div>
        </form>
    </div>
</body>
</html>