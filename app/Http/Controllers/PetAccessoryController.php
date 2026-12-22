<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetAccessory;
use Illuminate\Http\Request;

class PetAccessoryController extends Controller
{
    public function index()
    {
        $petAccessories = PetAccessory::orderBy('id', 'desc')->get();

        return view('pet-accessories.index', compact('petAccessories'));
    }

    public function create()
    {
        $pets = Pet::orderBy('name')->get();

        return view('pet-accessories.create', compact('pets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'image_path' => 'nullable|string|max:255',
            'is_premium' => 'required|boolean',
            'is_unlocked' => 'required|boolean',
            'is_equipped' => 'required|boolean',
        ]);

        PetAccessory::create($validated);

        return redirect()->route('pet-accessories.index')
            ->with('success', 'Accesorio creado correctamente.');
    }

    public function show(PetAccessory $petAccessory)
    {
        return view('pet-accessories.show', compact('petAccessory'));
    }

    public function edit(PetAccessory $petAccessory)
    {
        $pets = Pet::orderBy('name')->get();

        return view('pet-accessories.edit', compact('petAccessory', 'pets'));
    }

    public function update(Request $request, PetAccessory $petAccessory)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'image_path' => 'nullable|string|max:255',
            'is_premium' => 'required|boolean',
            'is_unlocked' => 'required|boolean',
            'is_equipped' => 'required|boolean',
        ]);

        $petAccessory->update($validated);

        return redirect()->route('pet-accessories.index')
            ->with('success', 'Accesorio actualizado correctamente.');
    }

    public function destroy(PetAccessory $petAccessory)
    {
        $petAccessory->delete();

        return redirect()->route('pet-accessories.index')
            ->with('success', 'Accesorio eliminado correctamente.');
    }
}
