<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Editar usuario</title></head>
<body>
<main>
    <h1>Editar usuario: {{ $usuario->name }}</h1>

    @if($errors->any())
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required><br>

        <label>Nueva contraseña (opcional):</label>
        <input type="password" name="password"><br>

        <button type="submit">Actualizar</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
</main>
</body>
</html>