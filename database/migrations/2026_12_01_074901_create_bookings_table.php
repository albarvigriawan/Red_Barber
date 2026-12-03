<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Pelanggan yang membuat booking
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Barber yang menangani booking
            $table->foreignId('barber_id')
                  ->nullable()
                  ->constrained('barbers')
                  ->nullOnDelete();

            $table->date('booking_date');
            $table->time('booking_time');

            // Cara pelanggan menentukan barber
            $table->enum('barber_selection', [
                'pilih_sendiri',
                'dipilih_admin'
            ]);

            // Status proses booking
            $table->enum('status', [
                'menunggu',
                'dikonfirmasi',
                'sedang_berlangsung',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};