@extends('layouts.app')

@section('title', 'Pendaftaran Customer')

@section('content')
<div class="form-shell" style="max-width: 460px; margin: 40px auto;">
    <div class="form-shell-header" style="text-align: center;">
        <span class="nav-logo-badge" style="font-size: 1.25rem; padding: 6px 12px; margin-bottom: 12px; display: inline-block;">KV</span>
        <h2>Registrasi Customer</h2>
        <p>Daftarkan akun customer Anda untuk memesan sepatu branded original di KickVault</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block;">
            <strong>Pendaftaran gagal:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" placeholder="Contoh: Budi Pratama" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Alamat Email Aktif</label>
            <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="contoh: budi@gmail.com" required>
            <p class="form-help">Digunakan untuk login dan pengiriman bukti nota pesanan.</p>
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 6 karakter" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ulangi password di atas" required>
        </div>

        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px; border-radius: var(--radius-md); font-size: 0.8rem; color: #166534; margin-bottom: 20px;">
            Pendaftaran langsung aktif dengan peran <strong>Customer</strong>. Anda langsung diarahkan ke Katalog Sepatu.
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 0.95rem;">Daftar Sebagai Customer</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 0.875rem; color: var(--text-muted);">
        Sudah memiliki akun? 
        <a href="{{ route('login') }}" style="color: var(--info); font-weight: 600; text-decoration: none;">Masuk di sini</a>
    </div>
</div>
@endsection
