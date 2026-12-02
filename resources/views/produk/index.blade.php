<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>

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
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
        }

        .btn-tambah {
        display: inline-block;
        background: white;
        color: #3b2921;
        padding: 12px 22px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: bold;
        border: 1px solid #e5e0dc;
        transition: 0.3s;
        }

        .btn-tambah:hover {
            background: #e8dfd8;
        }

        .btn-tambah:hover {
            background: #444;
        }

        .notifikasi {
            background: #d4edda;
            color: #155724;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .grid-produk {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .card-produk {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            transition: 0.2s;
        }

        .card-produk:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.13);
        }

        /* Link detail produk */
        .link-detail {
            display: block;
            text-decoration: none;
            color: #222;
            text-align: center;
        }

        .gambar-produk {
            width: 100%;
            height: 220px;
            object-fit: contain;
            background: #f3f3f3;
            border-radius: 9px;
            margin-bottom: 14px;
        }

        .nama-produk {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .harga-produk {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .lihat-detail {
            display: inline-block;
            font-size: 13px;
            color: #777;
            margin-bottom: 12px;
        }

        .aksi {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-edit,
        .btn-hapus {
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-edit {
            background: #e7e7e7;
            color: #222;
        }

        .btn-hapus {
            background: #db061b;
            color: white;
        }

        .btn-edit:hover {
            background: #d5d5d5;
        }

        .btn-hapus:hover {
            background: #bd2130;
        }

        .kosong {
            grid-column: 1 / -1;
            background: white;
            padding: 45px;
            text-align: center;
            border-radius: 10px;
        }

        @media (max-width: 900px) {
            .grid-produk {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 650px) {
            .grid-produk {
                grid-template-columns: repeat(2, 1fr);
                gap: 13px;
            }

            .gambar-produk {
                height: 160px;
            }

            .container {
                padding: 20px 12px;
            }

            .header h1 {
                font-size: 23px;
            }
        }

        @media (max-width: 350px) {
            .grid-produk {
                grid-template-columns: 1fr;
            }
        }
        /* BODY */

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f8f6f3;
            font-family: Arial, sans-serif;
        }

        /* BAR ATAS */
        .top-bar {
            background: #3b2921;
            width: 100%;
        }

        /* JUDUL DAN TOMBOL */
        .header {
            max-width: 1400px;
            margin: auto;
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: white;
            margin: 0;
        }

        /* AREA PRODUK */
        .container {
            flex: 1;
            width: 76%;
            max-width: 1400px;
            margin: 35px auto;
        }

        /* BAR BAWAH */
        .bottom-bar {
            background: #3b2921;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 14px;
        }


    </style>
</head>


<body>

    <!-- BAR ATAS -->
    <div class="top-bar">

        <div class="header">
            <h1>Katalog Produk</h1>

            <a href="{{ route('produk.create') }}" class="btn-tambah">
                + Tambah Produk
            </a>
        </div>

    </div>

    <div class="container">

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="notifikasi">
                {{ session('success') }}
            </div>
        @endif

        <!-- Daftar Produk -->
        <div class="grid-produk">

            @forelse($produk as $item)

                <div class="card-produk">

                    <a href="{{ route('produk.show', $item->id) }}"
                       class="link-detail">

                        @if($item->gambar)
                            <img
                                src="{{ asset('storage/' . $item->gambar) }}"
                                alt="{{ $item->nama_produk }}"
                                class="gambar-produk"
                            >
                        @else
                            <div class="gambar-produk"
                                 style="display:flex; align-items:center; justify-content:center;">
                                Tidak ada gambar
                            </div>
                        @endif

                        <h3 class="nama-produk">
                            {{ $item->nama_produk }}
                        </h3>

                        <p class="harga-produk">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <span class="lihat-detail">
                            Lihat detail produk
                        </span>

                    </a>

                    <!-- Tombol Edit dan Hapus -->
                    <div class="aksi">

                        <a href="{{ route('produk.edit', $item->id) }}"
                           class="btn-edit">
                            Edit
                        </a>

                        <form
                            action="{{ route('produk.destroy', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-hapus">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="kosong">
                    <h3>Belum Ada Produk</h3>
                    <p>Silakan tambahkan produk terlebih dahulu</p>
                </div>

            @endforelse

        </div>

    </div>

    <!-- BAR BAWAH -->
    <footer class="bottom-bar">
        © 2026 Ciganitri Store. Terbaik
    </footer>

</body>

</html>