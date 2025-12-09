@extends('layout.app')

@section('title', 'Ajouter une adresse')

@section('content')
<div class="address-form-container">
    <h1 class="page-title">Ajouter une adresse</h1>

    <form action="{{ route('addresses.store') }}" method="POST" class="address-form">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="type">Type d'adresse</label>
                <select id="type" name="type" required class="form-select">
                    <option value="shipping" {{ old('type') == 'shipping' ? 'selected' : '' }}>Livraison</option>
                    <option value="billing" {{ old('type') == 'billing' ? 'selected' : '' }}>Facturation</option>
                </select>
                @error('type')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" pattern="[0-9+\s-()]*">
                @error('phone')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="firstname">Prénom</label>
                <input type="text" id="firstname" name="firstname" value="{{ old('firstname') }}" required>
                @error('firstname')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lastname">Nom</label>
                <input type="text" id="lastname" name="lastname" value="{{ old('lastname') }}" required>
                @error('lastname')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address">Adresse</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" required>
                @error('address')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="additional_address">Complément d'adresse (optionnel)</label>
                <input type="text" id="additional_address" name="additional_address" value="{{ old('additional_address') }}">
                @error('additional_address')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="postal_code">Code postal</label>
                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>
                @error('postal_code')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="city">Ville</label>
                <input type="text" id="city" name="city" value="{{ old('city') }}" required>
                @error('city')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="country">Pays</label>
                <input type="text" id="country" name="country" value="{{ old('country', 'France') }}" required>
                @error('country')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
                    Définir comme adresse par défaut
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('addresses.index') }}" class="btn-secondary">Annuler</a>
            <button type="submit" class="btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
