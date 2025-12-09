<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'news';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'short_content',
        'full_content',
        'image_path',
        'active',
        'has_full_content'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
        'has_full_content' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
