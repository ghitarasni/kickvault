@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Manajemen Pengguna & Hak Akses</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">
                Kelola akun pengguna dan otorisasi hak akses 3 role (Administrator, Staff Gudang, dan Customer).
            </p>
        </div>

        <div>
            <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Pengguna Baru</a>
        </div>
    </div>

    <!-- Filter & Pencarian Pengguna -->
    <div class="toolbar-card">
        <form method="GET" action="{{ route('users.index') }}" class="search-filter-group" style="width: 100%;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, atau email..." class="form-input" style="flex: 2; min-width: 240px;">

            <select name="role" class="form-select" style="flex: 1; min-width: 160px;" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff Gudang</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request('q') || request('role'))
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 18px; width: 60px;">No.</th>
                    <th style="padding: 14px 18px;">Nama Lengkap</th>
                    <th style="padding: 14px 18px;">Username</th>
                    <th style="padding: 14px 18px;">Email Akun</th>
                    <th style="padding: 14px 18px;">Role Sistem</th>
                    <th style="padding: 14px 18px;">Terdaftar Sejak</th>
                    <th style="padding: 14px 18px; text-align: right; width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 14px 18px; color: var(--text-muted);">{{ $index + 1 }}.</td>
                        <td style="padding: 14px 18px; font-weight: 700; color: #0f172a;">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span style="font-size: 0.7rem; background: #e2e8f0; color: #475569; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">Akun Anda</span>
                            @endif
                        </td>
                        <td style="padding: 14px 18px; font-family: var(--font-mono); font-size: 0.85rem;">
                            {{ $u->username ?: '-' }}
                        </td>
                        <td style="padding: 14px 18px; color: var(--text-secondary);">
                            {{ $u->email }}
                        </td>
                        <td style="padding: 14px 18px;">
                            <span class="user-badge {{ $u->role === 'admin' ? 'role-admin' : ($u->role === 'staff' ? 'role-staff' : 'role-customer') }}" style="display: inline-block;">
                                {{ strtoupper($u->role) }}
                            </span>
                        </td>
                        <td style="padding: 14px 18px; color: var(--text-muted); font-size: 0.85rem;">
                            {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                        </td>
                        <td style="padding: 14px 18px; text-align: right;">
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-secondary" style="padding: 4px 10px; font-size: 0.8rem;">
                                Edit
                            </a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus akun pengguna {{ addslashes($u->name) }}? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 32px; text-align: center; color: var(--text-muted);">
                            Tidak ada akun pengguna yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
