<?php

namespace App\Http\Controllers;

use App\Models\Ekspedisi;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
     private function aturan(): array
    {
        return [
            'kode_kurir'    => 'required|string|max:20',
            'nama_kurir'    => 'required|string|max:100',
            'jenis_layanan' => 'required|in:Reguler,Express',
            'zona'          => 'required|string|max:50',
            'tarif_per_kg'  => 'required|integer|min:0',
            'estimasi_hari' => 'required|integer|min:1',
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Ekspedisi $ekspedisi)
    {
        $ekspedisi = Ekspedisi::latest()->get();
        return view('ekspedisi.index', compact('ekspedisi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('ekspedisi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        Ekspedisi::create($data);

        return redirect()->route('ekspedisi.index')
            ->with('success', 'Data ekspedisi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ekspedisi $ekspedisi)
    {
        return view('ekspedisi.edit', compact('ekspedisi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ekspedisi $ekspedisi)
    {
        $data = $request->validate($this->aturan());

        $ekspedisi->update($data);

        return redirect()->route('ekspedisi.index')
            ->with('success', 'Data ekspedisi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ekspedisi $ekspedisi)
    {
        $ekspedisi->delete();

        return redirect()->route('ekspedisi.index')->with('success', 'Data ekspedisi berhasil dihapus!');
    }
}
