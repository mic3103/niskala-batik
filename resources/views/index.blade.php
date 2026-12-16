<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niskala Batik | Home</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <!-- Google Fonts: Condiment (Judul Hero), Cormorant Garamond (Heading Section), & Plus Jakarta Sans (Body/Nav) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Condiment&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-loading.css') }}">
</head>
<body>
    <!-- Subtle Top Scroll Progress Indicator -->
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <!-- Header & Transparent Overlay Navigation -->
    <header class="site-header" id="siteHeader">
        <div class="container nav-container">
            <a href="/" class="brand-logo" aria-label="Niskala Batik Beranda">
                <span class="brand-text">Niskala Batik</span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="primaryNav">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>

            <nav class="primary-nav" id="primaryNav" aria-label="Navigasi Utama">
                <ul class="nav-list">
                    <li><a href="/" class="nav-link active" data-scroll="#beranda">Beranda</a></li>
                    <li><a href="/about" class="nav-link" data-scroll="#tentang-kami">Tentang Kami</a></li>
                    <li><a href="/products" class="nav-link" data-scroll="#produk-kami">Produk</a></li>
                    <li class="nav-action">
                        @auth
                            <details class="profile-menu">
                                <summary class="profile-button" aria-label="Menu akun">
                                    <img src="{{ asset('img/blankPP.png') }}" alt="Profil">
                                </summary>
                                <form method="POST" action="{{ route('logout') }}" class="profile-dropdown" data-page-loading>
                                    @csrf
                                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                                    <button type="submit">Keluar</button>
                                </form>
                            </details>
                        @else
                        <a href="/login" class="btn-login login">Login</a>
                        @endauth
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section (Left-Aligned Editorial Layout) -->
        <section class="hero" id="beranda">
            <div class="hero-overlay" aria-hidden="true"></div>
            <div class="container hero-container">
                <div class="hero-content">
                    <h1 class="hero-title reveal" data-reveal="fade-up">Niskala Batik</h1>
                    <p class="hero-tagline reveal" data-reveal="fade-up"><b>Jejak Warisan dalam Setiap Helai.</b></p>
                    <p class="hero-description reveal" data-reveal="fade-up">
                        Menghadirkan kehangatan tradisi dan ketenangan jiwa dalam balutan wastra Nusantara.
                    </p>
                    <div class="jelajah hero-actions reveal" data-reveal="fade-up">
                        <a href="/products" class="btn-hero-cta" data-scroll="#produk-kami">
                            Jelajahi Produk Kami!
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about section-padding" id="tentang-kami">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-subtitle">Filosofi & Identitas</span>
                    <h2>Tentang Kami</h2>
                    <div class="garis" aria-hidden="true"></div>
                </div>

                <div class="about-overview reveal" data-reveal="zoom-in">
                    <div class="about-logo-frame">
                        <img src="/img/Niskala Batik.jpeg" alt="Logo Niskala Batik" class="logo" data-placeholder="logo">
                        <div class="img-fallback logo-fallback" aria-hidden="true">
                            <span class="fallback-emblem">❖</span>
                            <span class="fallback-label">NISKALA BATIK</span>
                        </div>
                    </div>
                    <div class="about-narrative">
                        <p class="lead-text">
                            Niskala Batik adalah sebuah platform yang mengangkat keindahan dan keunikan batik Nusantara. Kami berkomitmen untuk melestarikan warisan budaya melalui produk-produk berkualitas tinggi yang memadukan tradisi dan inovasi.
                        </p>
                    </div>
                </div>

                <div class="vm" data-stagger>
                    <article class="vm-card visi reveal" data-reveal="fade-left">
                        <div class="vm-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7Z"></path>
                            </svg>
                        </div>
                        <h3>Visi</h3>
                        <p>Menjadi pelopor dalam melestarikan dan mempopulerkan batik Nusantara di tingkat global.</p>
                    </article>

                    <article class="vm-card misi reveal" data-reveal="fade-right">
                        <div class="vm-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                <path d="M2 17l10 5 10-5"></path>
                                <path d="M2 12l10 5 10-5"></path>
                            </svg>
                        </div>
                        <h3>Misi</h3>
                        <ul class="misi-list">
                            <li>Menghadirkan produk batik berkualitas tinggi yang mencerminkan keindahan budaya Nusantara.</li>
                            <li>Mendukung pengrajin lokal dan komunitas batik dalam mengembangkan keterampilan mereka.</li>
                            <li>Menyebarkan kesadaran akan pentingnya pelestarian warisan budaya melalui edukasi dan promosi.</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- Product Section -->
        <section class="product section-padding" id="produk-kami">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-subtitle">Koleksi Pilihan</span>
                    <h2>Produk Kami</h2>
                    <div class="garis" aria-hidden="true"></div>
                </div>

                <div class="prdkcontainer" data-stagger>
                    <article class="prdk reveal" data-reveal="fade-up">
                        <div class="prdk-media">
                            <img src="img/btk.png" alt="Koleksi Batik Tulis Klasik">
                            <div class="img-fallback product-fallback" aria-hidden="true">
                                <span>Motif Kawung Klasik</span>
                            </div>
                        </div>
                        <div class="prdk-body">
                            <span class="prdk-tag">Koleksi 01</span>
                            <h4 class="katalog_produk" data-default-title="Batik Tulis"></h4>
                            <a href="/products" class="prdk-link">Lihat Detail &rarr;</a>
                        </div>
                    </article>

                    <article class="prdk reveal" data-reveal="fade-up">
                        <div class="prdk-media">
                            <img src="img/Batik motif kawung semar.jpg" alt="Koleksi Batik Cap Kontemporer">
                            <div class="img-fallback product-fallback" aria-hidden="true">
                                <span>Batik Cap</span>
                            </div>
                        </div>
                        <div class="prdk-body">
                            <span class="prdk-tag">Koleksi 02</span>
                            <h4 class="katalog_produk" data-default-title="Batik Cap"></h4>
                            <a href="/products" class="prdk-link">Lihat Detail &rarr;</a>
                        </div>
                    </article>

                    <article class="prdk reveal" data-reveal="fade-up">
                        <div class="prdk-media">
                            <img src="/img/Batik Pakai.png" alt="Koleksi Wastra Tenun & Kombinasi">
                            <div class="img-fallback product-fallback" aria-hidden="true">
                                <span>Motif Mega Mendung</span>
                            </div>
                        </div>
                        <div class="prdk-body">
                            <span class="prdk-tag">Koleksi 03</span>
                            <h4 class="katalog_produk" data-default-title="Wastra Pakai"></h4>
                            <a href="/products" class="prdk-link">Lihat Detail &rarr;</a>
                        </div>
                    </article>
                </div>

                <div class="section-cta reveal">
                    <a href="/products" class="btn btn-outline">Lihat Semua Katalog</a>
                </div>
            </div>
        </section>

        <!-- Sponsor Section -->
        <section class="sponsor section-padding" id="sponsor">
            <div class="container">
                <div class="section-header reveal">
                    <span class="section-subtitle">Kolaborasi & Dukungan</span>
                    <h2>Sponsor</h2>
                    <div class="garis" aria-hidden="true"></div>
                </div>

                <div class="sponsorcontainer" data-stagger>
                    <div class="spons reveal" data-reveal="zoom-in">
                        <img src="/img/binus SOCS.png" alt="School of Computer Science BINUS University">
                        <span class="img-fallback sponsor-fallback" aria-hidden="true">MITRA BUDAYA 01</span>
                    </div>
                    <div class="spons reveal" data-reveal="zoom-in">
                        <img src="/img/Ekraf.png" alt="Mitra Sponsor 2">
                        <span class="img-fallback sponsor-fallback" aria-hidden="true">MITRA KRIYA 02</span>
                    </div>
                    <div class="spons reveal" data-reveal="zoom-in">
                        <img src="/img/TTP.png" alt="Mitra Sponsor 3">
                        <span class="img-fallback sponsor-fallback" aria-hidden="true">MITRA NUSANTARA 03</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="left-footer">
            <img src="" alt="" class="logo">
            <div class="footer-brand">
                <span class="brand-text">Niskala <span>Batik</span></span>
                <p style = "margin-bottom: 1rem;"><i>Jejak Warisan dalam Setiap Helai.</i></p>
                <p>Email: <a href="mailto:info@niskalabatik.com">info@niskalabatik.com</a></p>
                <p>Telepon: <a href="tel:+622112345678">+62 21 1234 5678</a></p>
                <p style = "margin-top: 1rem; max-width: 450px;">Jl. Raya Kb. Jeruk No.27, RT.1/RW.9, Kemanggisan, Kec. Palmerah, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11530</p>
                
            </div>
        </div>
        <div class="right-footer">
            <nav class="footer-links" aria-label="Navigasi Footer">
                <a href="/" data-scroll="#beranda">Beranda</a>
                <a href="/about" data-scroll="#tentang-kami">Tentang Kami</a>
                <a href="/products" data-scroll="#produk-kami">Produk</a>
                @auth
                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                @else
                    <a href="/login">Login</a>
                @endauth
            </nav>
            <p class="copyright">&copy; 2024 Niskala Batik. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/page-loading.js') }}"></script>
</body>
</html>