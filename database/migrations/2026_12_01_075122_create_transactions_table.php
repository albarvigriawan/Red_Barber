<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Booking yang dibayar
            $table->foreignId('booking_id')
                  ->unique()
                  ->constrained('bookings')
                  ->restrictOnDelete();

            // Admin yang memproses pembayaran
            $table->foreignId('admin_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Total pembayaran
            $table->decimal('total_amount', 10, 2);

            // Metode pembayaran
            $table->enum('payment_method', [
                'tunai',
                'qris'
            ]);

            // Status pembayaran
            $table->enum('payment_status', [
                'lunas'
            ])->default('lunas');

            $table->timestamp('paid_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};