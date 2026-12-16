@extends('dashboard.layout')

@section('title', 'Edit Profil')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">AKUN SAYA</span>
            <h1>Edit Profil</h1>
            <p>Pastikan informasi akun dan alamat pengiriman selalu terbaru.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="panel-heading"><div><span class="eyebrow">INFORMASI AKUN</span><h2>Detail Profil</h2></div></div>
        <form method="POST" action="{{ route('dashboard.profile.update') }}" class="dashboard-form">
            @csrf
            @method('PATCH')
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="15" value="{{ old('username', auth()->user()->username) }}" required>

            <label for="address">Alamat</label>
            <textarea id="address" name="address" rows="4" required>{{ old('address', auth()->user()->address) }}</textarea>

            <div class="form-divider"><span>Ganti kata sandi <small>(kosongkan jika tidak ingin mengganti)</small></span></div>
            <label for="password">Kata sandi baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password">
            <label for="password_confirmation">Konfirmasi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">

            <div class="form-actions"><button type="submit" class="button button-primary">Simpan perubahan</button></div>
        </form>
    </section>
@endsection
