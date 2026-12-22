<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Usuarios</title></head>
<body>
<main>
    <h1>Listado de usuarios</h1>
    <a href="{{ route('usuarios.create') }}">Nuevo usuario</a>

    @if(session('success')) <p>{{ session('success') }}</p> @endif
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    @if($usuarios->isEmpty())
        <p>No hay usuarios registrados.</p>
    @else
        <table border="1" cellpadding="6">
            <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td><a href="{{ route('usuarios.show', $usuario) }}">{{ $usuario->name }}</a></td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario) }}">Editar</a>
                        <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</main>
</body>
</html>