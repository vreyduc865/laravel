<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Nuevo usuario</title></head>
<body>
<main>
    <h1>Crear usuario</h1>

    @if($errors->any())
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <label>Nombre:</label>
        <input type="text" name="name" value="{{ old('name') }}" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br>

        <button type="submit">Guardar</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
</main>
</body>
</html>