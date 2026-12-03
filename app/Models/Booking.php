<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'barber_id',
        'booking_date',
        'booking_time',
        'barber_selection',
        'status',
        'notes',
    ];

    // Booking dimiliki oleh satu pelanggan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Booking ditangani oleh satu barber
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    // Booking memiliki beberapa rincian layanan
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    // Booking memiliki maksimal satu transaksi
    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}