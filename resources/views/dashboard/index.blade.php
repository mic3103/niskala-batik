@extends('dashboard.layout')

@section('title', auth()->user()->isAdmin() ? 'Ringkasan Toko' : 'Dashboard Saya')

@section('content')
    @if (auth()->user()->isAdmin())
        <div class="page-heading">
            <div>
                <span class="eyebrow">RINGKASAN TOKO</span>
                <h1>Dashboard Admin</h1>
                <p>Pantau performa produk dan aktivitas Niskala Batik.</p>
            </div>
            <a href="{{ route('dashboard.products.index') }}" class="button button-primary">+ Tambah Produk</a>
        </div>

        <div class="stat-grid">
            <article class="stat-card"><span class="stat-icon">◇</span><span class="stat-label">Total Produk</span><strong>{{ number_format($productCount) }}</strong><small>Produk terdaftar</small></article>
            <article class="stat-card"><span class="stat-icon">▤</span><span class="stat-label">Total Transaksi</span><strong>{{ number_format($orderCount) }}</strong><small>Seluruh pesanan</small></article>
            <article class="stat-card"><span class="stat-icon">Rp</span><span class="stat-label">Pendapatan Dibayar</span><strong class="stat-currency">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</strong><small>Transaksi berstatus lunas</small></article>
            <article class="stat-card"><span class="stat-icon">!</span><span class="stat-label">Stok Menipis</span><strong>{{ number_format($lowStockCount) }}</strong><small>Stok 5 atau kurang</small></article>
        </div>

        <div class="dashboard-panels">
            <section class="panel analytics-panel">
                <div class="panel-heading"><div><span class="eyebrow">ANALISA PRODUK</span><h2>Produk Terlaris</h2></div><a class="text-link" href="{{ route('dashboard.products.index') }}">Kelola produk →</a></div>
                @if ($topProducts->isEmpty())
                    <div class="empty-state"><span>◇</span><p>Belum ada data produk untuk dianalisa.</p></div>
                @else
                    @php($maxRevenue = max(1, (int) $topProducts->max('revenue')))
                    <div class="product-chart">
                        @foreach ($topProducts as $product)
                            <div class="chart-row">
                                <div class="chart-label"><strong>{{ $product->productName }}</strong><span>{{ number_format($product->units_sold) }} terjual</span></div>
                                <div class="chart-track"><span style="width: {{ min(100, (int) round(((int) $product->revenue / $maxRevenue) * 100)) }}%"></span></div>
                                <strong class="chart-value">Rp {{ number_format($product->revenue, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="panel recent-panel">
                <div class="panel-heading"><div><span class="eyebrow">AKTIVITAS</span><h2>Transaksi Terbaru</h2></div><a class="text-link" href="{{ route('dashboard.orders.index') }}">Lihat semua →</a></div>
                @forelse ($recentOrders as $order)
                    <a class="recent-order" href="{{ route('dashboard.orders.index') }}">
                        <span class="order-badge">NB</span>
                        <span class="recent-order-info"><strong>{{ $order->orderCode }}</strong><small>{{ auth()->user()->isAdmin() ? ($order->user->username ?? 'Pelanggan') : 'Pesanan Anda' }}</small></span>
                        <span @class(['status-pill', 'status-' . $order->orderStatus])>{{ ucfirst($order->orderStatus) }}</span>
                    </a>
                @empty
                    <div class="empty-state"><span>▤</span><p>Belum ada transaksi.</p></div>
                @endforelse
            </section>
        </div>
    @else
        <div class="welcome-card">
            <span class="welcome-decoration">❖</span>
            <span class="eyebrow">AKUN NISKALA BATIK</span>
            <h1>Halo, {{ auth()->user()->username }}.</h1>
            <p>Selamat datang di ruang pelanggan Niskala Batik. Perbarui profil atau cek perjalanan pesananmu di sini.</p>
            <div class="welcome-actions">
                <a href="{{ route('dashboard.orders.index') }}" class="button button-light">Lihat transaksi <span>→</span></a>
                <a href="{{ route('dashboard.profile.edit') }}" class="welcome-text-link">Edit profil</a>
            </div>
        </div>
        <div class="user-summary-grid">
            <article class="stat-card"><span class="stat-icon">▤</span><span class="stat-label">Pesanan Saya</span><strong>{{ number_format($orderCount) }}</strong><small>Semua transaksi akun ini</small></article>
            <section class="panel user-orders-panel">
                <div class="panel-heading"><div><span class="eyebrow">PESANAN TERBARU</span><h2>Perjalanan Pesanan</h2></div><a class="text-link" href="{{ route('dashboard.orders.index') }}">Semua transaksi →</a></div>
                @forelse ($recentOrders as $order)
                    <a class="recent-order" href="{{ route('dashboard.orders.index') }}">
                        <span class="order-badge">NB</span>
                        <span class="recent-order-info"><strong>{{ $order->orderCode }}</strong><small>{{ \Carbon\Carbon::parse($order->createdAt)->format('d M Y') }}</small></span>
                        <span @class(['status-pill', 'status-' . $order->orderStatus])>{{ ucfirst($order->orderStatus) }}</span>
                    </a>
                @empty
                    <div class="empty-state"><span>▤</span><p>Belum ada pesanan. Riwayat transaksi akan muncul di sini.</p></div>
                @endforelse
            </section>
        </div>
    @endif
@endsection
