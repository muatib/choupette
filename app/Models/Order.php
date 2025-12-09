<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'shipping_address_id',
        'billing_address_id',
        'status',
        'subtotal',
        'shipping_cost',
        'total',
        'shipping_method',
        'shipping_provider',
        'tracking_number',
        'tracking_carrier',
        'shipping_details',
        'payment_method',
        'payment_id',
        'paid_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'cancel_reason',
        'notes'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'paid_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at'
    ];

    protected $casts = [
        'shipping_details' => 'array',  // Cast automatique JSON -> Array
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime'
    ];

    // Relation avec le client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation avec les adresses
    public function shippingAddress()
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function billingAddress()
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    // Relation avec les items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Accesseurs et mutateurs utiles
    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isAwaitingPayment()
    {
        return in_array($this->status, ['pending', 'pending_transfer', 'pending_paypal']);
    }

    // Méthodes pour les transporteurs
    public function isColissimo()
    {
        return $this->shipping_provider === 'Colissimo';
    }

    public function isChronopost()
    {
        return $this->shipping_provider === 'Chronopost';
    }

    public function isMondialRelay()
    {
        return $this->shipping_provider === 'Mondial Relay';
    }

    // Obtenir l'ID du point relais (pour Mondial Relay)
    public function getRelayPointId()
    {
        if ($this->isMondialRelay() && isset($this->shipping_details['relay_point_id'])) {
            return $this->shipping_details['relay_point_id'];
        }
        return null;
    }

    // Obtenir l'URL de suivi du colis
    public function getTrackingUrl()
    {
        if (empty($this->tracking_number)) {
            return null;
        }

        $baseUrls = [
            'Colissimo' => 'https://www.laposte.fr/outils/suivre-vos-envois?code=',
            'Chronopost' => 'https://www.chronopost.fr/tracking-no-cms/suivi-page?listeNumerosLT=',
            'Mondial Relay' => 'https://www.mondialrelay.fr/suivi-de-colis/?numcolis='
        ];

        if (isset($baseUrls[$this->shipping_provider])) {
            return $baseUrls[$this->shipping_provider] . $this->tracking_number;
        }

        return null;
    }

    // Obtenir le délai de livraison estimé
    public function getEstimatedDeliveryTime()
    {
        $deliveryTimes = [
            'Colissimo' => '2-3 jours ouvrés',
            'Chronopost' => '1 jour ouvré',
            'Mondial Relay' => '3-5 jours ouvrés'
        ];

        return $deliveryTimes[$this->shipping_provider] ?? 'Délai non disponible';
    }
}
