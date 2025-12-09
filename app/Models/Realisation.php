<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'category',
        'image_path',
        'order',
        'active'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Récupérer les réalisations par catégorie.
     *
     * @param string $category
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getByCategory($category)
    {
        return self::where('category', $category)
            ->where('active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Récupérer toutes les catégories uniques.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getAllCategories()
    {
        return self::distinct('category')
            ->pluck('category');
    }
}
