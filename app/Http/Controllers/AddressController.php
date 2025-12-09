<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function create()
    {
        $client = Auth::user();
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'additional_address' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'type' => 'required|string|in:shipping,billing',
            'is_default' => 'boolean'
        ]);

        $client = Auth::user();
        $validatedData['client_id'] = $client->id;

        // Type par défaut si non spécifié
        if (!isset($validatedData['type'])) {
            $validatedData['type'] = 'shipping';
        }

        // Si c'est la première adresse, la définir par défaut
        if (!Address::where('client_id', $client->id)->exists()) {
            $validatedData['is_default'] = true;
        }

        // Si cette adresse est définie par défaut, retirer le statut par défaut des autres
        if (isset($validatedData['is_default']) && $validatedData['is_default']) {
            Address::where('client_id', $client->id)
                ->update(['is_default' => false]);
        }

        $address = Address::create($validatedData);

        // Redirection en fonction du contexte
        if (session()->has('checkout_pending')) {
            session()->forget('checkout_pending');
            return redirect()->route('checkout')
                ->with('success', 'Adresse ajoutée avec succès.');
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Adresse ajoutée avec succès.');
    }

    public function index()
    {
        $client = Auth::user();
        $addresses = Address::where('client_id', $client->id)->get();
        return view('addresses.index', compact('addresses'));
    }

    public function edit(Address $address)
    {
        $client = Auth::user();
        // Vérifier que l'adresse appartient au client connecté
        if ($address->client_id !== $client->id) {
            abort(403);
        }
        return view('addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $client = Auth::user();
        // Vérifier que l'adresse appartient au client connecté
        if ($address->client_id !== $client->id) {
            abort(403);
        }

        $validatedData = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'additional_address' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'type' => 'required|string|in:shipping,billing',
            'is_default' => 'boolean'
        ]);

        if (isset($validatedData['is_default']) && $validatedData['is_default']) {
            Address::where('client_id', $client->id)
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update($validatedData);

        return redirect()->route('addresses.index')
            ->with('success', 'Adresse mise à jour avec succès.');
    }

    public function destroy(Address $address)
    {
        $client = Auth::user();
        // Vérifier que l'adresse appartient au client connecté
        if ($address->client_id !== $client->id) {
            abort(403);
        }

        // Si c'est l'adresse par défaut, définir une autre adresse comme par défaut
        if ($address->is_default) {
            $newDefault = Address::where('client_id', $client->id)
                ->where('id', '!=', $address->id)
                ->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        $address->delete();

        return redirect()->route('addresses.index')
            ->with('success', 'Adresse supprimée avec succès.');
    }
}
