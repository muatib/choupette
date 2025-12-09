<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Address extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
       'client_id',
        'type',
        'firstname',
        'lastname',
        'address',
        'additional_address',
        'postal_code',
        'city',
        'country',
        'phone',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Get the client that owns the address.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the orders using this address as shipping address.
     */
    public function shippingOrders()
    {
        return $this->hasMany(Order::class, 'shipping_address_id');
    }

    /**
     * Get the orders using this address as billing address.
     */
    public function billingOrders()
    {
        return $this->hasMany(Order::class, 'billing_address_id');
    }

    /**
     * Format the full address as a string.
     *
     * @return string
     */
    public function getFullAddressAttribute()
    {
        $parts = [
            "{$this->firstname} {$this->lastname}",
            $this->address,
            $this->additional_address,
            "{$this->postal_code} {$this->city}",
            $this->country
        ];

        return collect($parts)
            ->filter()
            ->join("\n");
    }

    /**
     * Format the address in one line.
     *
     * @return string
     */
    public function getOneLineAddressAttribute()
    {
        $parts = [
            "{$this->firstname} {$this->lastname}",
            $this->address,
            $this->additional_address,
            "{$this->postal_code} {$this->city}",
            $this->country
        ];

        return collect($parts)
            ->filter()
            ->join(', ');
    }

    /**
     * Set this address as the default address for the client.
     *
     * @return bool
     */
    public function setAsDefault()
    {
        if (!$this->is_default) {
            DB::beginTransaction();

            try {
                // Remove default status from other addresses
                static::where('client_id', $this->client_id)
                    ->where('id', '!=', $this->id)
                    ->update(['is_default' => false]);

                // Set this address as default
                $this->is_default = true;
                $this->save();

                DB::commit();
                return true;
            } catch (\Exception $e) {
                DB::rollBack();
                return false;
            }
        }

        return true;
    }

    /**
     * Scope a query to only include default addresses.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Get the default address for a client.
     *
     * @param int $clientId
     * @return Address|null
     */
    public static function getDefaultForClient($clientId)
    {
        return static::where('client_id', $clientId)
            ->where('is_default', true)
            ->first();
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // When creating a new address
        static::creating(function ($address) {
            // If this is the client's first address, make it default
            if (!static::where('client_id', $address->client_id)->exists()) {
                $address->is_default = true;
            }
        });

        // When deleting an address
        static::deleting(function ($address) {
            // If this was the default address, make another address default
            if ($address->is_default) {
                $newDefault = static::where('client_id', $address->client_id)
                    ->where('id', '!=', $address->id)
                    ->first();

                if ($newDefault) {
                    $newDefault->setAsDefault();
                }
            }
        });
    }
}
