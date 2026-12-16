<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Niskala Batik</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Condiment&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-loading.css') }}">
</head>
<body class="auth-page">
    <header class="site-header scrolled" id="siteHeader">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="brand-logo" aria-label="Niskala Batik Beranda">
                <span class="brand-text">Niskala Batik</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="primaryNav">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
            <nav class="primary-nav" id="primaryNav" aria-label="Navigasi Utama">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                    <li><a href="{{ route('home') }}#tentang-kami" class="nav-link">Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#produk-kami" class="nav-link">Produk</a></li>
                    <li class="nav-action"><a href="{{ route('login') }}" class="btn-login login">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="auth-main">
        <div class="auth-card">
            <div class="auth-heading">
                <span class="section-subtitle">Selamat Datang</span>
                <h1 class="auth-title">Niskala Batik</h1>
                <p>Masuk atau buat akun untuk melanjutkan.</p>
            </div>

            <div class="auth-tabs" role="tablist" aria-label="Pilih autentikasi">
                <button type="button" class="auth-tab" id="loginTab" role="tab" aria-controls="loginPanel"
                    aria-selected="{{ $errors->register->any() ? 'false' : 'true' }}" data-auth-tab="login">Login</button>
                <button type="button" class="auth-tab" id="registerTab" role="tab" aria-controls="registerPanel"
                    aria-selected="{{ $errors->register->any() ? 'true' : 'false' }}" data-auth-tab="register">Daftar</button>
            </div>

            <section class="auth-panel" id="loginPanel" role="tabpanel" aria-labelledby="loginTab"
                @if($errors->register->any()) hidden @endif>
                <form method="POST" action="{{ route('login.store') }}" class="auth-form" data-page-loading>
                    @csrf
                    <label for="login-username">Username</label>
                    <input id="login-username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
                    @error('username', 'login')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror

                    <label for="login-password">Kata sandi</label>
                    <input id="login-password" type="password" name="password" autocomplete="current-password" required>
                    @error('password', 'login')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="auth-submit">Masuk</button>
                </form>
            </section>

            <section class="auth-panel" id="registerPanel" role="tabpanel" aria-labelledby="registerTab"
                @unless($errors->register->any()) hidden @endunless>
                <form method="POST" action="{{ route('register') }}" class="auth-form" data-page-loading>
                    @csrf
                    <label for="register-username">Username</label>
                    <input id="register-username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
                    @error('username', 'register')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror

                    <label for="register-phone-number">Nomor telepon</label>
                    <input id="register-phone-number" type="tel" name="phoneNumber" value="{{ old('phoneNumber') }}" autocomplete="tel" maxlength="40" required>
                    @error('phoneNumber', 'register')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror

                    <label for="register-password">Kata sandi</label>
                    <input id="register-password" type="password" name="password" autocomplete="new-password" required>
                    @error('password', 'register')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror

                    <label for="register-password-confirmation">Konfirmasi kata sandi</label>
                    <input id="register-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    <button type="submit" class="auth-submit">Buat Akun</button>
                </form>
            </section>
        </div>
    </main>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/page-loading.js') }}"></script>
    <script>
        document.querySelectorAll('[data-auth-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const activeForm = tab.dataset.authTab;
                document.querySelectorAll('[data-auth-tab]').forEach((item) => {
                    item.setAttribute('aria-selected', String(item === tab));
                });
                document.getElementById('loginPanel').hidden = activeForm !== 'login';
                document.getElementById('registerPanel').hidden = activeForm !== 'register';
            });
        });
    </script>
</body>
</html>
