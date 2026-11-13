<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // menampilkan katalog produk
    public function index()
    {
        $produk = Produk::latest()->get();

        return view('produk.index', compact('produk'));
    }

    // membuka halaman tambah produk
    public function create()
    {
        return view('produk.create');
    }

    // menyimpan produk baru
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

    // menampilkan detail satu produk
    public function show($id)
    {
    $produk = Produk::findOrFail($id);

    return view('produk.show', compact('produk'));
    }

    // membuka halaman edit
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    // menyimpan perubahan produk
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

    // menghapus produk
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