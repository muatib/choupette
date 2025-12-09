@extends('layout.app')

@section('content')
<div class="compte-container">
    <h1>Mon Compte</h1>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <div class="profile-info">
        <div class="info-group">
            <label>Nom</label>
            <p>{{ Auth::user()->name }}</p>
        </div>

        <div class="info-group">
            <label>Email</label>
            <p>{{ Auth::user()->email }}</p>
        </div>
    </div>

    <!-- Section pour les commandes -->
    <div class="orders-section">
        <h2>Mes commandes</h2>
        @if($orders->count() > 0)
            <div class="orders-table-container">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($order->status === 'paid')
                                        <span class="status-badge status-paid">Payée</span>
                                    @elseif($order->status === 'pending')
                                        <span class="status-badge status-pending">En attente</span>
                                    @elseif($order->status === 'pending_transfer')
                                        <span class="status-badge status-pending">En attente de virement</span>
                                    @elseif($order->status === 'pending_paypal')
                                        <span class="status-badge status-pending">En attente PayPal</span>
                                    @else
                                        <span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td>{{ number_format($order->total, 2, ',', ' ') }} €</td>
                                <td>
                                    <a href="{{ route('client.order.details', $order->id) }}" class="view-order-btn">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @else
            <p class="no-orders">Vous n'avez pas encore passé de commande.</p>
        @endif
    </div>

    <!-- Nouvelle section pour les adresses -->
    <div class="addresses-section">
        <h2>Mes adresses</h2>
        @if($addresses->count() > 0)
            @foreach($addresses as $address)
                <div class="address-card{{ $address->is_default ? ' default-address' : '' }}">
                    <div class="address-content" id="address-content-{{ $address->id }}">
                        @if($address->is_default)
                            <span class="default-badge">Adresse par défaut</span>
                        @endif
                        <div class="name-section">
                            <p>{{ $address->firstname }} {{ $address->lastname }}</p>
                        </div>
                        <div class="address-details">
                            <p>{{ $address->address }}</p>
                            @if($address->additional_address)
                                <p>{{ $address->additional_address }}</p>
                            @endif
                            <p>{{ $address->postal_code }} {{ $address->city }}</p>
                            <p>{{ $address->country }}</p>
                        </div>
                        <div class="contact-info">
                            <p class="phone">Tél : {{ $address->phone }}</p>
                            <p class="type">Type : {{ $address->type }}</p>
                        </div>
                        <div class="address-actions">
                            <button type="button" class="edit-btn" onclick="toggleEditForm('{{ $address->id }}')">
                                Modifier
                            </button>
                            @if(!$address->is_default)
                                <form action="{{ route('address.set-default', $address->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="default-btn">Définir par défaut</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <form class="edit-address-form" id="edit-form-{{ $address->id }}"
                          action="{{ route('address.update', $address->id) }}"
                          method="POST"
                          style="display: none;">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstname-{{ $address->id }}">Prénom</label>
                                <input type="text" id="firstname-{{ $address->id }}" name="firstname"
                                       value="{{ $address->firstname }}" required>
                            </div>
                            <div class="form-group">
                                <label for="lastname-{{ $address->id }}">Nom</label>
                                <input type="text" id="lastname-{{ $address->id }}" name="lastname"
                                       value="{{ $address->lastname }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address-{{ $address->id }}">Adresse</label>
                            <input type="text" id="address-{{ $address->id }}" name="address"
                                   value="{{ $address->address }}" required>
                        </div>

                        <div class="form-group">
                            <label for="additional_address-{{ $address->id }}">Complément d'adresse</label>
                            <input type="text" id="additional_address-{{ $address->id }}" name="additional_address"
                                   value="{{ $address->additional_address }}">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="postal_code-{{ $address->id }}">Code postal</label>
                                <input type="text" id="postal_code-{{ $address->id }}" name="postal_code"
                                       value="{{ $address->postal_code }}" required>
                            </div>
                            <div class="form-group">
                                <label for="city-{{ $address->id }}">Ville</label>
                                <input type="text" id="city-{{ $address->id }}" name="city"
                                       value="{{ $address->city }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="country-{{ $address->id }}">Pays</label>
                                <input type="text" id="country-{{ $address->id }}" name="country"
                                       value="{{ $address->country }}" required>
                            </div>
                            <div class="form-group">
                                <label for="phone-{{ $address->id }}">Téléphone</label>
                                <input type="tel" id="phone-{{ $address->id }}" name="phone"
                                       value="{{ $address->phone }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="type-{{ $address->id }}">Type d'adresse</label>
                            <select id="type-{{ $address->id }}" name="type" required>
                                <option value="domicile" {{ $address->type == 'domicile' ? 'selected' : '' }}>Domicile</option>
                                <option value="travail" {{ $address->type == 'travail' ? 'selected' : '' }}>Travail</option>
                                <option value="autre" {{ $address->type == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="submit-btn">Sauvegarder</button>
                            <button type="button" class="cancel-btn" onclick="toggleEditForm('{{ $address->id }}')">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        @else
            <p class="no-address">Aucune adresse enregistrée</p>
        @endif
    </div>

    <!-- Nouvelle section pour le changement de mot de passe -->
    <div class="password-section">
        <h2>Changer mon mot de passe</h2>
        <form method="POST" action="{{ route('password.update.client') }}" class="password-form">
            @csrf
            <div class="form-group">
                <label for="current_password">Mot de passe actuel</label>
                <div class="password-field">
                    <input type="password" id="current_password" name="current_password" required>
                    <button type="button" class="toggle-password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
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

            <div class="form-group">
                <label for="password_confirmation">Confirmez le nouveau mot de passe</label>
                <div class="password-field">
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                    <button type="button" class="toggle-password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-btn">Modifier le mot de passe</button>
        </form>
    </div>
</div>

@endsection
