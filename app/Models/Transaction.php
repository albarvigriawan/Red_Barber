<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'booking_id',
        'admin_id',
        'total_amount',
        'payment_method',
        'payment_status',
        'paid_at',
    ];

    // Transaksi dimiliki oleh satu booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Transaksi diproses oleh satu admin
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}