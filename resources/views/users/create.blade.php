@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="form-shell" style="max-width: 600px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('users.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Daftar Pengguna</a>
        <h2>Tambah Pengguna Baru</h2>
        <p>Hak Akses Administrator: Buat akun pengguna baru dengan pilihan peran (Admin, Staff, Customer)</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block;">
            <strong>Terjadi kesalahan input:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-input" placeholder="Contoh: Rian Anggara" value="{{ old('name') }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label class="form-label" for="username">Username (Opsional)</label>
                <input type="text" id="username" name="username" class="form-input" placeholder="Contoh: rian_anggara" value="{{ old('username') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email *</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="rian@example.com" value="{{ old('email') }}" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label class="form-label" for="role">Hak Akses / Peran Akun *</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Full Akses)</option>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff Gudang (Operasional Stok)</option>
                    <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer (Katalog & Pesanan)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password *</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 6 karakter" required>
            </div>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Akun Pengguna</button>
        </div>
    </form>
</div>
@endsection
