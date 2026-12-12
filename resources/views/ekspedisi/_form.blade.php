<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold mb-1">Kode Kurir</label>
        <input type="text" name="kode_kurir" class="{{ $kelas }}" placeholder="Contoh: JNE01"
               value="{{ old('kode_kurir', $ekspedisi->kode_kurir ?? '') }}">
        @error('kode_kurir') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Nama Kurir / Ekspedisi</label>
        <input type="text" name="nama_kurir" class="{{ $kelas }}" placeholder="Contoh: JNE"
               value="{{ old('nama_kurir', $ekspedisi->nama_kurir ?? '') }}">
        ('nama_kurir') <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Jenis Layanan</label>
        <select name="jenis_layanan" class="{{ $kelas }}">
            <option value="">-- Pilih Layanan --</option>
             (['Reguler', 'Express'] as $layanan)
                <option value="{{ $layanan }}"
                    {{ old('jenis_layanan', $ekspedisi->jenis_layanan ?? '') == $layanan ? 'selected' : '' }}>
                    {{ $layanan }}
                </option>
        </select>
        ('jenis_layanan') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Zona Pengiriman</label>
        <select name="zona" class="{{ $kelas }}">
            <option value="">-- Pilih Zona --</option>
             ($zonaList as $zona)
                <option value="{{ $zona }}"
                    {{ old('zona', $ekspedisi->zona ?? '') == $zona ? 'selected' : '' }}>
                    {{ $zona }}
                </option>
        </select>
        ('zona') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Tarif per Kg (Rp)</label>
        <input type="number" name="tarif_per_kg" class="{{ $kelas }}" placeholder="Contoh: 10000"
               value="{{ old('tarif_per_kg', $ekspedisi->tarif_per_kg ?? '') }}">
        ('tarif_per_kg') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Estimasi Pengiriman (hari)</label>
        <input type="number" name="estimasi_hari" class="{{ $kelas }}" placeholder="Contoh: 2"
               value="{{ old('estimasi_hari', $ekspedisi->estimasi_hari ?? '') }}">
        ('estimasi_hari') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> 
    </div>
</div>