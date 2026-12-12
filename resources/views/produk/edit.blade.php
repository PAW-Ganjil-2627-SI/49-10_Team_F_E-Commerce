<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-top: 10px;
        }

            /* TOMBOL UPDATE */
        button {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            background: #3b2921;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #3b2921;
        }

        /* TOMBOL KEMBALI */
        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border-radius: 5px;
            background: #e8dfd8;
            color: #3b2921;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            background: #d8c4b6;
        }

                .error {
                    color: red;
                    font-size: 14px;
         }
    </style>
</head>

<body>
<div class="container">

    <h2>Edit Produk</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>

        <label>Harga</label>
        <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" step="0.01" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

        <label>Merek</label>
        <input type="text" name="merek" value="{{ old('merek', $produk->merek) }}" required>

        <label>Varian Warna</label>
        <input type="text" name="warna" value="{{ old('warna', $produk->warna) }}" required>

        <label>Varian Ukuran</label>
        <input type="text" name="ukuran" value="{{ old('ukuran', $produk->ukuran) }}" required>

        <label>Berat (gram)</label>
        <input type="number" name="berat" value="{{ old('berat', $produk->berat) }}" min="0" required>

        <label>Gambar Produk Saat Ini</label>

        @if($produk->gambar)
            <br>
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk">
        @else
            <p>Belum ada gambar</p>
        @endif

        <label>Ganti Gambar Produk</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Update Produk</button>

        <a href="{{ route('produk.index') }}" class="back">
            Kembali
        </a>
    </form>

</div>
</body>
</html>