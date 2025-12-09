@extends('layout.app')

@section('title', 'Mes adresses')

@section('content')
<div class="addresses-container">
    <div class="page-header">
        <h1>Mes adresses</h1>
        <a href="{{ route('addresses.create') }}" class="btn-primary">Ajouter une adresse</a>
    </div>

    @if($addresses->isEmpty())
        <div class="empty-state">
            <p>Vous n'avez pas encore enregistré d'adresse.</p>
            <a href="{{ route('addresses.create') }}" class="btn-primary">Ajouter ma première adresse</a>
        </div>
    @else
        <div class="addresses-grid">
            @foreach($addresses as $address)
                <div class="address-card {{ $address->is_default ? 'is-default' : '' }}">
                    @if($address->is_default)
                        <div class="default-badge">Adresse par défaut</div>
                    @endif

                    <div class="address-content">
                        <strong>{{ $address->firstname }} {{ $address->lastname }}</strong><br>
                        {{ $address->address }}<br>
                        @if($address->additional_address)
                            {{ $address->additional_address }}<br>
                        @endif
                        {{ $address->postal_code }} {{ $address->city }}<br>
                        {{ $address->country }}
                    </div>

                    <div class="address-actions">
                        <a href="{{ route('addresses.edit', $address) }}" class="btn-edit">Modifier</a>
                        <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette adresse ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
