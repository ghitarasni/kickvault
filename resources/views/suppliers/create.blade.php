@extends('layouts.app')

@section('title', 'Tambah Supplier Baru')

@section('content')
<div class="form-shell" style="max-width: 600px; margin: 20px auto;">
    <div class="form-shell-header">
        <a href="{{ route('suppliers.index') }}" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none; margin-bottom: 8px; display: inline-block;">&larr; Kembali ke Daftar Supplier</a>
        <h2>Tambah Mitra Supplier Baru</h2>
        <p>Hak Akses Administrator: Daftarkan distributor atau vendor resmi pasokan sepatu</p>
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

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Nama Distributor / Perusahaan *</label>
            <input type="text" id="name" name="name" class="form-input" placeholder="Contoh: PT Mitra Footwear Nusantara" value="{{ old('name') }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                <input type="text" id="phone" name="phone" class="form-input" placeholder="Contoh: 0812-9988-7766" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email Resmi</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="supply@perusahaan.com" value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="contact_info">Alamat Kantor / Catatan Tambahan</label>
            <input type="text" id="contact_info" name="contact_info" class="form-input" placeholder="Contoh: Gedung Footwear Lt. 3, Jakarta Selatan" value="{{ old('contact_info') }}">
        </div>

        <div class="form-footer-actions">
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Mitra Supplier</button>
        </div>
    </form>
</div>
@endsection
