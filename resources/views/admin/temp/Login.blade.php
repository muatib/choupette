@extends('layout.app')

@section('title', 'Login Administration')

@section('content')
<div style="height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; width: 100%; max-width: 400px;">
        <h2 style="margin-bottom: 20px; text-align: center;">Administration</h2>

        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" style="display: grid; gap: 15px;">
            @csrf
            <div>
                <label>Identifiant</label>
                <input type="text" name="username" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Mot de passe</label>
                <input type="password" name="password" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer;">
                Se connecter
            </button>
        </form>
    </div>
</div>
@endsection
