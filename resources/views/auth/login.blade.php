@extends('layouts.app')

@section('title', 'Login Pengguna')

@section('content')
<div class="form-shell" style="max-width: 460px; margin: 40px auto;">
    <div class="form-shell-header" style="text-align: center;">
        <span class="nav-logo-badge" style="font-size: 1.25rem; padding: 6px 12px; margin-bottom: 12px; display: inline-block;">KV</span>
        <h2>Login KickVault</h2>
        <p>Akses akun Admin, Staff Gudang, atau Customer Footwear</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block;">
            <strong>Gagal masuk:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="login">Username atau Email</label>
            <input type="text" id="login" name="login" class="form-input" value="{{ old('login') }}" placeholder="admin / staff / customer atau email" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password akun Anda" required>
        </div>

        <div style="background: #f8fafc; border: 1px dashed var(--border); padding: 14px; border-radius: var(--radius-md); font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 20px;">
            <strong style="color: var(--text-primary); display: block; margin-bottom: 6px;">Akun Demo Sistem (3 Role):</strong>
            • <strong>Admin:</strong> <code>admin</code> / <code>admin123</code> (CRUD Master, Finansial & Batal Nota)<br>
            • <strong>Staff:</strong> <code>staff</code> / <code>staff123</code> (Operasional Stok Masuk/Keluar)<br>
            • <strong>Customer:</strong> <code>customer</code> / <code>customer123</code> (Beli Sepatu & Riwayat Pesanan)
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 0.95rem;">Masuk ke Sistem</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 0.875rem; color: var(--text-muted);">
        Belum memiliki akun Customer? 
        <a href="{{ route('register') }}" style="color: var(--info); font-weight: 600; text-decoration: none;">Daftar Akun Baru</a>
    </div>
</div>
@endsection
