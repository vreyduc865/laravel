<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de suscripción</title>
</head>
<body>
<main>
    <h1>Suscripción {{ $subscription->id }}</h1>
    <p><strong>Usuario:</strong> {{ $subscription->user_id }}</p>
    <p><strong>Plan:</strong> {{ $subscription->plan_id }}</p>
    <p><strong>Fecha de inicio:</strong> {{ $subscription->start_date }}</p>
    <p><strong>Fecha de fin:</strong> {{ $subscription->end_date ?? 'Sin fecha de fin' }}</p>
    <p><strong>Estado:</strong> {{ $subscription->status }}</p>
    <p><strong>Precio:</strong> {{ $subscription->price }} €</p>

    <a href="{{ route('subscriptions.edit', $subscription) }}">Editar</a>
    <a href="{{ route('subscriptions.index') }}">Volver al listado</a>
</main>
</body>
</html>