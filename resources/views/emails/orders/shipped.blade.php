<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre commande a été expédiée</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Votre commande est en route !</h1>
        </div>

        <div class="content">
            <p>Bonjour {{ $order->client->firstname ?? 'cher client' }},</p>

            <p>Bonne nouvelle ! Votre commande <strong>#{{ $order->id }}</strong> a été expédiée et est en route vers vous.</p>

            <h3>Détails de l'expédition</h3>
            <p>
                <strong>Transporteur:</strong> {{ $order->tracking_carrier }}<br>
                <strong>Numéro de suivi:</strong> {{ $order->tracking_number }}<br>
                <strong>Date d'expédition:</strong> {{ $order->shipped_at->format('d/m/Y') }}
            </p>

            @if($order->shipping_provider == 'Colissimo')
                <p>Vous pouvez suivre votre colis sur le site de <a href="https://www.laposte.fr/outils/suivre-vos-envois?code={{ $order->tracking_number }}">Colissimo</a>.</p>
            @elseif($order->shipping_provider == 'Chronopost')
                <p>Vous pouvez suivre votre colis sur le site de <a href="https://www.chronopost.fr/tracking-no-cms/suivi-page?listeNumerosLT={{ $order->tracking_number }}">Chronopost</a>.</p>
            @elseif($order->shipping_provider == 'Mondial Relay')
                <p>Vous pouvez suivre votre colis sur le site de <a href="https://www.mondialrelay.fr/suivi-de-colis/?NumeroExpedition={{ $order->tracking_number }}">Mondial Relay</a>.</p>
            @endif

            <h3>Récapitulatif de votre commande</h3>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th style="text-align:center">Quantité</th>
                        <th style="text-align:right">Prix</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td style="text-align:center">{{ $item->quantity }}</td>
                            <td style="text-align:right">{{ number_format($item->subtotal, 2, ',', ' ') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align:right"><strong>Sous-total</strong></td>
                        <td style="text-align:right">{{ number_format($order->subtotal, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:right"><strong>Frais de livraison</strong></td>
                        <td style="text-align:right">{{ number_format($order->shipping_cost, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:right"><strong>Total</strong></td>
                        <td style="text-align:right"><strong>{{ number_format($order->total, 2, ',', ' ') }} €</strong></td>
                    </tr>
                </tfoot>
            </table>

            <p>Merci pour votre confiance !</p>

            <a href="{{ route('compte.orders.show', $order->id) }}" class="btn">Voir le détail de ma commande</a>
        </div>

        <div class="footer">
            <p>Si vous avez des questions concernant votre commande, n'hésitez pas à nous contacter.</p>
            <p>&copy; {{ date('Y') }} VotreBoutique. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
