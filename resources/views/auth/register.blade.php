@extends('layout.app')

@section('content')
<div class="register-container">
    <h1>Inscription</h1>

    <form method="POST" action="{{ route('register') }}" class="register-form">
        @csrf

        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <div class="password-field">
                <input type="password" id="password" name="password" required>
                <button type="button" class="toggle-password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
            <div class="password-requirements">
                Le mot de passe doit contenir au moins :
                <ul>
                    <li id="length-check">
                        <i class="fa-regular fa-circle-check check-icon"></i>
                        <span>12 caractères</span>
                    </li>
                    <li id="uppercase-check">
                        <i class="fa-regular fa-circle-check check-icon"></i>
                        <span>Une lettre majuscule</span>
                    </li>
                    <li id="lowercase-check">
                        <i class="fa-regular fa-circle-check check-icon"></i>
                        <span>Une lettre minuscule</span>
                    </li>
                    <li id="number-check">
                        <i class="fa-regular fa-circle-check check-icon"></i>
                        <span>Un chiffre</span>
                    </li>
                    <li id="special-check">
                        <i class="fa-regular fa-circle-check check-icon"></i>
                        <span>Un caractère spécial</span>
                    </li>
                </ul>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <div class="password-field">
                <input type="password" id="password_confirmation" name="password_confirmation" required>
                <button type="button" class="toggle-password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">S'inscrire</button>
            <a href="{{ route('login') }}" class="login-link">Déjà un compte ? Se connecter</a>
        </div>
    </form>
</div>
@endsection
