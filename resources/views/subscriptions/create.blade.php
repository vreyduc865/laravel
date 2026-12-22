<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva suscripción</title>
</head>
<body>
<main>
    <h1>Crear suscripción</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('subscriptions.store') }}" method="POST">
        @csrf

        <label>Usuario:</label>
        <select name="user_id" required>
            <option value="">Selecciona un usuario</option>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(old('user_id') == $usuario->id)>
                    {{ $usuario->name }}
                </option>
            @endforeach
        </select><br>

        <label>ID del plan:</label>
        <input type="number" name="plan_id" value="{{ old('plan_id') }}"><br>

        <label>Fecha de inicio:</label>
        <input type="date" name="start_date" value="{{ old('start_date') }}" required><br>

        <label>Fecha de fin:</label>
        <input type="date" name="end_date" value="{{ old('end_date') }}"><br>

        <label>Estado:</label>
        <input type="text" name="status" value="{{ old('status') }}" required><br>

        <label>Precio:</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required><br>

        <button type="submit">Guardar</button>
        <a href="{{ route('subscriptions.index') }}">Cancelar</a>
    </form>
</main>
</body>
</html>