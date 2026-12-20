<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@primestudio.test'],
            [
                'name' => 'Admin Prime Studio',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'no_whatsapp' => '085210401803',
                'alamat' => 'Depan SMAN 3 Subang, Kel. Pasirkareumbi, Subang, Jawa Barat',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@primestudio.test'],
            [
                'name' => 'Pelanggan Contoh',
                'username' => 'pelanggan',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'no_whatsapp' => '081298765432',
                'alamat' => 'Jl. Contoh No. 1, Subang',
            ]
        );

        // Hapus layanan lama agar tidak duplikat saat seeder diulang
        Service::query()->delete();

        $services = [
            // ================= 1. FOTO PREWEDDING STUDIO =================
            [
                'nama_layanan' => 'Foto Prewedding Studio',
                'kategori' => 'Prewedding',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 50.000 per ganti.',
                'nama_paket' => 'Paket A',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose (± 30 menit)\n7 Edited Photos\n1 Cetak 12R+Frame\n2 Cetak 4R\nDapat semua file foto",
                'gambar' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'harga' => 350000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Prewedding Studio',
                'kategori' => 'Prewedding',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 50.000 per ganti.',
                'nama_paket' => 'Paket B',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 15x Pose (± 40 menit)\n15 Edited Photos\n1 Cetak 16R+Frame\n4 Cetak 4R\nDapat semua file foto",
                'gambar' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'harga' => 450000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Prewedding Studio',
                'kategori' => 'Prewedding',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 50.000 per ganti.',
                'nama_paket' => 'Paket C',
                'deskripsi_paket' => "1 Sesi & 1 Background\nMax. 2 Kostum (Bawa Sendiri)\n± 20x Pose (± 60 menit)\n20 Edited Photos\n1 Cetak 16R+Frame\n1 Cetak 12R+Frame\n4 Cetak 4R\nDapat semua file foto",
                'gambar' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'harga' => 720000,
                'is_active' => true,
            ],

            // ================= 2. FOTO KELUARGA / WISUDA =================
            [
                'nama_layanan' => 'Foto Keluarga / Wisuda',
                'kategori' => 'Keluarga & Wisuda',
                'deskripsi_layanan' => 'Catatan: Free All File Photo Original • Penambahan Background Rp 50.000 • Ganti Kostum Rp 50.000 per ganti • Jika > 15 orang tambah Rp 20.000 per orang.',
                'nama_paket' => 'Paket Max. 3 Orang',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose\n5 Edited Photos\n1 Cetak 8R+Frame",
                'gambar' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80',
                'harga' => 250000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Keluarga / Wisuda',
                'kategori' => 'Keluarga & Wisuda',
                'deskripsi_layanan' => 'Catatan: Free All File Photo Original • Penambahan Background Rp 50.000 • Ganti Kostum Rp 50.000 per ganti • Jika > 15 orang tambah Rp 20.000 per orang.',
                'nama_paket' => 'Paket Max. 7 Orang',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose\n7 Edited Photos\n1 Cetak 12R+Frame",
                'gambar' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80',
                'harga' => 380000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Keluarga / Wisuda',
                'kategori' => 'Keluarga & Wisuda',
                'deskripsi_layanan' => 'Catatan: Free All File Photo Original • Penambahan Background Rp 50.000 • Ganti Kostum Rp 50.000 per ganti • Jika > 15 orang tambah Rp 20.000 per orang.',
                'nama_paket' => 'Paket Max. 10 Orang',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose\n7 Edited Photos\n1 Cetak 16R+Frame\n1 Cetak 5R+Frame",
                'gambar' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80',
                'harga' => 450000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Keluarga / Wisuda',
                'kategori' => 'Keluarga & Wisuda',
                'deskripsi_layanan' => 'Catatan: Free All File Photo Original • Penambahan Background Rp 50.000 • Ganti Kostum Rp 50.000 per ganti • Jika > 15 orang tambah Rp 20.000 per orang.',
                'nama_paket' => 'Paket Max. 15 Orang',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 15x Pose\n10 Edited Photos\n1 Cetak 20R+Frame\n1 Cetak 8R+Frame",
                'gambar' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80',
                'harga' => 600000,
                'is_active' => true,
            ],

            // ================= 3. FOTO MATERNITY =================
            [
                'nama_layanan' => 'Foto Maternity',
                'kategori' => 'Maternity',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 50.000 per ganti.',
                'nama_paket' => 'Paket A',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\nMaksimal 2 orang\n± 10x Pose\n7 Edited Photos\n1 Cetak 5R+Frame\nFree All File",
                'gambar' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=600&q=80',
                'harga' => 200000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Maternity',
                'kategori' => 'Maternity',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 50.000 per ganti.',
                'nama_paket' => 'Paket B',
                'deskripsi_paket' => "1 Sesi & 1 Background\nMax. 2 Kostum (Bawa Sendiri)\nMaksimal 3 orang\n± 15x Pose\n10 Edited Photos\n1 Cetak 8R+Frame\nFree All File",
                'gambar' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=600&q=80',
                'harga' => 300000,
                'is_active' => true,
            ],

            // ================= 4. FOTO GRUP =================
            [
                'nama_layanan' => 'Foto Grup',
                'kategori' => 'Grup',
                'deskripsi_layanan' => 'Tidak berlaku untuk prewedding, maternity, keluarga & wisuda. Tidak bisa di-mix. Tambah Background Rp 50.000/grup • Ganti Kostum Rp 40.000/grup • Ganti Kostum >10 orang Rp 50.000/grup.',
                'nama_paket' => 'Paket 2-3 Orang',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose (± 20 menit)\n5 Edited Photos\nFree cetak 5R tiap orang\nDapat semua file foto\n(Rp 140.000 per Grup)",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                'harga' => 140000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Grup',
                'kategori' => 'Grup',
                'deskripsi_layanan' => 'Tidak berlaku untuk prewedding, maternity, keluarga & wisuda. Tidak bisa di-mix. Tambah Background Rp 50.000/grup • Ganti Kostum Rp 40.000/grup • Ganti Kostum >10 orang Rp 50.000/grup.',
                'nama_paket' => 'Paket 4-10 Orang (per Orang)',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose (± 20 menit)\n5 Edited Photos\nFree cetak 5R tiap orang\nDapat semua file foto\n(Rp 35.000 per Orang)",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                'harga' => 35000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Grup',
                'kategori' => 'Grup',
                'deskripsi_layanan' => 'Tidak berlaku untuk prewedding, maternity, keluarga & wisuda. Tidak bisa di-mix. Tambah Background Rp 50.000/grup • Ganti Kostum Rp 40.000/grup • Ganti Kostum >10 orang Rp 50.000/grup.',
                'nama_paket' => 'Paket 11-15 Orang (per Orang)',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose (± 20 menit)\n5 Edited Photos\nFree cetak 5R tiap orang\nDapat semua file foto\n(Rp 30.000 per Orang)",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                'harga' => 30000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Grup',
                'kategori' => 'Grup',
                'deskripsi_layanan' => 'Tidak berlaku untuk prewedding, maternity, keluarga & wisuda. Tidak bisa di-mix. Tambah Background Rp 50.000/grup • Ganti Kostum Rp 40.000/grup • Ganti Kostum >10 orang Rp 50.000/grup.',
                'nama_paket' => 'Paket 16-20 Orang (per Orang)',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 7x Pose (± 20 menit)\n5 Edited Photos\nFree cetak 8R tiap orang\nDapat semua file foto\n(Rp 25.000 per Orang)",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                'harga' => 25000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Grup',
                'kategori' => 'Grup',
                'deskripsi_layanan' => 'Tidak berlaku untuk prewedding, maternity, keluarga & wisuda. Tidak bisa di-mix. Tambah Background Rp 50.000/grup • Ganti Kostum Rp 40.000/grup • Ganti Kostum >10 orang Rp 50.000/grup.',
                'nama_paket' => 'Paket 21-40 Orang (per Orang)',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 7x Pose (± 20 menit)\n5 Edited Photos\nFree cetak 8R tiap orang\nDapat semua file foto\n(Rp 20.000 per Orang)",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80',
                'harga' => 20000,
                'is_active' => true,
            ],

            // ================= 5. FOTO PERSONAL / PROFILE =================
            [
                'nama_layanan' => 'Foto Personal / Profile',
                'kategori' => 'Personal & Profile',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 35.000 per ganti.',
                'nama_paket' => 'Paket S',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 2x Pose (± 3 menit)\n1 Edited Photo\nFree cetak 4R (1)",
                'gambar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'harga' => 50000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Personal / Profile',
                'kategori' => 'Personal & Profile',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 35.000 per ganti.',
                'nama_paket' => 'Paket M',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 5x Pose (± 10 menit)\n3 Edited Photo\nFree cetak 4R (1)",
                'gambar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'harga' => 80000,
                'is_active' => true,
            ],
            [
                'nama_layanan' => 'Foto Personal / Profile',
                'kategori' => 'Personal & Profile',
                'deskripsi_layanan' => 'Catatan: Penambahan Background Rp 50.000 • Ganti Kostum (bawa sendiri) Rp 35.000 per ganti.',
                'nama_paket' => 'Paket L',
                'deskripsi_paket' => "1 Sesi & 1 Background\n1 Kostum (Bawa Sendiri)\n± 10x Pose (± 30 menit)\n10 Edited Photo\nFree cetak 8R (1)\nFree All File Original",
                'gambar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'harga' => 150000,
                'is_active' => true,
            ],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}