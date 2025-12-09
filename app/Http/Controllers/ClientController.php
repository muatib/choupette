<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Rules\StrongPassword;
use App\Models\Client;
use App\Models\Address;
use App\Models\Order;

class ClientController extends Controller
{
    public function show()
    {
        $client = Auth::user();
        $addresses = $client->addresses;

        // Récupération des commandes avec pagination
        $orders = Order::where('client_id', Auth::id())
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);

        return view('auth.compte', [
            'client' => $client,
            'addresses' => $addresses,
            'orders' => $orders
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', new StrongPassword],
        ]);

        $client = Auth::user();

        if (!Hash::check($request->current_password, $client->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.'
            ]);
        }

        Client::where('id', $client->id)->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('status', 'Mot de passe modifié avec succès.');
    }

    public function updateAddress(Request $request, $id)
    {
        $request->validate([
            'firstname' => 'required|string|max:191',
            'lastname' => 'required|string|max:191',
            'address' => 'required|string|max:191',
            'additional_address' => 'nullable|string|max:191',
            'city' => 'required|string|max:191',
            'postal_code' => 'required|string|max:191',
            'country' => 'required|string|max:191',
            'phone' => 'required|string|max:191',
            'type' => 'required|string|max:191',
        ]);

        $address = Address::where('id', $id)
            ->where('client_id', Auth::id())
            ->firstOrFail();

        $address->update($request->all());

        return back()->with('status', 'Adresse mise à jour avec succès.');
    }

    public function setDefaultAddress($id)
    {
        // Réinitialise toutes les adresses du client
        Address::where('client_id', Auth::id())
            ->update(['is_default' => 0]);

        // Définit la nouvelle adresse par défaut
        Address::where('id', $id)
            ->where('client_id', Auth::id())
            ->update(['is_default' => 1]);

        return back()->with('status', 'Adresse par défaut mise à jour.');
    }

    // Ajouter cette méthode pour afficher les détails d'une commande
    public function orderDetails($id)
    {
        $order = Order::with(['items', 'shippingAddress', 'billingAddress'])
                     ->where('id', $id)
                     ->where('client_id', Auth::id())
                     ->firstOrFail();

        return view('auth.commande', [
            'order' => $order
        ]);
    }
}
