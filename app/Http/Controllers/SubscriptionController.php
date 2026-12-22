<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::orderBy('start_date', 'desc')->get();

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $usuarios = \App\Models\Usuario::orderBy('name')->get();

        return view('subscriptions.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuarios,id|unique:subscriptions,user_id',
            'plan_id' => 'nullable|integer',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Subscription::create($validated);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Suscripción creada correctamente.');
    }

    public function show(Subscription $subscription)
    {
        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        $usuarios = \App\Models\Usuario::orderBy('name')->get();

        return view('subscriptions.edit', compact('subscription', 'usuarios'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:usuarios,id',
                Rule::unique('subscriptions', 'user_id')->ignore($subscription->id),
            ],
            'plan_id' => 'nullable|integer',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $subscription->update($validated);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Suscripción actualizada correctamente.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Suscripción eliminada correctamente.');
    }
}
