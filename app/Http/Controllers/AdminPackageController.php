<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('layanan')->latest();
        if ($request->filled('layanan_id')) {
            $query->where('layanan_id', $request->layanan_id);
        }
        $packages = $query->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $layanans = Layanan::orderBy('nama_layanan')->get();
        return view('admin.packages.form', ['package' => new Service(), 'layanans' => $layanans]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'layanan_id' => ['required', 'exists:layanans,id'],
            'nama_paket' => ['required', 'string', 'max:100'],
            'deskripsi_paket' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);

        Service::create([
            'layanan_id' => $layanan->id,
            'nama_layanan' => $layanan->nama_layanan,
            'kategori' => $layanan->kategori,
            'deskripsi_layanan' => $layanan->deskripsi,
            'nama_paket' => $data['nama_paket'],
            'deskripsi_paket' => $data['deskripsi_paket'] ?? null,
            'harga' => $data['harga'],
            'gambar' => null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket foto berhasil ditambahkan dan langsung tampil di halaman pelanggan.');
    }

    public function edit(Service $package)
    {
        $layanans = Layanan::orderBy('nama_layanan')->get();
        return view('admin.packages.form', ['package' => $package, 'layanans' => $layanans]);
    }

    public function update(Request $request, Service $package)
    {
        $data = $request->validate([
            'layanan_id' => ['required', 'exists:layanans,id'],
            'nama_paket' => ['required', 'string', 'max:100'],
            'deskripsi_paket' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);

        $package->update([
            'layanan_id' => $layanan->id,
            'nama_layanan' => $layanan->nama_layanan,
            'kategori' => $layanan->kategori,
            'deskripsi_layanan' => $layanan->deskripsi,
            'nama_paket' => $data['nama_paket'],
            'deskripsi_paket' => $data['deskripsi_paket'] ?? null,
            'harga' => $data['harga'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket foto berhasil diperbarui. Perubahan langsung tampil di halaman pelanggan.');
    }

    public function destroy(Service $package)
    {
        $package->delete();
        return back()->with('success', 'Paket foto berhasil dihapus dan hilang dari halaman pelanggan.');
    }
}