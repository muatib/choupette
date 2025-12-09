<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderShipped;
use App\Mail\OrderStatusChanged;

class OrderAdminController extends Controller
{
    /**
     * Afficher toutes les commandes
     */
    public function index()
    {
        $orders = Order::with(['items', 'client'])->latest()->get();

        return view('admin.temp.orders.index', compact('orders'));
    }

    /**
     * Afficher les détails d'une commande
     */
    public function show($id)
    {
        $order = Order::with(['items', 'client', 'shippingAddress', 'billingAddress'])->findOrFail($id);

        return view('admin.temp.orders.show', compact('order'));
    }

    /**
     * Mettre à jour le statut d'une commande
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,pending_transfer,paid,preparing,shipped,delivered,cancelled,refunded'
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->status = $request->status;

        // Si la commande passe à "paid" et était en attente de virement
        if ($request->status === 'paid' && $oldStatus === 'pending_transfer') {
            $order->paid_at = now();
        }

        $order->save();

        // Notifier le client du changement de statut
        if ($oldStatus !== $request->status) {
            try {
                Mail::to($order->client->email)->send(new OrderStatusChanged($order));
            } catch (\Exception $e) {
                // Log l'erreur mais continuer l'exécution
                \Log::error('Erreur lors de l\'envoi du mail de changement de statut: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Statut de la commande mis à jour avec succès');
    }

    /**
     * Ajouter un numéro de suivi et marquer comme expédiée
     */
    public function addTracking(Request $request, $id)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:255',
            'carrier' => 'required|string|max:255'
        ]);

        $order = Order::findOrFail($id);
        $order->tracking_number = $request->tracking_number;
        $order->tracking_carrier = $request->carrier;
        $order->status = 'shipped';
        $order->shipped_at = now();
        $order->save();

        // Envoyer un email avec les informations de suivi
        try {
            Mail::to($order->client->email)->send(new OrderShipped($order));
        } catch (\Exception $e) {
            // Log l'erreur mais continuer l'exécution
            \Log::error('Erreur lors de l\'envoi du mail d\'expédition: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Commande marquée comme expédiée et client notifié');
    }

    /**
     * Annuler une commande
     */
    public function cancelOrder(Request $request, $id)
    {
        $request->validate([
            'cancel_reason' => 'nullable|string|max:500'
        ]);

        $order = Order::findOrFail($id);

        // Mettre à jour le statut et la raison d'annulation
        $order->status = 'cancelled';
        $order->cancel_reason = $request->cancel_reason;
        $order->cancelled_at = now();
        $order->save();

        // Remettre les produits en stock
        foreach ($order->items as $item) {
            $product = \App\Models\Product::find($item->product_id);
            if ($product) {
                $product->stock += $item->quantity;
                $product->save();
            }
        }

        // Notifier le client
        try {
            Mail::to($order->client->email)->send(new OrderStatusChanged($order));
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'envoi du mail d\'annulation: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Commande annulée et stock mis à jour');
    }

    /**
     * Télécharger la facture
     */
    public function downloadInvoice($id)
    {
        $order = Order::findOrFail($id);

        // Générer la facture (à implémenter selon votre système)
        // ...

        return redirect()->back()->with('info', 'Fonctionnalité de génération de facture à implémenter');
    }

    /**
     * Filtrer les commandes
     */
    public function filter(Request $request)
    {
        $query = Order::with(['items', 'client']);

        // Filtrer par statut si spécifié
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filtrer par période si spécifiée
        if ($request->has('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month);
                    break;
            }
        }

        // Recherche par ID ou email client
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('client', function($query) use ($search) {
                      $query->where('email', 'like', "%{$search}%")
                          ->orWhere('firstname', 'like', "%{$search}%")
                          ->orWhere('lastname', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->get();

        return view('admin.temp.orders.index', compact('orders'));
    }
}
