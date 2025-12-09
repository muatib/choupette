<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;

class OrderController extends Controller
{
    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter pour continuer.');
        }

        $cartItems = session()->get('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('cart')
                ->with('error', 'Votre panier est vide');
        }

        $items = collect();
        $total = 0;

        foreach ($cartItems as $cartKey => $details) {
            // Séparer l'ID du produit et le nom du modèle
            list($productId, $modelName) = explode('_', $cartKey);

            $product = Product::find($productId);
            if ($product) {
                // Récupérer l'image correspondant au modèle
                $imagePath = $product->image_path; // Image par défaut

                if ($details['model_name'] !== 'principal') {
                    // Chercher l'image correspondant au modèle
                    $modelImage = $product->images()
                        ->where('model_name', $details['model_name'])
                        ->first();

                    if ($modelImage) {
                        $imagePath = $modelImage->image_path;
                    }
                }

                $items->push((object)[
                    'product' => (object)[
                        'name' => $product->name,
                        'image_path' => $imagePath
                    ],
                    'quantity' => $details['quantity'],
                    'price' => $product->price,
                    'model_name' => $details['model_name']
                ]);
                $total += $product->price * $details['quantity'];
            }
        }

        $cart = (object)[
            'items' => $items,
            'total' => $total,
            'getTotal' => function() use ($total) {
                return $total;
            }
        ];

        // Vérifier si l'utilisateur a des adresses
        $addresses = Auth::user()->addresses;

        // Si l'utilisateur n'a pas d'adresse, rediriger vers la page de création d'adresse
        if ($addresses->isEmpty()) {
            session()->put('checkout_pending', true);
            return redirect()->route('addresses.create')
                ->with('info', 'Veuillez ajouter au moins une adresse pour continuer votre commande.');
        }

        return view('shop.checkout', compact('cart', 'addresses'));
    }

    public function createOrder(Request $request)
    {
        // Validation des données
        $request->validate([
            'shipping_address_id' => 'required|exists:addresses,id',
            'billing_address_id' => 'required|exists:addresses,id',
            'shipping_method' => 'required|in:colissimo,chronopost,mondial_relay',
            'relay_point_id' => 'required_if:shipping_method,mondial_relay',
            'notes' => 'nullable|string'
        ]);

        $cartItems = session()->get('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('shop.index')
                ->with('error', 'Votre panier est vide');
        }

        // Vérifier si l'utilisateur a les adresses spécifiées
        $shippingAddress = Address::where('id', $request->shipping_address_id)
            ->where('client_id', Auth::id())
            ->first();

        $billingAddress = Address::where('id', $request->billing_address_id)
            ->where('client_id', Auth::id())
            ->first();

        if (!$shippingAddress || !$billingAddress) {
            return redirect()->route('addresses.create')
                ->with('error', 'Veuillez vérifier vos adresses.');
        }

        // Vérification du stock disponible
        foreach ($cartItems as $cartKey => $details) {
            list($productId, $modelName) = explode('_', $cartKey);
            $product = Product::find($productId);

            if ($product && $product->stock < $details['quantity']) {
                return redirect()->route('cart')
                    ->with('error', "Stock insuffisant pour le produit '{$product->name}'. Stock disponible: {$product->stock}");
            }
        }

        // Calcul des coûts
        $subtotal = 0;
        $items = [];

        foreach ($cartItems as $cartKey => $details) {
            list($productId, $modelName) = explode('_', $cartKey);
            $product = Product::find($productId);
            if ($product) {
                $subtotal += $product->price * $details['quantity'];

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $details['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $details['quantity'],
                    'model_name' => $modelName
                ];
            }
        }

        // Déterminer le coût de livraison et le transporteur en fonction de la méthode
        $shippingCost = 0;
        $shippingProvider = '';

        switch ($request->shipping_method) {
            case 'colissimo':
                $shippingCost = config('shipping.pricing.colissimo.standard', 5.95);
                $shippingProvider = 'Colissimo';
                break;
            case 'chronopost':
                $shippingCost = config('shipping.pricing.chronopost.standard', 14.90);
                $shippingProvider = 'Chronopost';
                break;
            case 'mondial_relay':
                $shippingCost = config('shipping.pricing.mondial_relay.standard', 4.50);
                $shippingProvider = 'Mondial Relay';
                break;
        }

        $total = $subtotal + $shippingCost;

        // Détails supplémentaires pour Mondial Relay
        $shippingDetails = null;
        if ($request->shipping_method === 'mondial_relay' && $request->relay_point_id) {
            $shippingDetails = [
                'relay_point_id' => $request->relay_point_id,
                'relay_point_selected' => true
            ];
        }

        // Stocker les données de commande dans la session au lieu de créer une commande
        $orderData = [
            'client_id' => Auth::id(),
            'shipping_address_id' => $request->shipping_address_id,
            'billing_address_id' => $request->billing_address_id,
            'shipping_method' => $request->shipping_method,
            'shipping_provider' => $shippingProvider,
            'shipping_details' => $shippingDetails,
            'notes' => $request->notes,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'items' => $items
        ];

        // Stocker dans la session
        session()->put('pending_order_data', $orderData);

        // Sauvegarder le panier temporairement pour pouvoir revenir en arrière
        session()->put('temp_cart', session()->get('cart', []));
        session()->forget('checkout_pending');

        try {
            // Initialiser Stripe avec la clé secrète
            Stripe::setApiKey(config('services.stripe.secret'));

            // Créer une intention de paiement
            $intent = PaymentIntent::create([
                'amount' => ($total * 100), // En centimes
                'currency' => 'eur',
                'metadata' => [
                    'client_email' => Auth::user()->email,
                    'shipping_method' => $request->shipping_method,
                    'shipping_provider' => $shippingProvider
                ],
            ]);

            // Créer un modèle temporaire pour l'affichage
            $tempOrder = new Order();
            $tempOrder->id = 'temp_' . time();
            $tempOrder->subtotal = $subtotal;
            $tempOrder->shipping_cost = $shippingCost;
            $tempOrder->total = $total;
            $tempOrder->shipping_method = $request->shipping_method;
            $tempOrder->shipping_provider = $shippingProvider;

            // Simuler la relation items
            $tempItems = collect($items)->map(function($item) {
                return (object)$item;
            });
            $tempOrder->setRelation('items', $tempItems);

            // Passer l'intention de paiement à la vue
            return view('shop.payment', [
                'order' => $tempOrder,
                'intent' => $intent
            ]);
        } catch (ApiErrorException $e) {
            // Gestion des erreurs de l'API Stripe
            return redirect()->back()
                ->with('error', 'Erreur lors de la préparation du paiement: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Gestion des autres erreurs
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la préparation du paiement.');
        }
    }

    public function createOrderForm()
    {
        // Rediriger vers le panier avec un message
        return redirect()->route('checkout')
            ->with('error', 'Veuillez utiliser le formulaire pour procéder à la commande.');
    }

    public function processPayment(Request $request)
    {
        // Récupérer les données de commande en attente
        $orderData = session()->get('pending_order_data');

        if (!$orderData) {
            return redirect()->route('checkout')
                ->with('error', 'Données de commande introuvables. Veuillez réessayer.');
        }

        // Validation de base
        $request->validate([
            'payment_method' => 'required|in:card,paypal,bank-transfer'
        ]);

        try {
            $orderCreated = false;
            $order = null;

            switch($request->payment_method) {
                case 'card':
                    // Validation pour Stripe
                    $request->validate([
                        'payment_method_id' => 'required|string',
                        'card_name' => 'required|string|max:255'
                    ]);

                    // Initialiser Stripe
                    Stripe::setApiKey(config('services.stripe.secret'));

                    // Récupérer ou créer l'intention de paiement
                    if ($request->has('payment_intent_id')) {
                        $intent = PaymentIntent::retrieve($request->payment_intent_id);
                    } else {
                        $intent = PaymentIntent::create([
                            'amount' => ($orderData['total'] * 100), // En centimes
                            'currency' => 'eur',
                            'payment_method' => $request->payment_method_id,
                            'confirmation_method' => 'manual',
                            'confirm' => true,
                            'metadata' => [
                                'client_email' => Auth::user()->email
                            ],
                        ]);
                    }

                    // Vérifier l'état du paiement
                    if ($intent->status === 'succeeded') {
                        // Le paiement a réussi, créer la commande
                        $order = $this->createRealOrder($orderData, [
                            'status' => 'paid',
                            'payment_method' => 'card',
                            'payment_id' => $intent->id,
                            'paid_at' => now()
                        ]);
                        $orderCreated = true;

                        // Vider le panier et les données en session
                        session()->forget(['cart', 'pending_order_data', 'temp_cart']);
                    } elseif ($intent->status === 'requires_action' &&
                            $intent->next_action->type === 'use_stripe_sdk') {
                        // Authentification 3D Secure requise
                        return redirect()->route('payment.handle-3ds', [
                            'intent_id' => $intent->id
                        ]);
                    } else {
                        // Autre statut, considéré comme échec
                        throw new \Exception('Le paiement a échoué: ' . $intent->status);
                    }
                    break;

                case 'paypal':
                    // Ici viendra l'intégration avec PayPal
                    // Ne pas créer de commande ici, mais rediriger vers PayPal
                    session()->put('payment_method', 'paypal');
                    return redirect()->route('paypal.checkout');
                    break;

                case 'bank-transfer':
                    // Pour le virement bancaire, on peut créer la commande car c'est un cas spécial
                    $order = $this->createRealOrder($orderData, [
                        'status' => 'pending_transfer',
                        'payment_method' => 'bank-transfer'
                    ]);
                    $orderCreated = true;

                    // Vider le panier uniquement après création de la commande
                    session()->forget(['cart', 'pending_order_data']);

                    return redirect()->route('order.transfer.instructions', $order)
                        ->with('success', 'Votre commande est enregistrée. Veuillez procéder au virement bancaire.');
                    break;
            }

            // Pour la carte avec succès
            if ($request->payment_method === 'card' && $orderCreated) {
                return redirect()->route('order.success', $order)
                    ->with('success', 'Paiement effectué avec succès');
            }

        } catch (ApiErrorException $e) {
            // Gestion spécifique des erreurs Stripe
            return redirect()->back()
                ->with('error', 'Erreur de paiement: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors du paiement: ' . $e->getMessage());
        }
    }

    /**
     * Créer la commande réelle en base de données
     */
    private function createRealOrder($orderData, $additionalData = [])
    {
        // Extraire les items pour les traiter séparément
        $items = $orderData['items'];
        unset($orderData['items']);

        // Fusionner avec les données additionnelles
        $orderData = array_merge($orderData, $additionalData);

        // Créer la commande
        $order = Order::create($orderData);

        // Ajouter les items
        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
                'model_name' => $item['model_name']
            ]);

            // Mise à jour du stock
            $product = Product::find($item['product_id']);
            if ($product) {
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->save();
            }
        }

        return $order;
    }

    public function handle3DSecure(Request $request)
    {
        // Validation des paramètres
        $request->validate([
            'intent_id' => 'required|string'
        ]);

        // Vérifier que les données de commande sont en session
        $orderData = session()->get('pending_order_data');
        if (!$orderData) {
            return redirect()->route('checkout')
                ->with('error', 'Données de commande introuvables. Veuillez réessayer.');
        }

        try {
            // Initialiser Stripe
            Stripe::setApiKey(config('services.stripe.secret'));

            // Récupérer l'intention de paiement
            $intent = PaymentIntent::retrieve($request->intent_id);

            // Créer un modèle temporaire pour l'affichage
            $tempOrder = new Order();
            $tempOrder->id = 'temp_' . time();
            $tempOrder->subtotal = $orderData['subtotal'];
            $tempOrder->shipping_cost = $orderData['shipping_cost'];
            $tempOrder->total = $orderData['total'];
            $tempOrder->shipping_method = $orderData['shipping_method'];
            $tempOrder->shipping_provider = $orderData['shipping_provider'];

            // Simuler la relation items
            $tempItems = collect($orderData['items'])->map(function($item) {
                return (object)$item;
            });
            $tempOrder->setRelation('items', $tempItems);

            // Afficher la page avec le formulaire 3D Secure
            return view('shop.payment-3ds', [
                'order' => $tempOrder,
                'intent' => $intent
            ]);
        } catch (ApiErrorException $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'authentification 3D Secure: ' . $e->getMessage());
        }
    }

    /**
     * Vérifie le statut après l'authentification 3D Secure
     */
    public function verify3DSecure(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string'
        ]);

        $orderData = session()->get('pending_order_data');
        if (!$orderData) {
            return redirect()->route('checkout')
                ->with('error', 'Données de commande introuvables.');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $intent = PaymentIntent::retrieve($request->payment_intent_id);

            if ($intent->status === 'succeeded') {
                // Créer la commande maintenant que le paiement est confirmé
                $order = $this->createRealOrder($orderData, [
                    'status' => 'paid',
                    'payment_method' => 'card',
                    'payment_id' => $intent->id,
                    'paid_at' => now()
                ]);

                // Vider le panier et les données de commande en attente
                session()->forget(['cart', 'pending_order_data', 'temp_cart']);

                return redirect()->route('order.success', $order)
                    ->with('success', 'Paiement effectué avec succès');
            } else {
                return redirect()->route('checkout')
                    ->with('error', 'Le paiement n\'a pas pu être confirmé: ' . $intent->status);
            }
        } catch (ApiErrorException $e) {
            return redirect()->route('checkout')
                ->with('error', 'Erreur lors de la vérification du paiement: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        // Vérification que la commande appartient à l'utilisateur connecté
        if ($order->client_id !== Auth::id()) {
            abort(403);
        }

        return view('shop.order-success', [
            'order' => $order
        ]);
    }

    public function transferInstructions(Order $order)
    {
        // Vérification que la commande appartient à l'utilisateur connecté
        if ($order->client_id !== Auth::id()) {
            abort(403);
        }

        // Vérification que la commande est bien en attente de virement
        if ($order->payment_method !== 'bank-transfer' || $order->status !== 'pending_transfer') {
            return redirect()->route('compte')->with('error', 'Cette commande n\'est pas en attente de virement.');
        }

        return view('shop.transfer-instructions', [
            'order' => $order
        ]);
    }

    public function paymentPage()
    {
        // Récupérer les données de commande en attente
        $orderData = session()->get('pending_order_data');

        if (!$orderData) {
            return redirect()->route('checkout')
                ->with('error', 'Données de commande introuvables. Veuillez réessayer.');
        }

        try {
            // Initialiser Stripe avec la clé secrète
            Stripe::setApiKey(config('services.stripe.secret'));

            // Créer une intention de paiement
            $intent = PaymentIntent::create([
                'amount' => ($orderData['total'] * 100), // En centimes
                'currency' => 'eur',
                'metadata' => [
                    'client_email' => Auth::user()->email
                ],
            ]);

            // Créer un modèle temporaire pour l'affichage
            $tempOrder = new Order();
            $tempOrder->id = 'temp_' . time();
            $tempOrder->subtotal = $orderData['subtotal'];
            $tempOrder->shipping_cost = $orderData['shipping_cost'];
            $tempOrder->total = $orderData['total'];
            $tempOrder->shipping_method = $orderData['shipping_method'];
            $tempOrder->shipping_provider = $orderData['shipping_provider'];

            // Simuler la relation items
            $tempItems = collect($orderData['items'])->map(function($item) {
                return (object)$item;
            });
            $tempOrder->setRelation('items', $tempItems);

            return view('shop.payment', [
                'order' => $tempOrder,
                'intent' => $intent
            ]);
        } catch (ApiErrorException $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la préparation du paiement: ' . $e->getMessage());
        }
    }

    public function backToCart()
    {
        // Récupérer le panier temporaire (si disponible)
        if (session()->has('temp_cart')) {
            session()->put('cart', session()->get('temp_cart'));
            session()->forget(['temp_cart', 'pending_order_data']);
        }

        // Rediriger vers le panier
        return redirect()->route('cart');
    }
}
