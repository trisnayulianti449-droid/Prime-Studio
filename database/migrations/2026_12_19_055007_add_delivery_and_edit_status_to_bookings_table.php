<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'metode_penyerahan')) {
                $table->string('metode_penyerahan', 30)->default('ambil_tempat')->after('status_transaksi');
                // ambil_tempat | kirim_grab
            }
            if (! Schema::hasColumn('bookings', 'alamat_penyerahan')) {
                $table->text('alamat_penyerahan')->nullable()->after('metode_penyerahan');
            }
            if (! Schema::hasColumn('bookings', 'status_edit')) {
                $table->string('status_edit', 30)->default('sedang_diedit')->after('status_editing');
                // belum_diedit | sedang_diedit | selesai
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['metode_penyerahan', 'alamat_penyerahan', 'status_edit']);
        });
    }
};