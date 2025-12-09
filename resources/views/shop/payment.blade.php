@extends('layout.app')

@section('title', 'Paiement de la commande')

@section('content')

<div class="payment">

    <div class="payment__container">
        <div class="payment__back-to-cart">
            <a href="{{ route('order.back-to-cart') }}" class="back-to-cart-link">
                <i class="fas fa-arrow-left"></i> Retour au panier
            </a>
        </div>
        <h1 class="payment__title">Paiement de la commande #{{ $order->id }}</h1>

        <div class="payment__grid">
            <!-- Résumé de la commande -->
            <div class="payment__summary">
                <h2 class="payment__summary-title">Résumé de votre commande</h2>

                <div class="payment__summary-items">
                    @foreach($order->items as $item)
                    <div class="payment__item">
                        <div class="payment__item-details">
                            <p class="payment__item-details-name">{{ $item->product_name }}</p>
                            <p class="payment__item-details-quantity">Quantité : {{ $item->quantity }}</p>
                        </div>
                        <p class="payment__item-price">{{ number_format($item->subtotal, 2, ',', ' ') }} €</p>
                    </div>
                    @endforeach
                </div>

                <div class="payment__totals">
                    <div class="payment__totals-row">
                        <span>Sous-total</span>
                        <span>{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="payment__totals-row">
                        <span>Frais de livraison ({{ $order->shipping_method }})</span>
                        <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="payment__totals-row payment__totals-row--final">
                        <span>Total</span>
                        <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>

            <!-- Choix du mode de paiement -->
            <div class="payment__methods">
                <h2 class="payment__methods-title">Choisissez votre mode de paiement</h2>

                <div class="payment__methods-list">
                    <!-- Carte bancaire -->

<div class="payment__method">
    <input type="radio" name="payment_method" id="card" value="card" checked>
    <label for="card" class="payment__method-label">
        <i class="fas fa-credit-card"></i>
        <span>Carte bancaire</span>
    </label>

    <div class="payment__method-content" id="card-form">
        <form id="payment-form" action="{{ route('payment.process', $order) }}" method="POST">
            @csrf
            <input type="hidden" name="payment_method" value="card">
            <input type="hidden" name="payment_intent_id" id="payment_intent_id">
            <input type="hidden" name="payment_method_id" id="payment_method_id">

            <div class="payment__form-group">
                <label>Type de carte</label>
                <div class="payment__form-cards">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                </div>
            </div>

            <div class="payment__form-group">
                <label for="card-element">Informations de carte</label>
                <div id="card-element" class="form-control">
                    <!-- Les éléments Stripe seront injectés ici -->
                </div>
                <div id="card-errors" class="error-message" role="alert"></div>
            </div>

            <div class="payment__form-group">
                <label for="card_name">Nom sur la carte</label>
                <input type="text" id="card_name" name="card_name" placeholder="JEAN DUPONT">
            </div>

            <button type="submit" class="payment__form-submit" id="card-button" data-secret="{{ $intent->client_secret }}">
                Payer {{ number_format($order->total, 2, ',', ' ') }} €
            </button>
        </form>
    </div>
</div>

                    <!-- PayPal -->
                    <div class="payment__method">
                        <input type="radio" name="payment_method" id="paypal" value="paypal">
                        <label for="paypal" class="payment__method-label">
                            <i class="fab fa-paypal"></i>
                            <span>PayPal</span>
                        </label>

                        <div class="payment__method-content" id="paypal-form" style="display: none;">
                            <form action="{{ route('payment.process', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_method" value="paypal">
                                <p class="payment__method-info">
                                    Vous allez être redirigé vers PayPal pour effectuer votre paiement en toute sécurité.
                                </p>
                                <button type="submit" class="payment__form-submit">
                                    Payer avec PayPal
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Virement bancaire -->
                    <div class="payment__method">
                        <input type="radio" name="payment_method" id="bank-transfer" value="bank-transfer">
                        <label for="bank-transfer" class="payment__method-label">
                            <i class="fas fa-university"></i>
                            <span>Virement bancaire</span>
                        </label>

                        <div class="payment__method-content" id="bank-transfer-form" style="display: none;">
                            <form action="{{ route('payment.process', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_method" value="bank-transfer">
                                <div class="payment__method-info">
                                    <p>Veuillez effectuer votre virement aux coordonnées bancaires suivantes :</p>
                                    <div class="payment__bank-details">
                                        <p><strong>IBAN :</strong> FR76 XXXX XXXX XXXX XXXX XXXX XXX</p>
                                        <p><strong>BIC :</strong> XXXXXXXX</p>
                                        <p><strong>Titulaire :</strong> Nom de votre société</p>
                                        <p><strong>Banque :</strong> Nom de la banque</p>
                                        <p><strong>Référence :</strong> Commande #{{ $order->id }}</p>
                                    </div>
                                    <p class="payment__method-note">
                                        Important : Votre commande sera traitée dès réception du virement.
                                    </p>
                                </div>
                                <button type="submit" class="payment__form-submit">
                                    Confirmer le paiement par virement
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @vite('resources/js/payment.js')
@endpush
@endsection
