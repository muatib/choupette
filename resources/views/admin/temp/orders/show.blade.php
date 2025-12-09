@extends('layout.app')

@section('title', 'Détails de la commande #' . $order->id)

@section('content')
    <div class="admin-temp" style="padding: 20px; margin-top: 150px;">
        <div style="max-width: 1200px; margin: 0 auto; background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Détails de la commande #{{ $order->id }}</h2>
                <a href="{{ route('admin.temp.orders.index') }}" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none;">
                    Retour aux commandes
                </a>
            </div>

            <!-- Message de succès/erreur -->
            @if (session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Statut et actions rapides -->
            <div style="background-color: #fff; padding: 20px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div>
                        <h3 style="margin-top: 0; margin-bottom: 5px;">Statut actuel</h3>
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
                                'pending_transfer' => 'Attente de virement',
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

                        <span style="display: inline-block; padding: 6px 12px; background-color: {{ $statusColor }}; color: white; border-radius: 4px; font-size: 0.9rem; font-weight: bold;">
                            {{ $statusLabel }}
                        </span>

                        <p style="margin-top: 10px; color: #6c757d;">
                            Commande créée le {{ $order->created_at->format('d/m/Y à H:i') }}
                            @if($order->paid_at)
                                <br>Payée le {{ $order->paid_at->format('d/m/Y à H:i') }}
                            @endif
                            @if($order->shipped_at)
                                <br>Expédiée le {{ $order->shipped_at->format('d/m/Y à H:i') }}
                            @endif
                            @if($order->delivered_at)
                                <br>Livrée le {{ $order->delivered_at->format('d/m/Y à H:i') }}
                            @endif
                            @if($order->cancelled_at)
    <br>Annulée le
    @if(is_string($order->cancelled_at))
        {{ $order->cancelled_at }}
    @else
        {{ $order->cancelled_at->format('d/m/Y à H:i') }}
    @endif
@endif
                        </p>
                    </div>

                    <div>
                        <form action="{{ route('admin.temp.orders.update-status', $order->id) }}" method="POST" class="status-form" style="display: flex; gap: 10px; align-items: center;">
                            @csrf
                            @method('PUT')
                            <select name="status" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="pending_transfer" {{ $order->status == 'pending_transfer' ? 'selected' : '' }}>Attente de virement</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Payée</option>
                                <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>En préparation</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                <option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>Remboursée</option>
                            </select>
                            <button type="submit" style="background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                                Mettre à jour
                            </button>
                        </form>
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                    @if(in_array($order->status, ['paid', 'preparing']))
                        <button type="button" onclick="showTrackingForm()" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fas fa-shipping-fast"></i> Expédier la commande
                        </button>
                    @endif

                    @if(!in_array($order->status, ['cancelled', 'refunded']))
                        <button type="button" onclick="showCancelForm()" style="background: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fas fa-ban"></i> Annuler la commande
                        </button>
                    @endif

                    <a href="{{ route('admin.temp.orders.download-invoice', $order->id) }}" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none;">
                        <i class="fas fa-file-pdf"></i> Télécharger la facture
                    </a>
                </div>
            </div>

            <!-- Informations client et livraison -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <!-- Informations client -->
                <div style="background-color: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; margin-bottom: 15px;">Informations client</h3>

                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d; width: 40%;">Nom</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->client->firstname ?? '' }} {{ $order->client->lastname ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Email</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->client->email ?? 'Non disponible' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Téléphone</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->client->phone ?? 'Non disponible' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Client depuis</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ isset($order->client->created_at) ? $order->client->created_at->format('d/m/Y') : 'Non disponible' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Nombre de commandes</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ isset($order->client) ? $order->client->orders()->count() : '0' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Détails de livraison -->
                <div style="background-color: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; margin-bottom: 15px;">Détails de livraison</h3>

                    <table style="width: 100%; margin-bottom: 15px;">
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d; width: 40%;">Méthode</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->shipping_provider }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Frais de port</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</td>
                        </tr>
                        @if($order->tracking_number)
                            <tr>
                                <td style="padding: 5px 0; color: #6c757d;">Numéro de suivi</td>
                                <td style="padding: 5px 0; font-weight: 500;">{{ $order->tracking_number }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px 0; color: #6c757d;">Transporteur</td>
                                <td style="padding: 5px 0; font-weight: 500;">{{ $order->tracking_carrier }}</td>
                            </tr>
                        @endif
                    </table>

                    @if($order->shippingAddress)
                        <div style="margin-top: 15px;">
                            <h4 style="margin-top: 0; margin-bottom: 10px;">Adresse de livraison</h4>
                            <div style="padding: 10px; background-color: #f8f9fa; border-radius: 4px;">
                                <p style="margin: 0 0 5px 0;">
                                    <strong>{{ $order->shippingAddress->firstname }} {{ $order->shippingAddress->lastname }}</strong>
                                </p>
                                <p style="margin: 0 0 5px 0;">{{ $order->shippingAddress->address }}</p>
                                @if($order->shippingAddress->additional_address)
                                    <p style="margin: 0 0 5px 0;">{{ $order->shippingAddress->additional_address }}</p>
                                @endif
                                <p style="margin: 0 0 5px 0;">
                                    {{ $order->shippingAddress->postal_code }} {{ $order->shippingAddress->city }}
                                </p>
                                <p style="margin: 0;">{{ $order->shippingAddress->country }}</p>
                            </div>
                        </div>
                    @endif

                    @if($order->notes)
                        <div style="margin-top: 15px;">
                            <h4 style="margin-top: 0; margin-bottom: 10px;">Notes client</h4>
                            <div style="padding: 10px; background-color: #f8f9fa; border-radius: 4px;">
                                <p style="margin: 0;">{{ $order->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Liste des articles commandés -->
            <div style="background-color: #fff; padding: 20px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin-top: 0; margin-bottom: 15px;">Produits commandés</h3>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Produit</th>
                                <th style="text-align: center; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Modèle</th>
                                <th style="text-align: center; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Prix unitaire</th>
                                <th style="text-align: center; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Quantité</th>
                                <th style="text-align: right; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                        {{ $item->product_name }}
                                        @if($item->product_id)
                                            <br>
                                            <span style="font-size: 0.85em; color: #6c757d;">ID: {{ $item->product_id }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center; padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                        @php
                                            $modelName = $item->model_name;
                                            if ($modelName === 'modele1') {
                                                echo 'Modèle 1';
                                            } elseif ($modelName) {
                                                echo 'Modèle ' . substr($modelName, -1);
                                            } else {
                                                echo '-';
                                            }
                                        @endphp
                                    </td>
                                    <td style="text-align: center; padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                        {{ number_format($item->price, 2, ',', ' ') }} €
                                    </td>
                                    <td style="text-align: center; padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                        {{ $item->quantity }}
                                    </td>
                                    <td style="text-align: right; padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                        {{ number_format($item->subtotal, 2, ',', ' ') }} €
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 12px 10px; font-weight: bold;">Sous-total</td>
                                <td style="text-align: right; padding: 12px 10px;">{{ number_format($order->subtotal, 2, ',', ' ') }} €</td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 12px 10px; font-weight: bold;">Frais de livraison</td>
                                <td style="text-align: right; padding: 12px 10px;">{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</td>
                            </tr>
                            <tr>
                                <td colspan="4" style="text-align: right; padding: 12px 10px; font-weight: bold; font-size: 1.1em;">Total</td>
                                <td style="text-align: right; padding: 12px 10px; font-weight: bold; font-size: 1.1em;">{{ number_format($order->total, 2, ',', ' ') }} €</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Informations de paiement -->
            <div style="background-color: #fff; padding: 20px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin-top: 0; margin-bottom: 15px;">Informations de paiement</h3>

                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 5px 0; color: #6c757d; width: 40%;">Méthode de paiement</td>
                        <td style="padding: 5px 0; font-weight: 500;">
                            @php
                                $methodLabels = [
                                    'card' => 'Carte bancaire',
                                    'paypal' => 'PayPal',
                                    'bank-transfer' => 'Virement bancaire'
                                ];

                                $paymentMethod = $methodLabels[$order->payment_method] ?? $order->payment_method;
                            @endphp
                            {{ $paymentMethod }}
                        </td>
                    </tr>
                    @if($order->payment_id)
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">ID de transaction</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->payment_id }}</td>
                        </tr>
                    @endif
                    @if($order->paid_at)
                        <tr>
                            <td style="padding: 5px 0; color: #6c757d;">Date de paiement</td>
                            <td style="padding: 5px 0; font-weight: 500;">{{ $order->paid_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                    @endif
                </table>

                @if($order->billingAddress)
                    <div style="margin-top: 15px;">
                        <h4 style="margin-top: 0; margin-bottom: 10px;">Adresse de facturation</h4>
                        <div style="padding: 10px; background-color: #f8f9fa; border-radius: 4px;">
                            <p style="margin: 0 0 5px 0;">
                                <strong>{{ $order->billingAddress->firstname }} {{ $order->billingAddress->lastname }}</strong>
                            </p>
                            <p style="margin: 0 0 5px 0;">{{ $order->billingAddress->address }}</p>
                            @if($order->billingAddress->additional_address)
                                <p style="margin: 0 0 5px 0;">{{ $order->billingAddress->additional_address }}</p>
                            @endif
                            <p style="margin: 0 0 5px 0;">
                                {{ $order->billingAddress->postal_code }} {{ $order->billingAddress->city }}
                            </p>
                            <p style="margin: 0;">{{ $order->billingAddress->country }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Historique des statuts -->
            <div style="background-color: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin-top: 0; margin-bottom: 15px;">Historique</h3>

                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="padding-left: 20px; position: relative; margin-bottom: 10px;">
                        <span style="width: 10px; height: 10px; background-color: #28a745; border-radius: 50%; position: absolute; left: 0; top: 6px;"></span>
                        <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong> - Commande créée
                    </li>

                    @if($order->paid_at)
                        <li style="padding-left: 20px; position: relative; margin-bottom: 10px;">
                            <span style="width: 10px; height: 10px; background-color: #28a745; border-radius: 50%; position: absolute; left: 0; top: 6px;"></span>
                            <strong>{{ $order->paid_at->format('d/m/Y H:i') }}</strong> - Paiement reçu
                        </li>
                    @endif

                    @if($order->shipped_at)
                        <li style="padding-left: 20px; position: relative; margin-bottom: 10px;">
                            <span style="width: 10px; height: 10px; background-color: #007bff; border-radius: 50%; position: absolute; left: 0; top: 6px;"></span>
                            <strong>{{ $order->shipped_at->format('d/m/Y H:i') }}</strong> - Commande expédiée
                            @if($order->tracking_number)
                                (Suivi: {{ $order->tracking_number }})
                            @endif
                        </li>
                    @endif

                    @if($order->delivered_at)
                        <li style="padding-left: 20px; position: relative; margin-bottom: 10px;">
                            <span style="width: 10px; height: 10px; background-color: #20c997; border-radius: 50%; position: absolute; left: 0; top: 6px;"></span>
                            <strong>{{ $order->delivered_at->format('d/m/Y H:i') }}</strong> - Commande livrée
                        </li>
                    @endif

                    @if($order->cancelled_at)
    <li style="padding-left: 20px; position: relative; margin-bottom: 10px;">
        <span style="width: 10px; height: 10px; background-color: #dc3545; border-radius: 50%; position: absolute; left: 0; top: 6px;"></span>
        <strong>
            @if(is_string($order->cancelled_at))
                {{ $order->cancelled_at }}
            @else
                {{ $order->cancelled_at->format('d/m/Y H:i') }}
            @endif
        </strong> - Commande annulée
        @if($order->cancel_reason)
            <br><em style="color: #6c757d; margin-left: 20px;">Raison: {{ $order->cancel_reason }}</em>
        @endif
    </li>
@endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal pour l'ajout de numéro de suivi -->
    <div id="tracking-modal" style="display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 50%; border-radius: 8px; max-width: 500px;">
            <h3 style="margin-top: 0;">Ajouter un numéro de suivi</h3>
            <form action="{{ route('admin.temp.orders.add-tracking', $order->id) }}" method="POST">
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
            <form action="{{ route('admin.temp.orders.cancel', $order->id) }}" method="POST">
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
        function showTrackingForm() {
            document.getElementById('tracking-modal').style.display = 'block';
        }

        function closeTrackingModal() {
            document.getElementById('tracking-modal').style.display = 'none';
        }

        function showCancelForm() {
            document.getElementById('cancel-modal').style.display = 'block';
        }

        function closeCancelModal() {
            document.getElementById('cancel-modal').style.display = 'none';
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
