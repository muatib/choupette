@extends('layout.app')

@section('title', 'Validation de la commande')

@section('content')
    <div class="checkout-page">
        <h1 class="checkout-title">Validation de la commande</h1>

        <form action="{{ route('order.create') }}" method="POST" class="checkout-form">
            @csrf

            <div class="checkout-grid">
                <!-- Récapitulatif du panier -->
                <div class="order-summary">
                    <h2>Récapitulatif de votre commande</h2>
                    <div class="cart-items">
                        @foreach ($cart->items as $item)
                            <div class="cart-item">
                                <div class="item-image">
                                    <img src="{{ asset($item->product->image_path) }}" alt="{{ $item->product->name }}">
                                </div>
                                <div class="item-details">
                                    <h3>{{ $item->product->name }}</h3>
                                    @if($item->model_name && $item->model_name !== 'principal')
                                        <p class="model-name">Modèle : {{ $item->model_name }}</p>
                                    @endif
                                    <p class="quantity">Quantité : {{ $item->quantity }}</p>
                                    <p class="price">{{ number_format($item->price, 2, ',', ' ') }} €</p>
                                </div>
                                <div class="item-total">
                                    {{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Choix des adresses -->
                <div class="addresses-section">
                    <h2>Vos adresses</h2>

                    @if ($addresses->isEmpty())
                        <div class="no-address">
                            <p>Vous n'avez pas encore d'adresse enregistrée.</p>
                            <a href="{{ route('addresses.create') }}" class="btn-add-address">Ajouter une adresse</a>
                        </div>
                    @else
                        <!-- Adresse de livraison -->
                        <div class="shipping-address">
                            <h3>Adresse de livraison</h3>
                            @foreach ($addresses as $address)
                                <div class="address-option">
                                    <input type="radio" name="shipping_address_id" value="{{ $address->id }}"
                                        id="shipping_{{ $address->id }}" @if ($address->is_default) checked @endif
                                        required>
                                    <label for="shipping_{{ $address->id }}">
                                        <strong>{{ $address->firstname }} {{ $address->lastname }}</strong><br>
                                        {{ $address->address }}<br>
                                        @if ($address->additional_address)
                                            {{ $address->additional_address }}<br>
                                        @endif
                                        {{ $address->postal_code }} {{ $address->city }}<br>
                                        {{ $address->country }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <!-- Adresse de facturation -->
                        <div class="billing-address">
                            <h3>Adresse de facturation</h3>
                            @foreach ($addresses as $address)
                                <div class="address-option">
                                    <input type="radio" name="billing_address_id" value="{{ $address->id }}"
                                        id="billing_{{ $address->id }}" @if ($address->is_default) checked @endif
                                        required>
                                    <label for="billing_{{ $address->id }}">
                                        <strong>{{ $address->firstname }} {{ $address->lastname }}</strong><br>
                                        {{ $address->address }}<br>
                                        @if ($address->additional_address)
                                            {{ $address->additional_address }}<br>
                                        @endif
                                        {{ $address->postal_code }} {{ $address->city }}<br>
                                        {{ $address->country }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Choix du mode de livraison -->

                <div class="shipping-options-container">
                    <h2 class="shipping-title">Mode de livraison</h2>

                    <div class="shipping-options">
                        <!-- Colissimo -->
                        <div class="shipping-card">
                            <label for="shipping_colissimo" class="shipping-label">
                                <div class="shipping-radio">
                                    <input type="radio" name="shipping_method" value="colissimo" id="shipping_colissimo" checked required>
                                    <div class="radio-custom"></div>
                                </div>

                                <div class="shipping-logo">
                                    <img src="{{ asset('img/colissimo-logo.png') }}" alt="Colissimo">
                                </div>

                                <div class="shipping-details">
                                    <h3>Colissimo</h3>
                                    <p>Livraison à domicile en 2-3 jours ouvrés</p>
                                </div>

                                <div class="shipping-price">
                                    5,95 €
                                </div>
                            </label>
                        </div>

                        <!-- Chronopost -->
                        <div class="shipping-card">
                            <label for="shipping_chronopost" class="shipping-label">
                                <div class="shipping-radio">
                                    <input type="radio" name="shipping_method" value="chronopost" id="shipping_chronopost" required>
                                    <div class="radio-custom"></div>
                                </div>

                                <div class="shipping-logo">
                                    <img src="{{ asset('img/chronopost-logo.png') }}" alt="Chronopost">
                                </div>

                                <div class="shipping-details">
                                    <h3>Chronopost</h3>
                                    <p>Livraison express en 24h</p>
                                </div>

                                <div class="shipping-price">
                                    14,90 €
                                </div>
                            </label>
                        </div>

                        <!-- Mondial Relay -->
                        <div class="shipping-card">
                            <label for="shipping_mondial_relay" class="shipping-label">
                                <div class="shipping-radio">
                                    <input type="radio" name="shipping_method" value="mondial_relay" id="shipping_mondial_relay" required>
                                    <div class="radio-custom"></div>
                                </div>

                                <div class="shipping-logo">
                                    <img src="{{ asset('img/mondial-relay-logo.png') }}" alt="Mondial Relay">
                                </div>

                                <div class="shipping-details">
                                    <h3>Mondial Relay</h3>
                                    <p>Point relais - 3-5 jours ouvrés</p>
                                </div>

                                <div class="shipping-price">
                                    4,50 €
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Point relais selector -->
                    <div id="relay-points-container" class="relay-points-container" style="display: none;">
                        <h3>Choisissez votre point relais</h3>
                        <div class="relay-search">
                            <input type="text" id="relay-search-code" name="relay_search_code" placeholder="Code postal">
                            <button type="button" id="search-relay-points">Rechercher</button>
                        </div>
                        <div id="relay-points-list" class="relay-points-list">
                            <!-- Points relais will be loaded here via JavaScript -->
                        </div>
                        <input type="hidden" name="relay_point_id" id="relay_point_id">
                    </div>
                </div>

                <!-- Notes de commande -->
                <div class="order-notes">
                    <h2>Notes de commande</h2>
                    <textarea name="notes" placeholder="Instructions spéciales pour la livraison..."></textarea>
                </div>

                <!-- Totaux -->
                <div class="order-totals">
                    <div class="total-line">
                        <span>Sous-total</span>
                        <span data-subtotal="{{ $cart->total }}">{{ number_format($cart->total, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="total-line shipping-cost">
                        <span>Frais de livraison</span>
                        <span class="js-shipping-cost">5,00 €</span>
                    </div>
                    <div class="total-line grand-total">
                        <span>Total</span>
                        <span class="js-total">{{ number_format($cart->total + 5, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                <div class="checkout-actions">
                    <a href="{{ route('cart') }}" class="btn-back">Retour au panier</a>
                    <button type="submit" class="btn-submit">Procéder au paiement</button>
                </div>
            </div>
        </form>
    </div>
@endsection
