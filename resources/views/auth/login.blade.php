@extends('layout.app')

@section('content')
    <div class="login-container">
        <h1>Connexion</h1>

        <form method="POST" action="{{ session('two_factor_challenge') ? route('two-factor.verify') : route('login') }}"
            class="login-form">
            @csrf

            @if (!session('two_factor_challenge'))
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
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            @else
                <div class="form-group">
                    <label for="code">Code de vérification</label>
                    <input type="text" id="code" name="code" required>
                    @error('code')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    {{-- Pour la démonstration, affichez le code généré --}}
                    @if (session('two_factor_code'))
                        <p>Code de vérification : {{ session('two_factor_code') }}</p>
                    @endif
                </div>
            @endif

            <div class="form-actions">
                <button type="submit" class="submit-btn">
                    {{ session('two_factor_challenge') ? 'Vérifier' : 'Se connecter' }}
                </button>
                <a href="{{ route('register') }}" class="register-link">Pas de compte ? Créez-en un</a>
            </div>
            <div class="form-group">
                <a href="{{ route('password.request') }}" class="forgot-password-link">
                    Mot de passe oublié ?
                </a>
            </div>
        </form>
    </div>
@endsection
