<?php

namespace App\Http\Controllers;

use App\Models\DiaryEntry;
use App\Models\DiaryImage;
use Illuminate\Http\Request;

class DiaryImageController extends Controller
{
    public function index()
    {
        $diaryImages = DiaryImage::orderBy('id', 'desc')->get();

        return view('diary-images.index', compact('diaryImages'));
    }

    public function create()
    {
        $diaryEntries = DiaryEntry::orderBy('date', 'desc')->get();

        return view('diary-images.create', compact('diaryEntries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'diary_entry_id' => 'required|exists:diary_entries,id',
            'image_path' => 'required|string|max:255',
        ]);

        DiaryImage::create($validated);

        return redirect()->route('diary-images.index')
            ->with('success', 'Imagen del diario creada correctamente.');
    }

    public function show(DiaryImage $diaryImage)
    {
        return view('diary-images.show', compact('diaryImage'));
    }

    public function edit(DiaryImage $diaryImage)
    {
        $diaryEntries = DiaryEntry::orderBy('date', 'desc')->get();

        return view('diary-images.edit', compact('diaryImage', 'diaryEntries'));
    }

    public function update(Request $request, DiaryImage $diaryImage)
    {
        $validated = $request->validate([
            'diary_entry_id' => 'required|exists:diary_entries,id',
            'image_path' => 'required|string|max:255',
        ]);

        $diaryImage->update($validated);

        return redirect()->route('diary-images.index')
            ->with('success', 'Imagen del diario actualizada correctamente.');
    }

    public function destroy(DiaryImage $diaryImage)
    {
        $diaryImage->delete();

        return redirect()->route('diary-images.index')
            ->with('success', 'Imagen del diario eliminada correctamente.');
    }
}
