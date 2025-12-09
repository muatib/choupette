<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price',
        'model_name'
    ];

    // Relation avec le panier
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // Relation avec le produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calcul du sous-total pour cet item
    public function getSubtotal()
    {
        return $this->price * $this->quantity;
    }
}
