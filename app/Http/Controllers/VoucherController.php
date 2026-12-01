<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController
{
    // Menampilkan semua data voucher
    public function index()
{
    $vouchers = \App\Models\Voucher::latest()->get();

    return view('vouchers.index', compact('vouchers'));
}

public function create()
{
    return redirect()->route('vouchers.index');
}

    // Menyimpan voucher baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|unique:vouchers,kode',
            'nama' => 'required|string',
            'jenis_diskon' => 'required|in:Persen,Nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'minimal_belanja' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Nonaktif',
            'syarat' => 'nullable|string',
        ]);

        Voucher::create($data);

        return redirect()
            ->route('vouchers.index')
            ->with('success', 'Voucher berhasil ditambahkan!');
    }

    // Halaman edit diarahkan ke dashboard utama
    public function edit(Voucher $voucher)
    {
        return redirect()->route('vouchers.index');
    }

    // Memperbarui data voucher
    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'kode' => 'required|string|unique:vouchers,kode,' . $voucher->id,
            'nama' => 'required|string',
            'jenis_diskon' => 'required|in:Persen,Nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'minimal_belanja' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Nonaktif',
            'syarat' => 'nullable|string',
        ]);

        $voucher->update($data);

        return redirect()
            ->route('vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    // Menghapus voucher
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()
            ->route('vouchers.index')
            ->with('success', 'Voucher berhasil dihapus!');
    }
}
