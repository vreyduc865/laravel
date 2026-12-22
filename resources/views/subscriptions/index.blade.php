<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Suscripciones</title>
</head>
<body>
<main>
    <h1>Listado de suscripciones</h1>
    <a href="{{ route('subscriptions.create') }}">Nueva suscripción</a>

    @if(session('success')) <p>{{ session('success') }}</p> @endif
    @if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    @if($subscriptions->isEmpty())
        <p>No hay suscripciones registradas.</p>
    @else
        <table border="1" cellpadding="6">
            <tr>
                <th>ID</th><th>Usuario</th><th>Plan</th><th>Inicio</th>
                <th>Fin</th><th>Estado</th><th>Precio</th><th>Acciones</th>
            </tr>
            @foreach($subscriptions as $subscription)
                <tr>
                    <td>{{ $subscription->id }}</td>
                    <td>{{ $subscription->user_id }}</td>
                    <td>{{ $subscription->plan_id }}</td>
                    <td>{{ $subscription->start_date }}</td>
                    <td>{{ $subscription->end_date }}</td>
                    <td>{{ $subscription->status }}</td>
                    <td>{{ $subscription->price }}</td>
                    <td>
                        <a href="{{ route('subscriptions.show', $subscription) }}">Ver</a>
                        <a href="{{ route('subscriptions.edit', $subscription) }}">Editar</a>
                        <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar esta suscripción?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</main>
</body>
</html>