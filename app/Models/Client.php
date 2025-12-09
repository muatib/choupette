<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'two_factor_secret', // Nouveau champ
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret', // Ajoutez-le aux champs cachés
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function addresses()
{
    return $this->hasMany(Address::class);
}

public function orders()
{
    return $this->hasMany(Order::class);
}
}
