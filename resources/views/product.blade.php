<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Batik | Niskala Batik</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Condiment&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-loading.css') }}">
    <script>document.documentElement.classList.add('js-loading-catalog');</script>
</head>
<body class="catalog-body">
    <header class="site-header scrolled" id="siteHeader" data-always-scrolled>
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="brand-logo"><span class="brand-text">Niskala Batik</span></a>
            <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="primaryNav">
                <span class="hamburger-line"></span><span class="hamburger-line"></span><span class="hamburger-line"></span>
            </button>
            <nav class="primary-nav" id="primaryNav" aria-label="Navigasi Utama">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                    <li><a href="{{ route('home') }}#tentang-kami" class="nav-link">Tentang Kami</a></li>
                    <li><a href="{{ route('products.index') }}" class="nav-link active">Produk</a></li>
                    <li class="nav-action">
                        @auth
                            <details class="profile-menu">
                                <summary class="profile-button" aria-label="Menu akun"><img src="{{ asset('img/blankPP.png') }}" alt="Profil"></summary>
                                <div class="profile-dropdown">
                                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                                    <form method="POST" action="{{ route('logout') }}" data-page-loading>@csrf<button type="submit">Keluar</button></form>
                                </div>
                            </details>
                        @else
                            <a href="{{ route('login') }}" class="btn-login login">Login</a>
                        @endauth
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="catalog-main">
        <section class="catalog-hero">
            <div class="catalog-hero-inner">
                <span class="catalog-eyebrow">WARISAN DALAM SETIAP HELAI</span>
                <h1>Koleksi <em>Niskala</em></h1>
                <p>Temukan wastra pilihan yang merawat cerita dan keindahan batik Nusantara.</p>
                <form method="GET" action="{{ route('products.index') }}" class="catalog-search" role="search">
                    <span aria-hidden="true">⌕</span>
                    <label class="sr-only" for="catalogSearch">Cari produk</label>
                    <input id="catalogSearch" type="search" name="q" value="{{ $search }}" placeholder="Cari nama batik atau koleksi..." autocomplete="off">
                    @if ($search !== '')
                        <a class="search-clear" href="{{ route('products.index') }}" aria-label="Hapus pencarian">×</a>
                    @endif
                    <button type="submit">Cari</button>
                </form>
            </div>
        </section>

        <section class="catalog-section">
            <div class="catalog-toolbar">
                <div>
                    <span class="catalog-eyebrow">KATALOG PILIHAN</span>
                    <h2>{{ $search !== '' ? 'Hasil pencarian' : 'Semua Produk' }}</h2>
                </div>
                <span class="catalog-result-count">{{ $products->total() }} produk</span>
            </div>

            @if (session('cart_status'))
                <div class="catalog-notice" role="status">{{ session('cart_status') }}</div>
            @endif
            @if ($errors->any())
                <div class="catalog-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="catalog-skeleton-grid" id="catalogSkeletons" aria-hidden="true">
                @for ($skeleton = 0; $skeleton < 6; $skeleton++)
                    <article class="catalog-skeleton-card">
                        <div class="skeleton-block skeleton-image"></div>
                        <div class="skeleton-card-content">
                            <div class="skeleton-block skeleton-kicker"></div>
                            <div class="skeleton-block skeleton-title"></div>
                            <div class="skeleton-block skeleton-price"></div>
                            <div class="skeleton-block skeleton-button"></div>
                        </div>
                    </article>
                @endfor
            </div>

            <div class="catalog-grid" id="catalogGrid">
                @forelse ($products as $product)
                    <article class="catalog-card">
                        <div class="catalog-card-image">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->productName }}" loading="lazy">
                            <span class="catalog-product-tag">Niskala pilihan</span>
                            @if ($product->stock < 1)
                                <span class="catalog-sold-out">Stok habis</span>
                            @endif
                        </div>
                        <div class="catalog-card-body">
                            <div class="catalog-product-meta"><span>BATIK NUSANTARA</span><span>{{ $product->stock > 0 ? 'Stok '.$product->stock : 'Habis' }}</span></div>
                            <h3>{{ $product->productName }}</h3>
                            <div class="catalog-card-bottom">
                                <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                <form method="POST" action="{{ route('cart.items.store', $product) }}" class="add-cart-form">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" @disabled($product->stock < 1) aria-label="Tambah {{ $product->productName }} ke keranjang">
                                        <span aria-hidden="true">＋</span> Tambah
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="catalog-empty">
                        <span>❖</span>
                        <h3>{{ $search !== '' ? 'Produk tidak ditemukan' : 'Koleksi sedang disiapkan' }}</h3>
                        <p>{{ $search !== '' ? 'Coba kata kunci lain untuk menemukan batik pilihan.' : 'Silakan kembali lagi untuk melihat koleksi terbaru.' }}</p>
                    </div>
                @endforelse
            </div>

            <div class="catalog-pagination">{{ $products->links() }}</div>
        </section>
    </main>

    <div class="cart-scrim" id="cartScrim" hidden></div>
    <aside class="cart-drawer" id="cartDrawer" aria-label="Keranjang belanja" aria-hidden="true">
        <div class="cart-drawer-heading">
            <div><span class="catalog-eyebrow">PILIHANMU</span><h2>Keranjang</h2></div>
            <button type="button" class="cart-close" id="cartClose" aria-label="Tutup keranjang">×</button>
        </div>
        @if ($cartItems->isEmpty())
            <div class="cart-empty"><span>◇</span><p>Keranjangmu masih kosong.</p><small>Tambahkan produk untuk mulai berbelanja.</small></div>
        @else
            <div class="cart-items">
                @foreach ($cartItems as $item)
                    <article class="cart-item">
                        <img src="{{ $item['product']->imageUrl() }}" alt="" loading="lazy">
                        <div class="cart-item-content">
                            <strong>{{ $item['product']->productName }}</strong>
                            <span>Rp {{ number_format($item['product']->price, 0, ',', '.') }}</span>
                            <div class="cart-item-actions">
                                <form method="POST" action="{{ route('cart.items.update', $item['product']) }}" class="cart-quantity-form">
                                    @csrf
                                    @method('PUT')
                                    <label class="sr-only" for="cart-quantity-{{ $item['product']->productID }}">Jumlah {{ $item['product']->productName }}</label>
                                    <input id="cart-quantity-{{ $item['product']->productID }}" type="number" name="quantity" min="1" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}">
                                    <button type="submit">Ubah</button>
                                </form>
                                <form method="POST" action="{{ route('cart.items.destroy', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cart-remove" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <strong class="cart-item-subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                    </article>
                @endforeach
            </div>
            <div class="cart-total"><span>Total sementara</span><strong>Rp {{ number_format($cartTotal, 0, ',', '.') }}</strong></div>
            <a class="cart-checkout-button" href="{{ route('checkout.create') }}">Lanjut ke pembayaran <span>→</span></a>
            <p class="cart-secure-note">Pembayaran aman melalui QRIS.</p>
        @endif
    </aside>

    <button class="floating-cart-button" id="cartToggle" type="button" aria-label="Buka keranjang, {{ $cartCount }} item" aria-expanded="false" aria-controls="cartDrawer">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 1.9-1.4L21 8H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1" fill="currentColor"/><circle cx="18" cy="20" r="1" fill="currentColor"/></svg>
        <span class="cart-count" id="cartCount">{{ $cartCount }}</span>
    </button>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/page-loading.js') }}"></script>
    <script src="{{ asset('js/catalog.js') }}"></script>
</body>
</html>
