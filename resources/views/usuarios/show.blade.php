<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Detalle de usuario</title></head>
<body>
<main>
    <h1>Usuario: {{ $usuario->name }}</h1>
    <p><strong>ID:</strong> {{ $usuario->id }}</p>
    <p><strong>Email:</strong> {{ $usuario->email }}</p>

    <h2>Suscripción</h2>
    @if($usuario->subscription)
        <p>Suscripción {{ $usuario->subscription->id }}: {{ $usuario->subscription->status }}</p>
    @else
        <p>No tiene suscripción.</p>
    @endif

    <h2>Sesiones del temporizador</h2>
    @forelse($usuario->timerSessions as $session)
        <p>{{ $session->session_type }} - {{ $session->start_time }}</p>
    @empty
        <p>No tiene sesiones registradas.</p>
    @endforelse

    <h2>Entradas del diario</h2>
    @forelse($usuario->diaryEntries as $entry)
        <p><a href="{{ route('diary-entries.show', $entry) }}">{{ $entry->title }}</a></p>
    @empty
        <p>No tiene entradas del diario.</p>
    @endforelse

    <h2>Hábitos</h2>
    @forelse($usuario->habits as $habit)
        <p><a href="{{ route('habits.show', $habit) }}">{{ $habit->title }}</a></p>
    @empty
        <p>No tiene hábitos registrados.</p>
    @endforelse

    <h2>Mascota</h2>
    @if($usuario->pet)
        <p><a href="{{ route('pets.show', $usuario->pet) }}">{{ $usuario->pet->name }}</a></p>
    @else
        <p>No tiene mascota.</p>
    @endif

    <a href="{{ route('usuarios.edit', $usuario) }}">Editar</a>
    <a href="{{ route('usuarios.index') }}">Volver al listado</a>
</main>
</body>
</html>