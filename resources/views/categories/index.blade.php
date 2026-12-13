@extends('layouts.app')

@section('title', 'Kategori Sepatu')

@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a;">Kategori Sepatu</h1>
            <p style="color: var(--text-muted); font-size: 0.925rem;">
                {{ auth()->user()->role === 'admin' ? 'Kelola master kategori sepatu (Tambah, Ubah, Hapus).' : 'Daftar master kategori sepatu di KickVault (Mode Lihat Saja).' }}
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <div>
                <button type="button" class="btn btn-primary" onclick="openAddCategoryModal()">+ Tambah Kategori</button>
            </div>
        @endif
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="display: block; margin-bottom: 20px;">
            <ul style="margin-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.775rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 18px; width: 80px;">No.</th>
                    <th style="padding: 14px 18px;">Nama Kategori</th>
                    <th style="padding: 14px 18px;">Jumlah Koleksi Sepatu</th>
                    @if(auth()->user()->role === 'admin')
                        <th style="padding: 14px 18px; text-align: right; width: 180px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $cat)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 14px 18px; color: var(--text-muted);">{{ $index + 1 }}.</td>
                        <td style="padding: 14px 18px; font-weight: 700; color: #0f172a;">
                            {{ $cat->name }}
                        </td>
                        <td style="padding: 14px 18px;">
                            <span class="badge" style="background: #e2e8f0; color: #334155;">
                                {{ $cat->products_count }} Sepatu
                            </span>
                        </td>
                        @if(auth()->user()->role === 'admin')
                            <td style="padding: 14px 18px; text-align: right;">
                                <button type="button" class="btn btn-secondary" style="padding: 4px 10px; font-size: 0.8rem;" onclick="openEditCategoryModal({{ $cat->id }}, '{{ addslashes($cat->name) }}')">
                                    Edit
                                </button>
                                <form action="{{ route('categories.destroy', $cat) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus kategori ini? Kategori tidak dapat dihapus jika masih digunakan oleh produk.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}" style="padding: 32px; text-align: center; color: var(--text-muted);">
                            Belum ada kategori yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'admin')
    <!-- Modal Tambah Kategori -->
    <div id="addCategoryModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); max-width: 440px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden;">
            <div style="background: #0f172a; color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.1rem; font-weight: 700;">Tambah Kategori Baru</h3>
                <button type="button" onclick="closeAddCategoryModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <form action="{{ route('categories.store') }}" method="POST" style="padding: 20px;">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="add_cat_name">Nama Kategori *</label>
                    <input type="text" name="name" id="add_cat_name" class="form-input" placeholder="Contoh: Outdoor / Trail Running" required>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" class="btn btn-secondary" onclick="closeAddCategoryModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div id="editCategoryModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: var(--bg-card); border-radius: var(--radius-lg); max-width: 440px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden;">
            <div style="background: #0f172a; color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.1rem; font-weight: 700;">Edit Kategori Sepatu</h3>
                <button type="button" onclick="closeEditCategoryModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <form id="editCategoryForm" method="POST" style="padding: 20px;">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label" for="edit_cat_name">Nama Kategori *</label>
                    <input type="text" name="name" id="edit_cat_name" class="form-input" required>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" class="btn btn-secondary" onclick="closeEditCategoryModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddCategoryModal() {
            document.getElementById('addCategoryModal').style.display = 'flex';
        }
        function closeAddCategoryModal() {
            document.getElementById('addCategoryModal').style.display = 'none';
        }
        function openEditCategoryModal(id, name) {
            document.getElementById('edit_cat_name').value = name;
            document.getElementById('editCategoryForm').action = '/categories/' + id;
            document.getElementById('editCategoryModal').style.display = 'flex';
        }
        function closeEditCategoryModal() {
            document.getElementById('editCategoryModal').style.display = 'none';
        }
    </script>
@endif
@endsection
