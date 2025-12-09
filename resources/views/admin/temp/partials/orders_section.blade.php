<div class="admin-sections" style="margin-top: 40px;">
    <h2 style="margin-bottom: 20px;">Commandes</h2>

    <!-- Statistiques rapides -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
        <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">En attente de traitement</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ \App\Models\Order::whereIn('status', ['pending', 'pending_transfer', 'paid'])->count() }}</p>
        </div>

        <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">À expédier</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ \App\Models\Order::where('status', 'preparing')->count() }}</p>
        </div>

        <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">Commandes aujourd'hui</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</p>
        </div>

        <div style="background-color: #fff; padding: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; font-size: 1rem; color: #6c757d;">CA du mois</h3>
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0;">
                {{ number_format(\App\Models\Order::whereMonth('created_at', now()->month)->whereIn('status', ['paid', 'preparing', 'shipped', 'delivered'])->sum('total'), 2, ',', ' ') }} €
            </p>
        </div>
    </div>

    <!-- Commandes récentes -->
    <div style="background-color: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0;">Commandes récentes</h3>
            <a href="{{ route('admin.temp.orders.index') }}" style="background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none;">
                Voir toutes les commandes
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">ID</th>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Date</th>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Client</th>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Montant</th>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Statut</th>
                        <th style="text-align: left; padding: 12px 10px; background-color: #f1f1f1; border-bottom: 2px solid #dee2e6;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $recentOrders = \App\Models\Order::with('client')->latest()->take(5)->get();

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
                    @endphp

                    @forelse($recentOrders as $order)
                        <tr>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">#{{ $order->id }}</td>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                {{ $order->client->firstname ?? '' }} {{ $order->client->lastname ?? '' }}
                            </td>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">{{ number_format($order->total, 2, ',', ' ') }} €</td>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                @php
                                    $statusColor = $statusColors[$order->status] ?? '#6c757d';
                                    $statusLabel = $statusLabels[$order->status] ?? $order->status;
                                @endphp

                                <span style="display: inline-block; padding: 4px 8px; background-color: {{ $statusColor }}; color: white; border-radius: 4px; font-size: 0.75rem;">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td style="padding: 12px 10px; border-bottom: 1px solid #dee2e6;">
                                <a href="{{ route('admin.temp.orders.show', $order->id) }}" style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; text-decoration: none; display: inline-block; font-size: 0.85em;">
                                    Détails
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; border-bottom: 1px solid #dee2e6;">
                                Aucune commande récente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
