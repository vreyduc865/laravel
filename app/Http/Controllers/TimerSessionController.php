<?php

namespace App\Http\Controllers;

use App\Models\TimerSession;
use App\Models\Usuario;
use Illuminate\Http\Request;

class TimerSessionController extends Controller
{
    public function index()
    {
        $timerSessions = TimerSession::orderBy('start_time', 'desc')->get();

        return view('timer-sessions.index', compact('timerSessions'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('timer-sessions.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'session_type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
        ]);

        TimerSession::create($validated);

        return redirect()->route('timer-sessions.index')
            ->with('success', 'Sesión del temporizador creada correctamente.');
    }

    public function show(TimerSession $timerSession)
    {
        return view('timer-sessions.show', compact('timerSession'));
    }

    public function edit(TimerSession $timerSession)
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('timer-sessions.edit', compact('timerSession', 'usuarios'));
    }

    public function update(Request $request, TimerSession $timerSession)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'session_type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
        ]);

        $timerSession->update($validated);

        return redirect()->route('timer-sessions.index')
            ->with('success', 'Sesión del temporizador actualizada correctamente.');
    }

    public function destroy(TimerSession $timerSession)
    {
        $timerSession->delete();

        return redirect()->route('timer-sessions.index')
            ->with('success', 'Sesión del temporizador eliminada correctamente.');
    }
}
