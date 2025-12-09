@extends('layout.app')

@section('title', 'Instructions pour le virement bancaire')

@section('content')
<div class="transfer-instructions">
    <div class="transfer-instructions__container">
        <h1 class="transfer-instructions__title">Instructions pour le virement bancaire</h1>

        <div class="transfer-instructions__message">
            <p>Votre commande #{{ $order->id }} a bien été enregistrée et est en attente de votre virement bancaire.</p>
            <p>Pour finaliser votre commande, veuillez effectuer un virement bancaire en utilisant les informations ci-dessous.</p>
        </div>

        <div class="transfer-instructions__details">
            <h2 class="transfer-instructions__subtitle">Informations pour le virement</h2>

            <div class="transfer-instructions__banking">
                <div class="transfer-instructions__banking-row">
                    <span>Montant total à payer :</span>
                    <span class="transfer-instructions__amount">{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
                <div class="transfer-instructions__banking-row">
                    <span>Référence à indiquer :</span>
                    <span class="transfer-instructions__reference">COMMANDE-{{ $order->id }}</span>
                </div>
                <div class="transfer-instructions__banking-row">
                    <span>IBAN :</span>
                    <span>FR76 XXXX XXXX XXXX XXXX XXXX XXX</span>
                </div>
                <div class="transfer-instructions__banking-row">
                    <span>BIC :</span>
                    <span>XXXXXXXX</span>
                </div>
                <div class="transfer-instructions__banking-row">
                    <span>Titulaire du compte :</span>
                    <span>Nom de votre société</span>
                </div>
                <div class="transfer-instructions__banking-row">
                    <span>Banque :</span>
                    <span>Nom de la banque</span>
                </div>
            </div>
        </div>

        <div class="transfer-instructions__important">
            <h3 class="transfer-instructions__important-title">Important</h3>
            <ul class="transfer-instructions__important-list">
                <li>Votre commande sera traitée uniquement après réception du paiement.</li>
                <li>Veuillez indiquer la référence exacte lors de votre virement pour faciliter l'identification de votre paiement.</li>
                <li>Le délai de traitement bancaire varie généralement de 1 à 3 jours ouvrables.</li>
                <li>Une confirmation vous sera envoyée par email dès que votre paiement aura été reçu.</li>
            </ul>
        </div>

        <div class="transfer-instructions__order-summary">
            <h2 class="transfer-instructions__subtitle">Résumé de votre commande</h2>

            <div class="transfer-instructions__items">
                @foreach($order->items as $item)
                <div class="transfer-instructions__item">
                    <div class="transfer-instructions__item-details">
                        <p class="transfer-instructions__item-name">{{ $item->product_name }}</p>
                        <p class="transfer-instructions__item-quantity">Quantité : {{ $item->quantity }}</p>
                    </div>
                    <p class="transfer-instructions__item-price">{{ number_format($item->subtotal, 2, ',', ' ') }} €</p>
                </div>
                @endforeach
            </div>

            <div class="transfer-instructions__totals">
                <div class="transfer-instructions__totals-row">
                    <span>Sous-total</span>
                    <span>{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="transfer-instructions__totals-row">
                    <span>Frais de livraison ({{ $order->shipping_method }})</span>
                    <span>{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</span>
                </div>
                <div class="transfer-instructions__totals-row transfer-instructions__totals-row--final">
                    <span>Total</span>
                    <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        <div class="transfer-instructions__actions">
            <a href="{{ route('shop.index') }}" class="btn-primary">Continuer mes achats</a>
            <a href="{{ route('compte') }}" class="btn-secondary">Voir mes commandes</a>
        </div>

        <div class="transfer-instructions__help">
            <p>Pour toute question concernant votre commande ou votre paiement, n'hésitez pas à nous <a href="{{ route('contact') }}">contacter</a>.</p>
        </div>
    </div>
</div>
@endsection
