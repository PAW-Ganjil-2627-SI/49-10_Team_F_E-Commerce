<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ekspedisi - Modul Ekspedisi Kirim</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    
    body {
        background-color: #F5F0EB !important;
        background-image: none !important;
        color: #2B180D !important;
    }
    
    .bg-slate-800 {
        background-color: #3D2314 !important;
    }
    .bg-slate-800:hover {
        background-color: #52301C !important;
    }
    .text-slate-800 {
        color: #3D2314 !important;
    }
    .text-teal-700 {
        color: #6F4E37 !important;
    }
    .border-t-8 {
        border-color: #3D2314 !important;
    }
    table {
        background-color: #FFFFFF !important;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
</style>  
</head>
<body class="bg-gradient-to-br from-slate-800 to-teal-700 min-h-screen py-10 px-4">
    @php
        $kelas = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-teal-600';
    @endphp

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-xl border-t-8 border-teal-600 p-8">
        <h1 class="text-2xl font-bold text-slate-800 text-center">Modul Ekspedisi Kirim</h1>
        <p class="text-center text-teal-700 mb-6">Input Data Kurir / Ekspedisi</p>

        <form action="{{ route('ekspedisi.store') }}" method="POST">
            @csrf

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Kode Kurir</label>
                    <input type="text" name="kode_kurir" class="{{ $kelas }}" placeholder="Contoh: JNE01"
                           value="{{ old('kode_kurir') }}">
                    @error('kode_kurir') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Kurir / Ekspedisi</label>
                    <input type="text" name="nama_kurir" class="{{ $kelas }}" placeholder="Contoh: JNE"
                           value="{{ old('nama_kurir') }}">
                    @error('nama_kurir') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Jenis Layanan</label>
                    <select name="jenis_layanan" class="{{ $kelas }}">
                        <option value="">-- Pilih Layanan --</option>
                        <option value="Reguler" {{ old('jenis_layanan') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="Express" {{ old('jenis_layanan') == 'Express' ? 'selected' : '' }}>Express</option>
                    </select>
                    @error('jenis_layanan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Zona Pengiriman</label>
                    <select name="zona" class="{{ $kelas }}">
                        <option value="">-- Pilih Zona --</option>
                        <option value="Zona 1 (Dalam Kota)" {{ old('zona') == 'Zona 1 (Dalam Kota)' ? 'selected' : '' }}>Zona 1 (Dalam Kota)</option>
                        <option value="Zona 2 (Dalam Pulau)" {{ old('zona') == 'Zona 2 (Dalam Pulau)' ? 'selected' : '' }}>Zona 2 (Dalam Pulau)</option>
                        <option value="Zona 3 (Luar Pulau)" {{ old('zona') == 'Zona 3 (Luar Pulau)' ? 'selected' : '' }}>Zona 3 (Luar Pulau)</option>
                    </select>
                    @error('zona') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Tarif per Kg (Rp)</label>
                    <input type="number" name="tarif_per_kg" class="{{ $kelas }}" placeholder="Contoh: 10000"
                           value="{{ old('tarif_per_kg') }}">
                    @error('tarif_per_kg') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Estimasi Pengiriman (hari)</label>
                    <input type="number" name="estimasi_hari" class="{{ $kelas }}" placeholder="Contoh: 2"
                           value="{{ old('estimasi_hari') }}">
                    @error('estimasi_hari') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg text-sm">
                    Simpan
                </button>
                <a href="{{ route('ekspedisi.index') }}"
                   class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2 rounded-lg text-sm">
                    Lihat Data &raquo;
                </a>
            </div>
        </form>
    </div>
</body>
</html>