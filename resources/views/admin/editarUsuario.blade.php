<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-lg mx-auto bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Editar Usuario</h1>

        <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold">Nombre</label>
                <input type="text" name="nombre" value="{{ $usuario->nombre }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Apellido</label>
                <input type="text" name="apellido" value="{{ $usuario->apellido }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Correo Electrónico</label>
                <input type="email" name="email" value="{{ $usuario->email }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Nueva Contraseña (opcional)</label>
                <input type="password" name="password" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Rol</label>
                <select name="rol" class="w-full border rounded p-2" required>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->name }}" {{ $usuario->roles->first()?->name === $rol->name ? 'selected' : '' }}>
                            {{ ucfirst($rol->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Guardar Cambios
                </button>
                <a href="{{ route('admin.usuarios.index') }}" class="ml-2 text-gray-700 hover:underline">Cancelar</a>
            </div>
        </form>
    </div>

</body>
</html>
