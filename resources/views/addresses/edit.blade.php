@extends('layout.app')

@section('title', 'Modifier l\'adresse')

@section('content')
<div class="address-form-container">
    <h1 class="page-title">Modifier l'adresse</h1>

    <form action="{{ route('addresses.update', $address) }}" method="POST" class="address-form">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="firstname">Prénom</label>
                <input type="text" id="firstname" name="firstname" value="{{ old('firstname', $address->firstname) }}" required>
                @error('firstname')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lastname">Nom</label>
                <input type="text" id="lastname" name="lastname" value="{{ old('lastname', $address->lastname) }}" required>
                @error('lastname')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address">Adresse</label>
                <input type="text" id="address" name="address" value="{{ old('address', $address->address) }}" required>
                @error('address')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="additional_address">Complément d'adresse (optionnel)</label>
                <input type="text" id="additional_address" name="additional_address" value="{{ old('additional_address', $address->additional_address) }}">
                @error('additional_address')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="postal_code">Code postal</label>
                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" required>
                @error('postal_code')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="city">Ville</label>
                <input type="text" id="city" name="city" value="{{ old('city', $address->city) }}" required>
                @error('city')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="country">Pays</label>
                <input type="text" id="country" name="country" value="{{ old('country', $address->country) }}" required>
                @error('country')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_default" value="1" {{ old('is_default', $address->is_default) ? 'checked' : '' }}>
                    Définir comme adresse par défaut
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('addresses.index') }}" class="btn-secondary">Annuler</a>
            <button type="submit" class="btn-primary">Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection
