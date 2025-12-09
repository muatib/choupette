<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'type'  // Ajouté ici
    ];

    // Méthodes d'accès pratiques
    public function scopeFaitMain($query)
    {
        return $query->where('type', 'fait-main');
    }

    public function scopeAccessoire($query)
    {
        return $query->where('type', 'accessoire');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
