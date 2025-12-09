@extends('layout.app')

@section('content')
<div class="login-container">
    <h1>Mot de passe oublié</h1>

    @if (session('temp_password'))
        <div class="alert alert-success">
            <p>Votre nouveau mot de passe temporaire est : <strong>{{ session('temp_password') }}</strong></p>
            <p>Veuillez le noter et l'utiliser pour vous connecter. Vous pourrez le changer une fois connecté.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.reset') }}" class="login-form">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">
                Réinitialiser le mot de passe
            </button>
            <a href="{{ route('login') }}" class="register-link">Retour à la connexion</a>
        </div>
    </form>
</div>
@endsection
