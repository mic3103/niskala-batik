@extends('dashboard.layout')

@section('title', auth()->user()->isAdmin() ? 'Kelola Transaksi' : 'Transaksi Saya')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">{{ auth()->user()->isAdmin() ? 'PESANAN TOKO' : 'RIWAYAT PESANAN' }}</span>
            <h1>{{ auth()->user()->isAdmin() ? 'Kelola Transaksi' : 'Transaksi Saya' }}</h1>
            <p>{{ auth()->user()->isAdmin() ? 'Pantau pembayaran dan perbarui status pemrosesan pesanan.' : 'Lihat detail dan status pesanan Niskala Batik milikmu.' }}</p>
        </div>
    </div>

    <section class="panel transactions-panel">
        <div class="panel-heading"><div><span class="eyebrow">RIWAYAT</span><h2>{{ $orders->total() }} Transaksi</h2></div></div>
        @forelse ($orders as $order)
            <article class="transaction-card">
                <div class="transaction-heading">
                    <div><span class="eyebrow">KODE PESANAN</span><h3>{{ $order->orderCode }}</h3></div>
                    <span class="transaction-date">{{ \Carbon\Carbon::parse($order->createdAt)->format('d M Y') }}</span>
                </div>
                <div class="transaction-meta">
                    @if (auth()->user()->isAdmin())
                        <span><small>Pelanggan</small><strong>{{ $order->user->username ?? 'Akun dihapus' }}</strong></span>
                    @endif
                    <span><small>Nomor telepon</small><strong>{{ $order->phoneNumber ?: ($order->user->phoneNumber ?? 'Belum tersedia') }}</strong></span>
                    <span><small>Total belanja</small><strong>Rp {{ number_format($order->totalAmount, 0, ',', '.') }}</strong></span>
                    <span><small>Pembayaran</small><strong>{{ strtoupper($order->paymentMethod) }} · {{ ucfirst($order->paymentStatus) }}</strong></span>
                    <span><small>Alamat pengiriman</small><strong>{{ $order->shippingAddress }}</strong></span>
                    @if ($order->jasaKirim)
                        <span><small>Jasa kirim</small><strong>{{ $order->jasaKirim }}</strong></span>
                    @endif
                    @if ($order->kodeLacak)
                        <span><small>Kode lacak</small><strong>{{ $order->kodeLacak }}</strong></span>
                    @endif
                    @if ($order->buktibayarURL)
                        <span><small>Bukti pembayaran</small><a href="{{ $order->buktibayarURL }}" target="_blank" rel="noopener noreferrer">Lihat bukti pembayaran</a></span>
                    @endif
                    @if (auth()->user()->isAdmin() && $order->paidConfirmed)
                        <span><small>Konfirmasi pembayaran pelanggan</small><strong>{{ $order->paidConfirmed->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</strong></span>
                    @endif
                </div>
                <div class="transaction-items">
                    <small>Produk dibeli</small>
                    <ul>
                        @foreach ($order->items as $item)
                            <li>
                                <strong>{{ $item->product?->productName ?? 'Produk dihapus' }}</strong>
                                <span>{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }} · Subtotal Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('dashboard.orders.update', $order) }}" class="order-update-form">
                        @csrf
                        @method('PATCH')
                        <div class="field"><label for="payment-{{ $order->orderID }}">Status pembayaran</label>
                            <select id="payment-{{ $order->orderID }}" name="paymentStatus">
                                @foreach (['unpaid' => 'Belum dibayar', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa'] as $value => $label)
                                    <option value="{{ $value }}" @selected($order->paymentStatus === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field"><label for="order-{{ $order->orderID }}">Status pesanan</label>
                            <select id="order-{{ $order->orderID }}" name="orderStatus">
                                @foreach (['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'] as $value => $label)
                                    <option value="{{ $value }}" @selected($order->orderStatus === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field"><label for="shipping-{{ $order->orderID }}">Jasa kirim</label>
                            <select id="shipping-{{ $order->orderID }}" name="jasaKirim">
                                <option value="">Pilih jasa kirim</option>
                                @foreach ($shippingServices as $shippingService)
                                    <option value="{{ $shippingService }}" @selected($order->jasaKirim === $shippingService)>{{ $shippingService }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field"><label for="tracking-{{ $order->orderID }}">Kode lacak</label>
                            <input id="tracking-{{ $order->orderID }}" name="kodeLacak" type="text" maxlength="70" value="{{ $order->kodeLacak }}">
                        </div>
                        <button class="button button-small button-primary" type="submit">Perbarui status</button>
                    </form>
                    <form method="POST" action="{{ route('dashboard.orders.destroy', $order) }}" class="order-delete-form" onsubmit="return confirm('Hapus transaksi ini beserta bukti pembayarannya?')">
                        @csrf
                        @method('DELETE')
                        <button class="button button-small button-danger" type="submit">Hapus transaksi</button>
                    </form>
                @else
                    <div class="customer-status">
                        <span>Status pesanan</span>
                        <span @class(['status-pill', 'status-' . $order->orderStatus])>{{ ucfirst($order->orderStatus) }}</span>
                        <span class="payment-status">
                            Pembayaran:
                            {{ $order->paymentStatus === 'unpaid' && $order->buktibayarURL ? 'Menunggu verifikasi' : ucfirst($order->paymentStatus) }}
                        </span>
                    </div>
                @endif
            </article>
        @empty
            <div class="empty-state"><span>▤</span><p>{{ auth()->user()->isAdmin() ? 'Belum ada transaksi untuk dikelola.' : 'Belum ada transaksi di akunmu.' }}</p></div>
        @endforelse
        <div class="pagination-wrap">{{ $orders->links() }}</div>
    </section>
@endsection
