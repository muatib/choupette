<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'stock',
        'image',
        'active',
        'sku',
        'category_id',
        'is_on_sale',
        'original_price',
        'discount_percentage'
    ];

    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        return asset($this->image);
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock === 0) {
            return 'Hors stock';
        } elseif ($this->stock < 10) {
            return 'Plus que ' . $this->stock . ' en stock';
        }
        return 'En stock';
    }

    public function isInStock()
    {
        return $this->stock > 0;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Méthode pour obtenir le prix affiché (promo ou normal)
    public function getDisplayPriceAttribute()
    {
        return $this->price;
    }

    // Méthode pour vérifier si le produit est en promotion
    public function isOnSale()
    {
        return $this->is_on_sale && $this->original_price > 0 && $this->original_price >= $this->price;
    }

    // Méthode pour obtenir le texte de la promotion
    public function getDiscountTextAttribute()
    {
        if (!$this->isOnSale()) {
            return null;
        }

        return 'Promotion -' . $this->discount_percentage . '%';
    }

    // Méthode pour calculer le prix en promotion si nécessaire
    public function calculatePromoPrice()
    {
        if ($this->is_on_sale && $this->original_price > 0 && $this->discount_percentage > 0) {
            return round($this->original_price * (1 - ($this->discount_percentage / 100)), 2);
        }

        return $this->price;
    }
}
