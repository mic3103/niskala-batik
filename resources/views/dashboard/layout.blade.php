<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Dashboard Niskala Batik</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Condiment&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-loading.css') }}">
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <a class="dashboard-brand" href="{{ route('dashboard.index') }}">
                <img class="brand-mark" src="{{ asset('img/Niskala Batik.jpeg') }}" alt="">
                <span><strong>Niskala</strong><small>Batik & Wastra</small></span>
            </a>

            <div class="sidebar-label">MENU {{ auth()->user()->isAdmin() ? 'ADMIN' : 'PENGGUNA' }}</div>
            <nav class="sidebar-nav" aria-label="Menu dashboard">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard.index') }}" @class(['sidebar-link', 'is-active' => request()->routeIs('dashboard.index')])>
                        <span class="nav-icon">⌂</span> Dashboard
                    </a>
                @endif
                <a href="{{ route('dashboard.profile.edit') }}" @class(['sidebar-link', 'is-active' => request()->routeIs('dashboard.profile.*')])>
                    <span class="nav-icon">◉</span> Edit Profil
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard.products.index') }}" @class(['sidebar-link', 'is-active' => request()->routeIs('dashboard.products.*')])>
                        <span class="nav-icon">◇</span> Kelola Produk
                    </a>
                @endif
                <a href="{{ route('dashboard.orders.index') }}" @class(['sidebar-link', 'is-active' => request()->routeIs('dashboard.orders.*')])>
                    <span class="nav-icon">▤</span> {{ auth()->user()->isAdmin() ? 'Kelola Transaksi' : 'Transaksi Saya' }}
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a class="back-home" href="{{ route('home') }}">← Kembali ke beranda</a>
                <div class="sidebar-user">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                    <span class="user-details"><strong>{{ auth()->user()->username }}</strong><small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}</small></span>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-page-loading>
                    @csrf
                    <button class="logout-button" type="submit">Keluar dari akun <span>↗</span></button>
                </form>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-topbar">
                <div>
                    <span class="eyebrow">RUANG {{ auth()->user()->isAdmin() ? 'PENGELOLA' : 'PELANGGAN' }}</span>
                    <p class="topbar-greeting">Selamat datang, <strong>{{ auth()->user()->username }}</strong></p>
                </div>
                <a class="topbar-home" href="{{ route('home') }}">Niskala Batik <span>↗</span></a>
            </header>

            <section class="dashboard-content">
                @if (session('status'))
                    <div class="alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
    <script src="{{ asset('js/page-loading.js') }}"></script>
    @stack('scripts')
</body>
</html>
