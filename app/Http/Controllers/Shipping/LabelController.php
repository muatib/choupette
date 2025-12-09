<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Shipping\ColissimoService;
use App\Services\Shipping\ChronopostService;
use App\Services\Shipping\MondialRelayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LabelController extends Controller
{
    protected $colissimoService;
    protected $chronopostService;
    protected $mondialRelayService;

    public function __construct(
        ColissimoService $colissimoService,
        ChronopostService $chronopostService,
        MondialRelayService $mondialRelayService
    ) {
        $this->colissimoService = $colissimoService;
        $this->chronopostService = $chronopostService;
        $this->mondialRelayService = $mondialRelayService;
    }

    /**
     * Afficher le formulaire de génération d'étiquette
     *
     * @param Order $order
     * @return \Illuminate\View\View
     */
    public function showForm(Order $order)
    {
        // Vérifier que l'utilisateur est autorisé
        if (Auth::id() !== $order->client_id && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('admin.shipping.label-form', compact('order'));
    }

    /**
     * Générer une étiquette d'expédition
     *
     * @param Request $request
     * @param Order $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function generateLabel(Request $request, Order $order)
    {
        // Vérifier que l'utilisateur est autorisé
        if (Auth::id() !== $order->client_id && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'weight' => 'required|numeric|min:0.1|max:30',
            'shipping_notes' => 'nullable|string|max:255',
        ]);

        // Données communes pour tous les transporteurs
        $shipmentData = [
            'order_reference' => 'ORD-' . $order->id,
            'customer_reference' => 'CUST-' . $order->client_id,
            'weight' => $request->weight,

            // Expéditeur (votre boutique)
            'sender_company' => config('app.name'),
            'sender_name' => config('app.name'),
            'sender_address' => config('shipping.sender_address', '123 rue du Commerce'),
            'sender_postal_code' => config('shipping.sender_postal_code', '75000'),
            'sender_city' => config('shipping.sender_city', 'Paris'),
            'sender_country' => 'FR',
            'sender_email' => config('shipping.sender_email', 'contact@example.com'),
            'sender_phone' => config('shipping.sender_phone', '0123456789'),

            // Destinataire
            'recipient_firstname' => $order->shippingAddress->firstname,
            'recipient_lastname' => $order->shippingAddress->lastname,
            'recipient_name' => $order->shippingAddress->firstname . ' ' . $order->shippingAddress->lastname,
            'recipient_address' => $order->shippingAddress->address,
            'recipient_address_complement' => $order->shippingAddress->additional_address,
            'recipient_postal_code' => $order->shippingAddress->postal_code,
            'recipient_city' => $order->shippingAddress->city,
            'recipient_country' => $order->shippingAddress->country,
            'recipient_email' => $order->client->email,
            'recipient_phone' => $order->shippingAddress->phone ?? '',
        ];

        // Données spécifiques pour Mondial Relay
        if ($order->shipping_provider === 'Mondial Relay') {
            $shippingDetails = json_decode($order->shipping_details, true) ?? [];
            $shipmentData['relay_point_id'] = $shippingDetails['relay_point_id'] ?? null;

            if (empty($shipmentData['relay_point_id'])) {
                return redirect()->back()->with('error', 'Point relais non spécifié pour cette commande.');
            }
        }

        // Données spécifiques pour Chronopost
        if ($order->shipping_provider === 'Chronopost') {
            $shipmentData['express'] = true; // Par défaut en express
        }

        try {
            $result = null;

            // Générer l'étiquette selon le transporteur
            switch ($order->shipping_provider) {
                case 'Colissimo':
                    $result = $this->colissimoService->createShipment($shipmentData);
                    break;

                case 'Chronopost':
                    $result = $this->chronopostService->createShipment($shipmentData);
                    break;

                case 'Mondial Relay':
                    $result = $this->mondialRelayService->createShipment($shipmentData);
                    break;

                default:
                    return redirect()->back()->with('error', 'Transporteur non pris en charge.');
            }

            if (!$result['success']) {
                Log::error('Erreur lors de la génération de l\'étiquette', [
                    'order' => $order->id,
                    'provider' => $order->shipping_provider,
                    'error' => $result['error'] ?? 'Erreur inconnue'
                ]);

                return redirect()->back()->with('error', 'Erreur lors de la génération de l\'étiquette: ' . ($result['error'] ?? 'Erreur inconnue'));
            }

            // Mettre à jour la commande
            $order->update([
                'tracking_number' => $result['tracking_number'],
                'shipping_details' => json_encode(array_merge(
                    json_decode($order->shipping_details, true) ?? [],
                    [
                        'label_generated_at' => now()->toDateTimeString(),
                        'label_url' => $result['label_url'] ?? null,
                        'shipping_notes' => $request->shipping_notes
                    ]
                )),
                'status' => 'shipped'
            ]);

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Étiquette générée avec succès. Numéro de suivi: ' . $result['tracking_number']);

        } catch (\Exception $e) {
            Log::error('Exception lors de la génération de l\'étiquette', [
                'order' => $order->id,
                'provider' => $order->shipping_provider,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Suivre un colis
     *
     * @param Order $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function trackShipment(Order $order)
    {
        // Vérifier que l'utilisateur est autorisé
        if (Auth::id() !== $order->client_id && !Auth::user()->isAdmin()) {
            abort(403);
        }

        if (empty($order->tracking_number)) {
            return redirect()->back()->with('error', 'Aucun numéro de suivi disponible pour cette commande.');
        }

        try {
            $result = null;

            // Récupérer les informations de suivi selon le transporteur
            switch ($order->shipping_provider) {
                case 'Colissimo':
                    $result = $this->colissimoService->trackShipment($order->tracking_number);
                    break;

                case 'Chronopost':
                    $result = $this->chronopostService->trackShipment($order->tracking_number);
                    break;

                case 'Mondial Relay':
                    $result = $this->mondialRelayService->trackShipment($order->tracking_number);
                    break;

                default:
                    return redirect()->back()->with('error', 'Transporteur non pris en charge.');
            }

            if (!$result['success']) {
                return redirect()->back()->with('error', 'Erreur lors du suivi: ' . ($result['error'] ?? 'Erreur inconnue'));
            }

            // Mettre à jour les infos de suivi dans la commande
            $order->update([
                'shipping_details' => json_encode(array_merge(
                    json_decode($order->shipping_details, true) ?? [],
                    [
                        'tracking_status' => $result['status'],
                        'tracking_status_text' => $result['status_text'],
                        'tracking_last_update' => now()->toDateTimeString()
                    ]
                ))
            ]);

            // Si le colis est livré, mettre à jour le statut de la commande
            if ($result['status'] === 'delivered') {
                $order->update(['status' => 'delivered']);
            }

            return redirect()->back()->with('success', 'Statut du colis: ' . $result['status_text']);

        } catch (\Exception $e) {
            Log::error('Exception lors du suivi du colis', [
                'order' => $order->id,
                'provider' => $order->shipping_provider,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }
}
