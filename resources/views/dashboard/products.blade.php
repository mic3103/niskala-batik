@extends('dashboard.layout')

@section('title', 'Kelola Produk')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">KATALOG NISKALA</span>
            <h1>Kelola Produk</h1>
            <p>Atur koleksi, harga, stok, dan gambar produk batik.</p>
        </div>
    </div>

    <section class="panel form-panel product-create-panel">
        <div class="panel-heading"><div><span class="eyebrow">KATALOG BARU</span><h2>Tambah Produk</h2></div></div>
        <form method="POST" action="{{ route('dashboard.products.store') }}" enctype="multipart/form-data" class="dashboard-form product-form">
            @csrf
            <div class="field"><label for="new-product-name">Nama produk</label><input id="new-product-name" name="productName" value="{{ old('productName') }}" maxlength="100" required></div>
            <div class="image-upload-field" data-image-upload>
                <span class="dashboard-field-label">Gambar produk</span>
                <label class="image-upload-dropzone" for="new-product-image">
                    <span class="upload-placeholder">＋</span>
                    <img class="image-upload-preview" alt="Pratinjau gambar produk" hidden>
                    <span class="upload-copy"><strong>Pilih gambar produk</strong><small>JPG, PNG, atau WEBP · Maks. 5 MB</small></span>
                </label>
                <input class="image-upload-input" id="new-product-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
            </div>
            <div class="field"><label for="new-product-stock">Stok</label><input id="new-product-stock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required></div>
            <div class="field"><label for="new-product-price">Harga (Rp)</label><input id="new-product-price" name="price" type="number" min="1" value="{{ old('price') }}" required></div>
            <button type="submit" class="button button-primary">Tambahkan produk</button>
        </form>
    </section>

    <section class="panel product-list-panel">
        <div class="panel-heading"><div><span class="eyebrow">DAFTAR KATALOG</span><h2>{{ $products->total() }} Produk</h2></div></div>
        @forelse ($products as $product)
            <form method="POST" action="{{ route('dashboard.products.update', $product) }}" enctype="multipart/form-data" class="product-row-form">
                @csrf
                @method('PUT')
                <div class="product-row-image"><img src="{{ $product->imageUrl() }}" alt="{{ $product->productName }}" loading="lazy"></div>
                <div class="product-row-fields">
                    <div class="field"><label for="product-name-{{ $product->productID }}">Nama produk</label><input id="product-name-{{ $product->productID }}" name="productName" value="{{ $product->productName }}" maxlength="100" required></div>
                    <div class="image-upload-field product-image-upload" data-image-upload>
                        <span class="dashboard-field-label">Ganti gambar (opsional)</span>
                        <label class="image-upload-dropzone image-upload-compact" for="product-image-{{ $product->productID }}">
                            <img class="image-upload-preview" src="{{ $product->imageUrl() }}" alt="Pratinjau {{ $product->productName }}">
                            <span class="upload-copy"><strong>Pilih gambar baru</strong><small>JPG, PNG, WEBP · Maks. 5 MB</small></span>
                        </label>
                        <input class="image-upload-input" id="product-image-{{ $product->productID }}" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="field"><label for="product-stock-{{ $product->productID }}">Stok</label><input id="product-stock-{{ $product->productID }}" name="stock" type="number" min="0" value="{{ $product->stock }}" required></div>
                    <div class="field"><label for="product-price-{{ $product->productID }}">Harga (Rp)</label><input id="product-price-{{ $product->productID }}" name="price" type="number" min="1" value="{{ $product->price }}" required></div>
                </div>
                <div class="product-row-actions">
                    <button type="submit" class="button button-small button-outline">Simpan</button>
                    <button type="submit" form="delete-product-{{ $product->productID }}" class="button button-small button-danger">Hapus</button>
                </div>
            </form>
            <form id="delete-product-{{ $product->productID }}" method="POST" action="{{ route('dashboard.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <div class="empty-state"><span>◇</span><p>Belum ada produk. Tambahkan produk pertama di atas.</p></div>
        @endforelse
        <div class="pagination-wrap">{{ $products->links() }}</div>
    </section>
    @push('scripts')
        <script src="{{ asset('js/image-upload.js') }}"></script>
    @endpush
@endsection
