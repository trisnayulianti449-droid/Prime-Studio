<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->datetime('tanggal_pembayaran')->nullable();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('metode_pembayaran', 30)->nullable();
            $table->string('status_pembayaran', 30)->default('menunggu');
            $table->string('bukti_transfer_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};