<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'model_name',
        'quantity',
        'price',
        'subtotal'
    ];

    // Relation avec la commande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relation avec le produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
