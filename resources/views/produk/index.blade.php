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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background: #f8f6f3;
            color: #222;
        }

        /* BAR ATAS */
        .top-bar {
            background: #3b2921;
            width: 100%;
        }

        /* HEADER */
        .header {
            width: 90%;
            max-width: 1400px;
            margin: auto;
            padding: 20px 0;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
        }

        .btn-kembali {
            justify-self: start;
            display: inline-block;
            background: white;
            color: #3b2921;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            background: #e8dfd8;
        }

        .header h1 {
            color: white;
            font-size: 28px;
            text-align: center;
            white-space: nowrap;
        }

        .btn-tambah {
            justify-self: end;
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

        /* CONTAINER */
        .container {
            flex: 1;
            width: 90%;
            max-width: 1400px;
            margin: 35px auto;
        }

        /* NOTIFIKASI */
        .notifikasi {
            background: #d4edda;
            color: #155724;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        /* GRID PRODUK */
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

        /* EDIT DAN HAPUS */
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

        /* PRODUK KOSONG */
        .kosong {
            grid-column: 1 / -1;
            background: white;
            padding: 45px;
            text-align: center;
            border-radius: 10px;
        }

        /* FOOTER */
        .bottom-bar {
            background: #3b2921;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .grid-produk {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 650px) {
            .header {
                width: 94%;
                grid-template-columns: 1fr 1fr;
                row-gap: 15px;
            }

            .header h1 {
                grid-column: 1 / -1;
                grid-row: 1;
                font-size: 23px;
            }

            .btn-kembali {
                grid-column: 1;
                grid-row: 2;
            }

            .btn-tambah {
                grid-column: 2;
                grid-row: 2;
            }

            .grid-produk {
                grid-template-columns: repeat(2, 1fr);
                gap: 13px;
            }

            .gambar-produk {
                height: 160px;
            }

            .container {
                width: 94%;
                margin: 20px auto;
            }
        }

        @media (max-width: 350px) {
            .grid-produk {
                grid-template-columns: 1fr;
            }

            .btn-kembali,
            .btn-tambah {
                padding: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- BAR ATAS -->
    <div class="top-bar">
        <header class="header">

            <!-- KEMBALI -->
            <a href="{{ route('profil.index') }}" class="btn-kembali">
                ← Kembali
            </a>

            <!-- JUDUL TENGAH -->
            <h1>Katalog Produk</h1>

            <!-- TAMBAH PRODUK -->
            <a href="{{ route('produk.create') }}" class="btn-tambah">
                + Tambah Produk
            </a>

        </header>
    </div>

    <!-- DAFTAR PRODUK -->
    <div class="container">

        @if(session('success'))
            <div class="notifikasi">
                {{ session('success') }}
            </div>
        @endif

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
                    <p>Silakan tambahkan produk terlebih dahulu.</p>
                </div>

            @endforelse

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bottom-bar">
        © 2026 Ciganitri Store. Terbaik
    </footer>

</body>
</html>