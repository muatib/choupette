@extends('layout.app')

@section('title', 'Commande confirmée')

@section('content')
<div class="order-success">
    <div class="order-success__container">
        <div class="order-success__icon">
            <i class="fas fa-check-circle"></i>
        </div>

        <h1 class="order-success__title">Commande confirmée</h1>

        <p class="order-success__message">
            Merci pour votre commande ! Votre paiement a été traité avec succès.
        </p>

        <div class="order-success__details">
            <h2 class="order-success__subtitle">Détails de la commande</h2>

            <div class="order-success__info">
                <div class="order-success__info-row">
                    <span>Numéro de commande :</span>
                    <span>#{{ $order->id }}</span>
                </div>
                <div class="order-success__info-row">
                    <span>Date :</span>
                    <span>{{ $order->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="order-success__info-row">
                    <span>Total :</span>
                    <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
                <div class="order-success__info-row">
                    <span>Méthode de paiement :</span>
                    <span>
                        @if($order->payment_method === 'card')
                            Carte bancaire
                        @elseif($order->payment_method === 'paypal')
                            PayPal
                        @elseif($order->payment_method === 'bank-transfer')
                            Virement bancaire
                        @else
                            {{ $order->payment_method }}
                        @endif
                    </span>
                </div>
                <div class="order-success__info-row">
                    <span>Statut :</span>
                    <span class="order-success__status">
                        @if($order->status === 'paid')
                            <span class="status-paid">Payée</span>
                        @elseif($order->status === 'pending_transfer')
                            <span class="status-pending">En attente de virement</span>
                        @elseif($order->status === 'pending_paypal')
                            <span class="status-pending">En attente de confirmation PayPal</span>
                        @else
                            {{ $order->status }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="order-success__summary">
            <h2 class="order-success__subtitle">Récapitulatif des produits</h2>

            <div class="order-success__items">
                @foreach($order->items as $item)
                <div class="order-success__item">
                    <div class="order-success__item-details">
                        <p class="order-success__item-name">{{ $item->product_name }}</p>
                        <p class="order-success__item-quantity">Quantité : {{ $item->quantity }}</p>
                    </div>
                    <p class="order-success__item-price">{{ number_format($item->subtotal, 2, ',', ' ') }} €</p>
                </div>
                @endforeach
            </div>

            <div class="order-success__totals">
                <div class="order-success__totals-row">
                    <span>Sous-total</span>
                    <span>{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="order-success__totals-row">
                    <span>Frais de livraison ({{ $order->shipping_method }})</span>
                    <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
                </div>
                <div class="order-success__totals-row order-success__totals-row--final">
                    <span>Total</span>
                    <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        <div class="order-success__actions">
            <a href="{{ route('shop.index') }}" class="btn-primary">Continuer mes achats</a>
            <a href="{{ route('compte') }}" class="btn-secondary">Voir mes commandes</a>
        </div>

        <div class="order-success__help">
            <p>
                Une confirmation a été envoyée à votre adresse email. Si vous avez des questions concernant
                votre commande, n'hésitez pas à nous <a href="{{ route('contact') }}">contacter</a>.
            </p>
        </div>
    </div>
</div>
@endsection
