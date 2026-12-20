<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'nama_lengkap')) {
                $table->string('nama_lengkap', 100)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('bookings', 'no_whatsapp')) {
                $table->string('no_whatsapp', 25)->nullable()->after('nama_lengkap');
            }
            if (! Schema::hasColumn('bookings', 'email_pelanggan')) {
                $table->string('email_pelanggan', 100)->nullable()->after('no_whatsapp');
            }
            if (! Schema::hasColumn('bookings', 'metode_pembayaran_pilihan')) {
                $table->string('metode_pembayaran_pilihan', 30)->nullable()->after('status_transaksi');
            }
        });

        Schema::table('services', function (Blueprint $table) {
            if (! Schema::hasColumn('services', 'kategori')) {
                $table->string('kategori', 50)->nullable()->after('nama_layanan');
            }
            if (! Schema::hasColumn('services', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi_paket');
            }
        });

        Schema::create('booking_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('nama_paket', 100);
            $table->decimal('harga', 12, 2);
            $table->integer('jumlah')->default(1);
            $table->string('opsi_background', 30)->default('standar'); // standar | tambah_bg | custom_bg
            $table->decimal('biaya_background', 12, 2)->default(0);
            $table->text('catatan_background')->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_services');
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'gambar']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['nama_lengkap', 'no_whatsapp', 'email_pelanggan', 'metode_pembayaran_pilihan']);
        });
    }
};