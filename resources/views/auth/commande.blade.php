@extends('layout.app')

@section('title', 'Détails de la commande #' . $order->id)

@section('content')
<div class="order-details-container">
    <div class="order-details-header">
        <h1>Détails de la commande #{{ $order->id }}</h1>
        <a href="{{ route('compte') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Retour au compte
        </a>
    </div>

    <div class="order-details-content">
        <div class="order-details-main">
            <!-- Informations générales -->
            <div class="order-info-card">
                <h2>Informations générales</h2>
                <div class="order-info-grid">
                    <div class="info-item">
                        <span class="label">Date de commande:</span>
                        <span class="value">
                            @if($order->created_at instanceof \DateTime)
                                {{ $order->created_at->format('d/m/Y à H:i') }}
                            @else
                                {{ $order->created_at }}
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">Statut:</span>
                        <span class="value status-{{ $order->status }}">
                            @if($order->status === 'paid')
                                Payée
                            @elseif($order->status === 'pending')
                                En attente
                            @elseif($order->status === 'pending_transfer')
                                En attente de virement
                            @elseif($order->status === 'pending_paypal')
                                En attente PayPal
                            @else
                                {{ $order->status }}
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">Méthode de paiement:</span>
                        <span class="value">
                            @if($order->payment_method === 'card')
                                Carte bancaire
                            @elseif($order->payment_method === 'paypal')
                                PayPal
                            @elseif($order->payment_method === 'bank-transfer')
                                Virement bancaire
                            @else
                                {{ $order->payment_method ?? 'Non définie' }}
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">Méthode de livraison:</span>
                        <span class="value">
                            @if($order->shipping_method === 'standard')
                                Livraison standard
                            @elseif($order->shipping_method === 'express')
                                Livraison express
                            @else
                                {{ $order->shipping_method }}
                            @endif
                        </span>
                    </div>
                    @if($order->paid_at)
                    <div class="info-item">
                        <span class="label">Date de paiement:</span>
                        <span class="value">
                            @if($order->paid_at instanceof \DateTime)
                                {{ $order->paid_at->format('d/m/Y à H:i') }}
                            @else
                                {{ $order->paid_at }}
                            @endif
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Produits commandés -->
            <div class="products-card">
                <h2>Produits commandés</h2>

                <div class="products-list">
                    @foreach($order->items as $item)
                        <div class="product-item">
                            <div class="product-info">
                                <h4>{{ $item->product_name }}</h4>
                                <p class="product-quantity">Quantité: {{ $item->quantity }}</p>
                                <p class="product-price">Prix unitaire: {{ number_format($item->price, 2, ',', ' ') }} €</p>
                            </div>
                            <div class="product-subtotal">
                                {{ number_format($item->subtotal, 2, ',', ' ') }} €
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="order-summary">
                    <div class="summary-row">
                        <span>Sous-total:</span>
                        <span>{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="summary-row">
                        <span>Frais de livraison ({{ $order->shipping_method }}):</span>
                        <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>

            <!-- Notes de commande -->
            @if($order->notes)
                <div class="notes-card">
                    <h2>Notes de commande</h2>
                    <div class="notes-content">
                        {{ $order->notes }}
                    </div>
                </div>
            @endif
        </div>

        <div class="order-details-sidebar">
            <!-- Adresses -->
            <div class="addresses-section">
                <h2>Adresses</h2>
                <div class="address-card">
                    <h3>Adresse de livraison</h3>
                    @if($order->shippingAddress)
                        <div class="address-content">
                            <p class="name">{{ $order->shippingAddress->firstname }} {{ $order->shippingAddress->lastname }}</p>
                            <p>{{ $order->shippingAddress->address }}</p>
                            @if($order->shippingAddress->additional_address)
                                <p>{{ $order->shippingAddress->additional_address }}</p>
                            @endif
                            <p>{{ $order->shippingAddress->postal_code }} {{ $order->shippingAddress->city }}</p>
                            <p>{{ $order->shippingAddress->country }}</p>
                            <p class="phone">Tél : {{ $order->shippingAddress->phone }}</p>
                        </div>
                    @else
                        <p class="not-available">Adresse non disponible</p>
                    @endif
                </div>

                <div class="address-card">
                    <h3>Adresse de facturation</h3>
                    @if($order->billingAddress)
                        <div class="address-content">
                            <p class="name">{{ $order->billingAddress->firstname }} {{ $order->billingAddress->lastname }}</p>
                            <p>{{ $order->billingAddress->address }}</p>
                            @if($order->billingAddress->additional_address)
                                <p>{{ $order->billingAddress->additional_address }}</p>
                            @endif
                            <p>{{ $order->billingAddress->postal_code }} {{ $order->billingAddress->city }}</p>
                            <p>{{ $order->billingAddress->country }}</p>
                            <p class="phone">Tél : {{ $order->billingAddress->phone }}</p>
                        </div>
                    @else
                        <p class="not-available">Adresse non disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
