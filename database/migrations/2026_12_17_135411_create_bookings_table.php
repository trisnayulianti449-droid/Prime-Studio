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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('kode_booking', 30)->unique();
            $table->date('tanggal_booking');
            $table->time('waktu_booking');
            $table->string('sumber_booking', 30)->default('online');
            $table->string('status', 30)->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan_background')->nullable();
            $table->text('catatan_tambahan')->nullable();
            $table->json('tambahan_layanan')->nullable();
            $table->decimal('total_transaksi', 12, 2)->default(0);
            $table->string('status_transaksi', 30)->nullable();
            $table->date('tanggal_mulai_pengerjaan')->nullable();
            $table->date('target_selesai')->nullable();
            $table->string('status_editing', 30)->nullable();
            $table->string('status_cetak', 30)->nullable();
            $table->datetime('tanggal_kirim_digital')->nullable();
            $table->datetime('tanggal_pemberitahuan_cetak')->nullable();
            $table->datetime('tanggal_pengambilan_cetak')->nullable();
            $table->string('status_digital', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};