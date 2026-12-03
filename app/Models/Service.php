<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'is_active',
    ];

    // Satu layanan dapat digunakan di banyak booking detail
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }
}