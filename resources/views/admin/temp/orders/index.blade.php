@extends('layout.app')

@section('title', 'Gestion des commandes')

@section('content')
    <div class="admin-temp" style="padding: 20px; margin-top: 150px;">
        <div style="max-width: 1200px; margin: 0 auto; background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <h2 style="margin-bottom: 20px;">Gestion des commandes</h2>

            <!-- Filtres -->
            <div style="background-color: #fff; padding: 15px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <form action="{{ route('admin.temp.orders.filter') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: center;">
                    <div>
                        <label for="status" style="display: block; margin-bottom: 5px;">Statut</label>
                        <select name="status" id="status" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                            <option value="all">Tous les statuts</option>
                            <option value="pending">En attente</option>
                            <option value="pending_transfer">Attente de virement</option>
                            <option value="paid">Payée</option>
                            <option value="preparing">En préparation</option>
                            <option value="shipped">Expédiée</option>
                            <option value="delivered">Livrée</option>
                            <option value="cancelled">Annulée</option>
                            <option value="refunded">Remboursée</option>
                        </select>
                    </div>

                    <div>
                        <label for="period" style="display: block; margin-bottom: 5px;">Période</label>
                        <select name="period" id="period" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                            <option value="all">Toutes les périodes</option>
                            <option value="today">Aujourd'hui</option>
                            <option value="week">Cette semaine</option>
                            <option value="month">Ce mois</option>
                        </select>
                    </div>

                    <div>
                        <label for="search" style="display: block; margin-bottom: 5px;">Recherche</label>
                        <input type="text" name="search" id="search" placeholder="ID, email ou nom du client"
                            style="padding: 8px; border-radius: 4px; border: 1px solid #ddd; width: 250px;">
                    </div>

                    <div style="align-self: flex-end;">
                        <button type="submit" style="background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                            Filtrer
                        </button>
                        <a href="{{ route('admin.temp.orders.index') }}" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none; display: inline-block; margin-left: 5px;">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Statistiques -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
                <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">Total des commandes</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ $orders->count() }}</p>
                </div>

                <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">En attente de traitement</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ $orders->whereIn('status', ['pending', 'pending_transfer', 'paid'])->count() }}</p>
                </div>

                <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">À expédier</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ $orders->where('status', 'preparing')->count() }}</p>
                </div>

                <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">Chiffre d'affaires</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">
                        {{ number_format($orders->whereIn('status', ['paid', 'preparing', 'shipped', 'delivered'])->sum('total'), 2, ',', ' ') }} €
                    </p>
                </div>
            </div>

            <!-- Liste des commandes -->
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">ID</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Date</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Client</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Montant</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Statut</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Paiement</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Livraison</th>
                            <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr style="background-color: #fff;">
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    #{{ $order->id }}
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    {{ $order->client->firstname ?? '' }} {{ $order->client->lastname ?? '' }}
                                    <br>
                                    <span style="font-size: 0.85em; color: #6c757d;">{{ $order->client->email ?? 'Email non disponible' }}</span>
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    {{ number_format($order->total, 2, ',', ' ') }} €
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    @php
                                        $statusColors = [
                                            'pending' => '#ffc107',
                                            'pending_transfer' => '#17a2b8',
                                            'paid' => '#28a745',
                                            'preparing' => '#fd7e14',
                                            'shipped' => '#007bff',
                                            'delivered' => '#20c997',
                                            'cancelled' => '#dc3545',
                                            'refunded' => '#6c757d'
                                        ];

                                        $statusLabels = [
                                            'pending' => 'En attente',
                                            'pending_transfer' => 'Attente virement',
                                            'paid' => 'Payée',
                                            'preparing' => 'En préparation',
                                            'shipped' => 'Expédiée',
                                            'delivered' => 'Livrée',
                                            'cancelled' => 'Annulée',
                                            'refunded' => 'Remboursée'
                                        ];

                                        $statusColor = $statusColors[$order->status] ?? '#6c757d';
                                        $statusLabel = $statusLabels[$order->status] ?? $order->status;
                                    @endphp

                                    <span style="display: inline-block; padding: 4px 8px; background-color: {{ $statusColor }}; color: white; border-radius: 4px; font-size: 0.75rem;">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    @php
                                        $methodLabels = [
                                            'card' => 'Carte bancaire',
                                            'paypal' => 'PayPal',
                                            'bank-transfer' => 'Virement'
                                        ];

                                        $paymentMethod = $methodLabels[$order->payment_method] ?? $order->payment_method;
                                    @endphp

                                    {{ $paymentMethod }}
                                    @if($order->paid_at)
                                        <br>
                                        <span style="font-size: 0.85em; color: #28a745;">Payé le {{ $order->paid_at->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    {{ $order->shipping_provider ?? 'Non défini' }}
                                    @if($order->tracking_number)
                                        <br>
                                        <span style="font-size: 0.85em;">Suivi: {{ $order->tracking_number }}</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                    <a href="{{ route('admin.temp.orders.show', $order->id) }}" style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 5px; font-size: 0.85em;">
                                        Détails
                                    </a>

                                    @if(in_array($order->status, ['paid', 'preparing']))
                                        <form action="{{ route('admin.temp.orders.update-status', $order->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="shipped">
                                            <button type="button" onclick="showTrackingForm({{ $order->id }})" style="background: #28a745; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85em;">
                                                Expédier
                                            </button>
                                        </form>
                                    @endif

                                    @if($order->status === 'pending_transfer')
                                        <form action="{{ route('admin.temp.orders.update-status', $order->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit" style="background: #17a2b8; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85em;">
                                                Marquer payée
                                            </button>
                                        </form>
                                    @endif

                                    @if(!in_array($order->status, ['cancelled', 'refunded', 'delivered']))
                                        <button type="button" onclick="showCancelForm({{ $order->id }})" style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; margin-top: 5px; font-size: 0.85em;">
                                            Annuler
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 20px; border-bottom: 1px solid #dee2e6;">
                                    Aucune commande trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal pour l'ajout de numéro de suivi -->
    <div id="tracking-modal" style="display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 50%; border-radius: 8px; max-width: 500px;">
            <h3 style="margin-top: 0;">Ajouter un numéro de suivi</h3>
            <form id="tracking-form" action="" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 15px;">
                    <label for="carrier" style="display: block; margin-bottom: 5px;">Transporteur</label>
                    <select name="carrier" id="carrier" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                        <option value="Colissimo">Colissimo</option>
                        <option value="Chronopost">Chronopost</option>
                        <option value="Mondial Relay">Mondial Relay</option>
                        <option value="DPD">DPD</option>
                        <option value="UPS">UPS</option>
                    </select>
                </div>
                <div style="margin-bottom: 15px;">
                    <label for="tracking_number" style="display: block; margin-bottom: 5px;">Numéro de suivi</label>
                    <input type="text" name="tracking_number" id="tracking_number" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeTrackingModal()" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                        Annuler
                    </button>
                    <button type="submit" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                        Confirmer et expédier
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal pour l'annulation de commande -->
    <div id="cancel-modal" style="display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 50%; border-radius: 8px; max-width: 500px;">
            <h3 style="margin-top: 0;">Annuler la commande</h3>
            <p>Voulez-vous vraiment annuler cette commande ? Cette action remettra les produits en stock.</p>
            <form id="cancel-form" action="" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 15px;">
                    <label for="cancel_reason" style="display: block; margin-bottom: 5px;">Raison de l'annulation (optionnel)</label>
                    <textarea name="cancel_reason" id="cancel_reason" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ddd; height: 100px;"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeCancelModal()" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                        Fermer
                    </button>
                    <button type="submit" style="background: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                        Confirmer l'annulation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTrackingForm(orderId) {
            const modal = document.getElementById('tracking-modal');
            const form = document.getElementById('tracking-form');
            form.action = `{{ url('admin/temp/orders') }}/${orderId}/tracking`;
            modal.style.display = 'block';
        }

        function closeTrackingModal() {
            const modal = document.getElementById('tracking-modal');
            modal.style.display = 'none';
        }

        function showCancelForm(orderId) {
            const modal = document.getElementById('cancel-modal');
            const form = document.getElementById('cancel-form');
            form.action = `{{ url('admin/temp/orders') }}/${orderId}/cancel`;
            modal.style.display = 'block';
        }

        function closeCancelModal() {
            const modal = document.getElementById('cancel-modal');
            modal.style.display = 'none';
        }

        // Fermer les modals si on clique en dehors
        window.onclick = function(event) {
            const trackingModal = document.getElementById('tracking-modal');
            const cancelModal = document.getElementById('cancel-modal');

            if (event.target == trackingModal) {
                trackingModal.style.display = 'none';
            }

            if (event.target == cancelModal) {
                cancelModal.style.display = 'none';
            }
        }
    </script>
@endsection
