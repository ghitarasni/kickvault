@extends('layouts.app')

@section('title', 'Edit Pengguna ' . $user->name)

@section('content')
<div class="form-shell" style="max-width: 600px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('users.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Daftar Pengguna</a>
        <h2>Edit Akun Pengguna</h2>
        <p>Hak Akses Administrator: Perbarui informasi identitas akun, role hak akses, atau password</p>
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

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-input" value="{{ old('username', $user->username) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email *</label>
                <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label class="form-label" for="role">Hak Akses / Peran Akun *</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator (Full Akses)</option>
                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff Gudang (Operasional Stok)</option>
                    <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer (Katalog & Pesanan)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password Baru (Opsional)</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diganti">
            </div>
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
