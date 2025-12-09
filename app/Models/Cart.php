<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\Client;
class Cart extends Model
{
    protected $fillable = [
        'client_id',
        'status',
        'last_activity'
    ];

    protected $dates = [
        'last_activity'
    ];

    // Relation avec le client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Méthode pour vérifier si le panier est actif
    public function isActive()
    {
        return $this->status === 'active';
    }

    // Méthode pour calculer le total du panier
    public function getTotal()
    {
        $total = 0;
        if ($this->items) {
            foreach ($this->items as $item) {
                $total += $item->price * $item->quantity;
            }
        }
        return $total;
    }

    public static function getActiveCart($client_id)
    {
        // Récupérer le panier actif existant ou créer un nouveau panier si nécessaire
        $cart = self::where('client_id', $client_id)
                ->where('status', 'active')
                ->first();

        if ($cart === null) {
            // Si aucun panier actif n'existe, on en crée un nouveau
            $cart = self::create([
                'client_id' => $client_id,
                'status' => 'active',
                'last_activity' => now()
            ]);

            if ($cart === null) {
                throw new \Exception('Erreur lors de la création du panier');
            }
        } else {
            // Mettre à jour la date de dernière activité
            $cart->touch();
        }

        return $cart;
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function isEmpty()
    {
        return $this->items === null || $this->items->isEmpty();
    }

    // Nouvelles méthodes ajoutées
    public function addProduct($productId, $quantity = 1)
    {
        $product = Product::find($productId);
        if (!$product) {
            throw new \Exception('Produit non trouvé');
        }

        $cartItem = $this->items()->updateOrCreate(
            ['product_id' => $productId],
            [
                'quantity' => DB::raw('quantity + ' . $quantity),
                'price' => $product->price
            ]
        );

        $this->touch();
        return $cartItem;
    }
    public function removeProduct($productId)
    {
        $item = $this->items()->where('product_id', $productId)->first();
        if ($item) {
            $item->delete();
            $this->touch();
        }
        return true;
    }
    public function updateProductQuantity($productId, $quantity)
    {
        $item = $this->items()->where('product_id', $productId)->first();

        if (!$item) {
            throw new \Exception('Produit non trouvé dans le panier');
        }

        if ($quantity <= 0) {
            return $this->removeProduct($productId);
        }

        $item->update(['quantity' => $quantity]);
        $this->touch();

        return $item;
    }



    public function getTotalItems()
    {
        return $this->items->sum('quantity');
    }

    public function hasProduct($productId)
    {
        return $this->items()->where('product_id', $productId)->exists();
    }
}
