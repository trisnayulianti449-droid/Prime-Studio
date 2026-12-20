<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('layanans')) {
            Schema::create('layanans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_layanan', 100);
                $table->string('kategori', 50)->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('gambar')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('services', 'layanan_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->unsignedBigInteger('layanan_id')->nullable()->after('id');
            });
        }

        // Migrasi otomatis dari data services lama agar tidak ada data hilang
        $existingNames = DB::table('services')->select('nama_layanan', 'kategori', 'deskripsi_layanan', 'gambar')->get()->unique('nama_layanan');

        foreach ($existingNames as $row) {
            $layananId = DB::table('layanans')->insertGetId([
                'nama_layanan' => $row->nama_layanan,
                'kategori' => $row->kategori ?? $row->nama_layanan,
                'deskripsi' => $row->deskripsi_layanan,
                'gambar' => $row->gambar,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('services')
                ->where('nama_layanan', $row->nama_layanan)
                ->whereNull('layanan_id')
                ->update(['layanan_id' => $layananId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'layanan_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('layanan_id');
            });
        }
        Schema::dropIfExists('layanans');
    }
};