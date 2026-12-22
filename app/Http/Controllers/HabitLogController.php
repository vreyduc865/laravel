<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabitLogController extends Controller
{
    public function index()
    {
        $habitLogs = HabitLog::orderBy('dates', 'desc')->get();

        return view('habit-logs.index', compact('habitLogs'));
    }

    public function create()
    {
        $habits = Habit::orderBy('title')->get();

        return view('habit-logs.create', compact('habits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'habit_id' => 'required|exists:habits,id|unique:habit_logs,habit_id',
            'notes' => 'nullable|string',
            'dates' => 'required|date',
        ]);

        HabitLog::create($validated);

        return redirect()->route('habit-logs.index')
            ->with('success', 'Registro del hábito creado correctamente.');
    }

    public function show(HabitLog $habitLog)
    {
        return view('habit-logs.show', compact('habitLog'));
    }

    public function edit(HabitLog $habitLog)
    {
        $habits = Habit::orderBy('title')->get();

        return view('habit-logs.edit', compact('habitLog', 'habits'));
    }

    public function update(Request $request, HabitLog $habitLog)
    {
        $validated = $request->validate([
            'habit_id' => [
                'required',
                'exists:habits,id',
                Rule::unique('habit_logs', 'habit_id')->ignore($habitLog->id),
            ],
            'notes' => 'nullable|string',
            'dates' => 'required|date',
        ]);

        $habitLog->update($validated);

        return redirect()->route('habit-logs.index')
            ->with('success', 'Registro del hábito actualizado correctamente.');
    }

    public function destroy(HabitLog $habitLog)
    {
        $habitLog->delete();

        return redirect()->route('habit-logs.index')
            ->with('success', 'Registro del hábito eliminado correctamente.');
    }
}
