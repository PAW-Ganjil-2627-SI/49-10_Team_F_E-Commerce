<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // Menampilkan katalog produk untuk pengguna
    public function katalog()
    {
        $produk = Produk::latest()->get();

        return view('produk.katalog', compact('produk'));
    }

    // Menampilkan halaman pengelolaan produk (Admin)
    public function index()
    {
        $produk = Produk::latest()->get();

        return view('produk.index', compact('produk'));
    }

    // Membuka halaman tambah produk
    public function create()
    {
        return view('produk.create');
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'merek' => 'required|max:255',
            'warna' => 'required|max:255',
            'ukuran' => 'required|max:255',
            'berat' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan detail satu produk
    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.show', compact('produk'));
    }

    // Membuka halaman edit
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    // Menyimpan perubahan produk
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'merek' => 'required|max:255',
            'warna' => 'required|max:255',
            'ukuran' => 'required|max:255',
            'berat' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
