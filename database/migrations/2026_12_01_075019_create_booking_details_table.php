<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();

            // Booking yang memiliki layanan
            $table->foreignId('booking_id')
                  ->constrained('bookings')
                  ->cascadeOnDelete();

            // Layanan yang dipilih
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->restrictOnDelete();

            // Harga layanan saat booking dibuat
            $table->decimal('price_at_booking', 10, 2);

            $table->timestamps();

            // Mencegah layanan yang sama dimasukkan dua kali
            // dalam satu booking
            $table->unique(['booking_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};