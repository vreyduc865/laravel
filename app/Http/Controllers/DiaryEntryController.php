<?php

namespace App\Http\Controllers;

use App\Models\DiaryEntry;
use App\Models\Usuario;
use Illuminate\Http\Request;

class DiaryEntryController extends Controller
{
    public function index()
    {
        $diaryEntries = DiaryEntry::orderBy('date', 'desc')->get();

        return view('diary-entries.index', compact('diaryEntries'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('diary-entries.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'color' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        DiaryEntry::create($validated);

        return redirect()->route('diary-entries.index')
            ->with('success', 'Entrada del diario creada correctamente.');
    }

    public function show(DiaryEntry $diaryEntry)
    {
        $diaryEntry->load('images');

        return view('diary-entries.show', compact('diaryEntry'));
    }

    public function edit(DiaryEntry $diaryEntry)
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('diary-entries.edit', compact('diaryEntry', 'usuarios'));
    }

    public function update(Request $request, DiaryEntry $diaryEntry)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'color' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        $diaryEntry->update($validated);

        return redirect()->route('diary-entries.index')
            ->with('success', 'Entrada del diario actualizada correctamente.');
    }

    public function destroy(DiaryEntry $diaryEntry)
    {
        $diaryEntry->delete();

        return redirect()->route('diary-entries.index')
            ->with('success', 'Entrada del diario eliminada correctamente.');
    }
}
