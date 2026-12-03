<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barber extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'status',
    ];

    // Satu barber dapat menangani banyak booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}