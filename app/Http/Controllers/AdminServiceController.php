<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminServiceController extends Controller
{
    public function index()
    {
        $layanans = Layanan::withCount('packages')->latest()->get();
        return view('admin.services.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.services.form', ['layanan' => new Layanan()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'gambar_file.image' => 'File harus berupa gambar.',
            'gambar_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar_file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if (! empty($data['gambar'])) {
            $data['gambar'] = str_replace('\\', '/', $data['gambar']);
        }

        if ($request->hasFile('gambar_file')) {
            $data['gambar'] = $this->uploadGambar($request);
        }

        Layanan::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $service)
    {
        return view('admin.services.form', ['layanan' => $service]);
    }

    public function update(Request $request, Layanan $service)
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'gambar_file.image' => 'File harus berupa gambar.',
            'gambar_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar_file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if (! empty($data['gambar'])) {
            $data['gambar'] = str_replace('\\', '/', $data['gambar']);
        }

        if ($request->hasFile('gambar_file')) {
            $data['gambar'] = $this->uploadGambar($request);
        }

        $service->update($data);

        // Sinkronkan nama/kategori/deskripsi layanan ke seluruh paket terkait
        $service->packages()->update([
            'nama_layanan' => $service->nama_layanan,
            'kategori' => $service->kategori ?? $service->nama_layanan,
            'deskripsi_layanan' => $service->deskripsi,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $service)
    {
        if ($service->packages()->count() > 0) {
            return back()->withErrors([
                'layanan' => 'Layanan masih memiliki paket. Hapus paket terlebih dahulu.'
            ]);
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Simpan file foto katalog layanan ke public/images/services.
     */
    private function uploadGambar(Request $request): string
    {
        $dir = public_path('images/services');
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file = $request->file('gambar_file');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'images/services/' . $filename;
    }
}