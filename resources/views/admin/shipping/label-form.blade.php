@extends('layout.admin')

@section('title', 'Génération d\'étiquette')

@section('content')
<div class="container">
    <h1>Génération d'étiquette - Commande #{{ $order->id }}</h1>

    <div class="card mb-4">
        <div class="card-header">
            Informations de livraison
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Client</h5>
                    <p>{{ $order->client->name }}<br>
                    {{ $order->client->email }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Transporteur</h5>
                    <p>{{ $order->shipping_provider }} - {{ $order->shipping_method }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <h5>Adresse de livraison</h5>
                    <p>
                        {{ $order->shippingAddress->firstname }} {{ $order->shippingAddress->lastname }}<br>
                        {{ $order->shippingAddress->address }}<br>
                        @if($order->shippingAddress->additional_address)
                            {{ $order->shippingAddress->additional_address }}<br>
                        @endif
                        {{ $order->shippingAddress->postal_code }} {{ $order->shippingAddress->city }}<br>
                        {{ $order->shippingAddress->country }}
                    </p>
                </div>
                <div class="col-md-6">
                    @if($order->shipping_provider === 'Mondial Relay')
                        <h5>Point Relais</h5>
                        @php
                            $shippingDetails = json_decode($order->shipping_details, true) ?? [];
                            $relayPointId = $shippingDetails['relay_point_id'] ?? 'Non spécifié';
                        @endphp
                        <p>ID du point relais : {{ $relayPointId }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Générer l'étiquette
        </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.label.generate', $order) }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="weight">Poids du colis (kg) *</label>
                    <input type="number" step="0.1" min="0.1" max="30" class="form-control @error('weight') is-invalid @enderror"
                           id="weight" name="weight" value="{{ old('weight', 1) }}" required>
                    @error('weight')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="shipping_notes">Notes pour l'expédition</label>
                    <textarea class="form-control @error('shipping_notes') is-invalid @enderror"
                              id="shipping_notes" name="shipping_notes" rows="3">{{ old('shipping_notes') }}</textarea>
                    @error('shipping_notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Cette action va générer une étiquette d'expédition pour {{ $order->shipping_provider }}
                    et mettre à jour le statut de la commande.
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Générer l'étiquette</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
