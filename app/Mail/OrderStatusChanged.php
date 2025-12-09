<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'instance de la commande.
     *
     * @var Order
     */
    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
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

        $statusLabel = $statusLabels[$this->order->status] ?? $this->order->status;

        return $this->subject('Mise à jour de votre commande #' . $this->order->id . ' - ' . $statusLabel)
                    ->view('emails.orders.status-changed');
    }
}
