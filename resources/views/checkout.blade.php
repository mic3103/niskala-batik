<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS | Niskala Batik</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Condiment&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-loading.css') }}">
</head>
<body class="catalog-body checkout-body">
    <header class="site-header scrolled" id="siteHeader" data-always-scrolled>
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="brand-logo"><span class="brand-text">Niskala Batik</span></a>
            <a class="checkout-back-link" href="{{ route('products.index') }}">← Kembali ke katalog</a>
        </div>
    </header>

    <main class="checkout-main">
        <div class="checkout-heading">
            <span class="catalog-eyebrow">LANGKAH TERAKHIR</span>
            <h1>Pembayaran <em>QRIS</em></h1>
            <p>Pindai kode QR, bayar sesuai nominal, lalu konfirmasikan pembayaranmu.</p>
        </div>

        @if ($errors->any())
            <div class="catalog-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="checkout-layout">
            <section class="checkout-card qris-card">
                <div class="checkout-card-heading"><span class="qris-wordmark">QRIS</span><span class="qris-secure">Pembayaran terproteksi</span></div>
                <p class="qris-instruction">Pindai kode berikut melalui aplikasi mobile banking atau e-wallet yang mendukung QRIS.</p>
                <div class="qris-code-frame">
                    <img src="{{ $qrImage }}" alt="QRIS dinamis untuk pembayaran Rp {{ number_format($total, 0, ',', '.') }}">
                </div>
                <div class="qris-merchant"><span>PEMBAYARAN KEPADA</span><strong>Anugrah Tritunggal Multi</strong><small>DEPOK · QRIS</small></div>
                <div class="qris-total"><span>Total pembayaran</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <p class="qris-amount-note">Nominal QRIS telah disesuaikan dengan total pesanan. Pastikan nominal di aplikasi pembayaran sama persis.</p>
            </section>

            <section class="checkout-card order-summary-card">
                <div class="checkout-card-title"><span class="catalog-eyebrow">RINGKASAN</span><h2>Pesananmu</h2></div>
                <div class="checkout-items">
                    @foreach ($cartItems as $item)
                        <div class="checkout-item">
                            <img src="{{ $item['product']->imageUrl() }}" alt="" loading="lazy">
                            <div><strong>{{ $item['product']->productName }}</strong><small>{{ $item['quantity'] }} × Rp {{ number_format($item['product']->price, 0, ',', '.') }}</small></div>
                            <b>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</b>
                        </div>
                    @endforeach
                </div>
                <div class="checkout-total-row"><span>Total</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>

                <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" class="checkout-confirm-form" id="checkoutForm" data-page-loading>
                    @csrf
                    <label for="shippingAddress">Alamat pengiriman</label>
                    <textarea id="shippingAddress" name="shippingAddress" rows="3" required>{{ old('shippingAddress', auth()->user()->address) }}</textarea>
                    <label class="payment-proof-label" for="payment_proof">Bukti pembayaran (JPG, PNG, atau WEBP · Maks. 5 MB)</label>
                    <input id="payment_proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp" required>
                    <label class="paid-confirm-check" for="paidConfirmation">
                        <input id="paidConfirmation" type="checkbox" name="paid_confirmation" value="1" required>
                        <span class="check-box" aria-hidden="true"></span>
                        <span>Saya sudah membayar <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong> melalui QRIS.</span>
                    </label>
                    <button class="checkout-confirm-button" id="confirmPaymentButton" type="submit" disabled>Konfirmasi pembayaran</button>
                    <p class="verification-note">Konfirmasi akan diteruskan ke admin untuk verifikasi. Status pembayaran belum lunas sampai diverifikasi.</p>
                </form>
            </section>
        </div>
    </main>

    <script src="{{ asset('js/page-loading.js') }}"></script>
    <script src="{{ asset('js/checkout.js') }}"></script>
</body>
</html>
