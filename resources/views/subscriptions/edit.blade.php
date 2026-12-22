<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar suscripción</title>
</head>
<body>
<main>
    <h1>Editar suscripción {{ $subscription->id }}</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('subscriptions.update', $subscription) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Usuario:</label>
        <select name="user_id" required>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(old('user_id', $subscription->user_id) == $usuario->id)>
                    {{ $usuario->name }}
                </option>
            @endforeach
        </select><br>

        <label>ID del plan:</label>
        <input type="number" name="plan_id" value="{{ old('plan_id', $subscription->plan_id) }}"><br>

        <label>Fecha de inicio:</label>
        <input type="date" name="start_date" value="{{ old('start_date', $subscription->start_date) }}" required><br>

        <label>Fecha de fin:</label>
        <input type="date" name="end_date" value="{{ old('end_date', $subscription->end_date) }}"><br>

        <label>Estado:</label>
        <input type="text" name="status" value="{{ old('status', $subscription->status) }}" required><br>

        <label>Precio:</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $subscription->price) }}" required><br>

        <button type="submit">Actualizar</button>
        <a href="{{ route('subscriptions.index') }}">Cancelar</a>
    </form>
</main>
</body>
</html>