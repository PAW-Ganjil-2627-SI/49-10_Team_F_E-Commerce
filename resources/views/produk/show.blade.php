<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail {{ $produk->nama_produk }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
            padding: 30px 15px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .btn-kembali {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: #3b2921;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .detail-produk {
            background: white;
            padding: 30px;
            border-radius: 12px;
            display: flex;
            gap: 35px;
            flex-wrap: wrap;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .gambar {
            flex: 1;
            min-width: 250px;
        }

        .gambar img {
            width: 100%;
            height: 400px;
            object-fit: contain;
            background: #f3f3f3;
            border-radius: 10px;
        }

        .informasi {
            flex: 1;
            min-width: 250px;
        }

        .informasi h1 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .harga {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .informasi h3 {
            margin-bottom: 10px;
        }

        .deskripsi {
            line-height: 1.7;
            color: #555;
            margin-bottom: 25px;
            white-space: pre-line;
        }

        .spesifikasi {
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .spesifikasi p {
            margin-bottom: 14px;
            color: #444;
        }

        .btn-edit {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 20px;
            background: #3b2921;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        @media (max-width: 600px) {
            .detail-produk {
                padding: 18px;
                gap: 20px;
            }

            .gambar img {
                height: 280px;
            }

            .informasi h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('produk.index') }}" class="btn-kembali">
        Kembali ke Katalog
    </a>

    <div class="detail-produk">

        <div class="gambar">

            @if($produk->gambar)
                <img
                    src="{{ asset('storage/' . $produk->gambar) }}"
                    alt="{{ $produk->nama_produk }}"
                >
            @else
                <img
                    src="https://placehold.co/400x400?text=No+Image"
                    alt="Tidak ada gambar"
                >
            @endif

        </div>

        <div class="informasi">

            <h1>{{ $produk->nama_produk }}</h1>

            <p class="harga">
                Rp{{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <h3>Deskripsi Produk</h3>

            <p class="deskripsi">
                {{ $produk->deskripsi ?: 'Belum ada deskripsi produk.' }}
            </p>

            <div class="spesifikasi">

                <p>
                    <strong>Merek:</strong>
                    {{ $produk->merek }}
                </p>

                <p>
                    <strong>Warna:</strong>
                    {{ $produk->warna }}
                </p>

                <p>
                    <strong>Ukuran:</strong>
                    {{ $produk->ukuran }}
                </p>

                <p>
                    <strong>Berat:</strong>
                    {{ $produk->berat }} gram
                </p>

            </div>

            <a href="{{ route('produk.edit', $produk->id) }}"
               class="btn-edit">
                Edit Produk
            </a>

        </div>

    </div>

</div>

</body>
</html>