<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\Usuario;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::orderBy('title')->get();

        return view('habits.index', compact('habits'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('habits.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'title' => 'required|string|max:255',
        ]);

        Habit::create($validated);

        return redirect()->route('habits.index')
            ->with('success', 'Hábito creado correctamente.');
    }

    public function show(Habit $habit)
    {
        $habit->load('habitLog');

        return view('habits.show', compact('habit'));
    }

    public function edit(Habit $habit)
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('habits.edit', compact('habit', 'usuarios'));
    }

    public function update(Request $request, Habit $habit)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'title' => 'required|string|max:255',
        ]);

        $habit->update($validated);

        return redirect()->route('habits.index')
            ->with('success', 'Hábito actualizado correctamente.');
    }

    public function destroy(Habit $habit)
    {
        $habit->delete();

        return redirect()->route('habits.index')
            ->with('success', 'Hábito eliminado correctamente.');
    }
}
