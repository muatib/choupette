<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    /**
     * Configuration PayPal
     */
    private function getPayPalConfig()
    {
        return [
            'mode'    => env('PAYPAL_MODE', 'sandbox'),
            'sandbox' => [
                'client_id'     => env('PAYPAL_SANDBOX_CLIENT_ID'),
                'client_secret' => env('PAYPAL_SANDBOX_CLIENT_SECRET'),
                'app_id'        => env('PAYPAL_SANDBOX_APP_ID', ''),
            ],
            'live' => [
                'client_id'     => env('PAYPAL_LIVE_CLIENT_ID', ''),
                'client_secret' => env('PAYPAL_LIVE_CLIENT_SECRET', ''),
                'app_id'        => env('PAYPAL_LIVE_APP_ID', ''),
            ],
            'payment_action' => env('PAYPAL_PAYMENT_ACTION', 'Sale'),
            'currency'       => env('PAYPAL_CURRENCY', 'EUR'),
            'notify_url'     => env('PAYPAL_NOTIFY_URL', ''),
            'locale'         => env('PAYPAL_LOCALE', 'fr_FR'),
            'validate_ssl'   => false, //a supprimer en production
            // 'validate_ssl'   => env('PAYPAL_VALIDATE_SSL', true), a décommenter pour la production
        ];
    }

    /**
     * Redirection vers PayPal pour le paiement
     */
    public function checkout(Order $order)
{
    // Vérification que la commande appartient à l'utilisateur connecté
    if ($order->client_id !== Auth::id()) {
        abort(403);
    }

    try {
        $provider = new PayPalClient;
        $provider->setApiCredentials($this->getPayPalConfig());
        $provider->getAccessToken();

        // Créer une transaction PayPal
        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'application_context' => [
                'return_url' => route('paypal.success', $order),
                'cancel_url' => route('paypal.cancel', $order),
            ],
            'purchase_units' => [
                [
                    'reference_id' => (string)$order->id,
                    'description' => "Commande #{$order->id}",
                    'amount' => [
                        'currency_code' => 'EUR',
                        'value' => number_format($order->total, 2, '.', ''),
                    ]
                ]
            ],
        ]);

        if (isset($response['id']) && $response['id']) {
            // Mettre à jour la commande avec l'ID de transaction PayPal
            $order->update([
                'payment_id' => $response['id'],
                'status' => 'pending_paypal',
                'payment_method' => 'paypal'
            ]);

            // Rediriger vers PayPal
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('payment.show', $order)
            ->with('error', 'Une erreur est survenue lors de la connexion à PayPal.');

    } catch (\Exception $e) {
        return redirect()->route('payment.show', $order)
            ->with('error', 'Erreur PayPal: ' . $e->getMessage());
    }
}

    /**
     * Traitement du paiement réussi
     */
    public function success(Request $request, Order $order)
    {
        // Vérification que la commande appartient à l'utilisateur connecté
        if ($order->client_id !== Auth::id()) {
            abort(403);
        }

        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials($this->getPayPalConfig());
            $provider->getAccessToken();

            // Vérifier et capturer le paiement
            $response = $provider->capturePaymentOrder($request->token);

            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                // Mettre à jour le statut de la commande
                $order->update([
                    'status' => 'paid',
                    'paid_at' => now()
                ]);

                return redirect()->route('order.success', $order)
                    ->with('success', 'Paiement effectué avec succès via PayPal');
            }

            return redirect()->route('payment.show', $order)
                ->with('error', 'Le paiement PayPal n\'a pas été complété.');

        } catch (\Exception $e) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Erreur lors de la validation du paiement PayPal: ' . $e->getMessage());
        }
    }

    /**
     * Gestion de l'annulation du paiement
     */
    public function cancel(Order $order)
    {
        // Vérification que la commande appartient à l'utilisateur connecté
        if ($order->client_id !== Auth::id()) {
            abort(403);
        }

        // Mettre à jour le statut de la commande
        $order->update([
            'status' => 'canceled_paypal'
        ]);

        return redirect()->route('payment.show', $order)
            ->with('error', 'Le paiement PayPal a été annulé. Veuillez réessayer ou choisir un autre mode de paiement.');
    }
}
