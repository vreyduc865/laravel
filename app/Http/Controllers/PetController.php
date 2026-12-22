<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::orderBy('name')->get();

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('pets.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id|unique:pets,user_id',
            'name' => 'required|string|max:255',
            'mood' => 'required|string|max:255',
            'image_path' => 'nullable|string|max:255',
        ]);

        Pet::create($validated);

        return redirect()->route('pets.index')
            ->with('success', 'Mascota creada correctamente.');
    }

    public function show(Pet $pet)
    {
        $pet->load('accessories');

        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $usuarios = Usuario::orderBy('name')->get();

        return view('pets.edit', compact('pet', 'usuarios'));
    }

    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:usuarios,id',
                Rule::unique('pets', 'user_id')->ignore($pet->id),
            ],
            'name' => 'required|string|max:255',
            'mood' => 'required|string|max:255',
            'image_path' => 'nullable|string|max:255',
        ]);

        $pet->update($validated);

        return redirect()->route('pets.index')
            ->with('success', 'Mascota actualizada correctamente.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success', 'Mascota eliminada correctamente.');
    }
}
