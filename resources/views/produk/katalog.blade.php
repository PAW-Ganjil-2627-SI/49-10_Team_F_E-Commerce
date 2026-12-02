<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store</title>

    <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
    <style>
        .header-menu {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .header-menu form {
            margin: 0;
        }
        .profile-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .profile-nav-link:hover {
            background: rgba(255, 255, 255, 0.24);
            border-color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="logo">Ciganitri Store</div>

        <div class="header-menu">
            <a href="{{ route('produk.index') }}">Login Admin</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>

            <a href="{{ route('profil.index') }}" class="profile-nav-link" title="Profil Saya">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>Profil</span>
            </a>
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