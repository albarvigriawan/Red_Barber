<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    protected $fillable = [
        'booking_id',
        'service_id',
        'price_at_booking',
    ];

    // Detail ini dimiliki oleh satu booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Detail ini mengacu pada satu layanan
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}