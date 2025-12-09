<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour de votre commande</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 0 0 5px 5px;
            border: 1px solid #f8f9fa;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            color: white;
            border-radius: 4px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; }
        .status-pending_transfer { background-color: #17a2b8; }
        .status-paid { background-color: #28a745; }
        .status-preparing { background-color: #fd7e14; }
        .status-shipped { background-color: #007bff; }
        .status-delivered { background-color: #20c997; }
        .status-cancelled { background-color: #dc3545; }
        .status-refunded { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Mise à jour de votre commande</h1>
        </div>

        <div class="content">
            <p>Bonjour {{ $order->client->firstname ?? 'cher client' }},</p>

            <p>Le statut de votre commande <strong>#{{ $order->id }}</strong> a été mis à jour.</p>

            @php
                $statusLabels = [
                    'pending' => 'En attente',
                    'pending_transfer' => 'En attente de virement',
                    'paid' => 'Payée',
                    'preparing' => 'En préparation',
                    'shipped' => 'Expédiée',
                    'delivered' => 'Livrée',
                    'cancelled' => 'Annulée',
                    'refunded' => 'Remboursée'
                ];

                $statusLabel = $statusLabels[$order->status] ?? $order->status;
            @endphp

            <p>Statut actuel: <span class="status status-{{ $order->status }}">{{ $statusLabel }}</span></p>

            @if($order->status == 'paid')
                <p>Nous avons bien reçu votre paiement et allons préparer votre commande dans les plus brefs délais.</p>
            @elseif($order->status == 'preparing')
                <p>Votre commande est actuellement en cours de préparation dans nos entrepôts.</p>
            @elseif($order->status == 'shipped')
                <p>Votre commande a été expédiée!</p>
                @if($order->tracking_number)
                    <p>
                        <strong>Transporteur:</strong> {{ $order->tracking_carrier }}<br>
                        <strong>Numéro de suivi:</strong> {{ $order->tracking_number }}<br>
                        <strong>Date d'expédition:</strong> {{ $order->shipped_at->format('d/m/Y') }}
                    </p>
                @endif
            @elseif($order->status == 'delivered')
                <p>Votre commande a été livrée avec succès! Nous espérons que vous êtes satisfait(e) de votre achat.</p>
            @elseif($order->status == 'cancelled')
                <p>Votre commande a été annulée.</p>
                @if($order->cancel_reason)
                    <p><strong>Raison de l'annulation:</strong> {{ $order->cancel_reason }}</p>
                @endif
                <p>Si vous avez effectué un paiement, un remboursement sera traité dans les plus brefs délais.</p>
            @elseif($order->status == 'refunded')
                <p>Un remboursement a été effectué pour votre commande.</p>
            @endif

            <a href="{{ route('compte.orders.show', $order->id) }}" class="btn">Voir le détail de ma commande</a>
        </div>

        <div class="footer">
            <p>Si vous avez des questions concernant votre commande, n'hésitez pas à nous contacter.</p>
            <p>&copy; {{ date('Y') }} VotreBoutique. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
