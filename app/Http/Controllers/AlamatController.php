<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlamatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $data = Alamat::when($userId, function ($query, $userId) {
            return $query->where('user_id', $userId);
        })
            ->orderByDesc('is_utama')
            ->latest()
            ->get();

        return view('alamat.index', compact('data'));
    }

    public function form($id = null)
    {
        $a = $id ? Alamat::find($id) : null;

        return view('alamat.form', compact('a'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'nama_penerima' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'alamat_lengkap' => 'required|string',
            'kota' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
        ]);

        $userId = Auth::id();
        $isUtama = $request->has('is_utama') && $request->is_utama == '1';

        if ($isUtama && $userId) {
            Alamat::where('user_id', $userId)->update(['is_utama' => false]);
        } elseif ($isUtama && ! $userId) {
            Alamat::query()->update(['is_utama' => false]);
        }

        $payload = [
            'user_id' => $userId,
            'label' => $request->label,
            'nama_penerima' => $request->nama_penerima,
            'no_hp' => $request->no_hp,
            'alamat_lengkap' => $request->alamat_lengkap,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kode_pos' => $request->kode_pos,
            'is_utama' => $isUtama,
        ];

        if ($request->filled('id') && $request->id > 0) {
            $alamat = Alamat::findOrFail($request->id);
            $alamat->update($payload);
        } else {
            Alamat::create($payload);
        }

        return redirect()->route('alamat.index')->with('success', 'Alamat berhasil disimpan!');
    }

    public function jadikanUtama($id)
    {
        $userId = Auth::id();
        if ($userId) {
            Alamat::where('user_id', $userId)->update(['is_utama' => false]);
        } else {
            Alamat::query()->update(['is_utama' => false]);
        }

        $alamat = Alamat::findOrFail($id);
        $alamat->is_utama = true;
        $alamat->save();

        return redirect()->route('alamat.index')->with('success', 'Alamat utama berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $alamat = Alamat::findOrFail($id);
        $alamat->delete();

        return redirect()->route('alamat.index')->with('success', 'Alamat berhasil dihapus!');
    }
}
