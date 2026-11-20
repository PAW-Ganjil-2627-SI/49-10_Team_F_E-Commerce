<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store</title>

    <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
</head>
<body>

    <!-- HEADER -->
   <header class="header">
    <div class="logo">Ciganitri Store</div>

    <div class="header-menu">
        <a href="{{ route('alamat.index') }}">Daftar Alamat</a>
        <a href="{{ route('produk.index') }}">Login Admin</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    </header>

    <!-- BANNER -->
    <section class="hero">
        <h1>Find Your Style</h1>
        <p>Temukan pakaian favoritmu di sini.</p>
    </section>

    <!-- KATALOG PRODUK -->
    <section class="product-section">

        <h2 class="section-title">Our Products</h2>

        <div class="product-grid">

            @forelse ($produk as $item)

                <div class="product-card">

                    @if ($item->gambar)
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->nama_produk }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/400x400?text=No+Image"
                            alt="Tidak ada gambar"
                        >
                    @endif

                    <div class="product-info">

                        <h3>{{ $item->nama_produk }}</h3>

                        <p class="product-price">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <p class="product-description">
                            {{ $item->deskripsi }}
                        </p>

                    </div>

                </div>

            @empty

                <div class="empty-product">
                    <h3>Belum Ada Produk</h3>
                    <p>Produk akan segera tersedia.</p>
                </div>

            @endforelse

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; 2026 Ciganitri Store. Terbaik </p>
    </footer>

</body>
</html>