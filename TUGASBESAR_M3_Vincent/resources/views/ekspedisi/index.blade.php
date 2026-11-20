<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src ='https://cdn.tailwindcss.com'></script>
</head>
<body>
    
</body>
</html>

<form action="{{ route('logout') }}" method="POST" class="text-right mb-2">
    @csrf
    <span class="text-sm text-gray-600">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
    <button type="submit" class="ml-2 bg-slate-800 text-white px-3 py-1 rounded text-xs">Logout</button>
</form>

@if (auth()->user()->role === 'admin')
<a href="{{ route('ekspedisi.create') }}" class="inline-block bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-sm">
    &laquo; Tambah Data
</a>
@endif

<div class="overflow-x-auto mt-4">
    <table class="w-full text-sm text-center">
        <thead class="bg-slate-800 text-white">
            <tr>
                <th class="p-3">No</th>
                <th class="p-3">Kode</th>
                <th class="p-3">Nama Kurir</th>
                <th class="p-3">Layanan</th>
                <th class="p-3">Zona</th>
                <th class="p-3">Tarif / Kg</th>
                <th class="p-3">Estimasi</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
           @forelse ($ekspedisi as $row)
    <tr class="border-b hover:bg-teal-50">
        <td class="p-3">{{ $loop->iteration }}</td>
        <td class="p-3">{{ $row->kode_kurir }}</td>
        <td class="p-3">{{ $row->nama_kurir }}</td>
        <td class="p-3">
            <span class="px-3 py-1 rounded-full text-white text-xs
                {{ $row->jenis_layanan == 'Express' ? 'bg-orange-500' : 'bg-blue-500' }}">
                {{ $row->jenis_layanan }}
            </span>
        </td>
        <td class="p-3">{{ $row->zona }}</td>
        <td class="p-3">Rp {{ number_format($row->tarif_per_kg, 0, ',', '.') }}</td>
        <td class="p-3">{{ $row->estimasi_hari }} hari</td>
        <td class="p-3">

            @if (auth()->user()->role === 'admin')
            <div class="flex gap-2 justify-center">
                <a href="{{ route('ekspedisi.edit', $row) }}"
                   class="bg-amber-500 text-white px-3 py-1 rounded text-xs">
                    Edit
                </a>

                <form action="{{ route('ekspedisi.destroy', $row->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="bg-red-500 text-white px-3 py-1 rounded text-xs">
                        Hapus
                    </button>
                </form>
            </div>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-center p-4 text-gray-500">
            Belum ada data ekspedisi.
        </td>
    </tr>
    @endforelse
        </tbody>
    </table>
</div>
