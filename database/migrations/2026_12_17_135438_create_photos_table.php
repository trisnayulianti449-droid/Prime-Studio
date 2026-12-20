<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->boolean('pilihan_edit')->default(false);
            $table->boolean('pilihan_cetak')->default(false);
            $table->string('ukuran_cetak', 30)->nullable();
            $table->integer('jumlah_cetak')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};