@extends('layouts.admin-panel')

@section('page-title', 'Edit Menu Restoran')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.75rem; }
    .back-btn { width: 36px; height: 36px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.07); color: #8199a5; display: flex; align-items: center; justify-content: center; text-decoration: none; }
    .form-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 14px rgba(0,0,0,.06); padding: 2rem 2.25rem; max-width: 560px; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-size: .82rem; font-weight: 600; color: #4a4f6a; margin-bottom: .45rem; }
    .form-control { width: 100%; background: #f7f8fc; border: 1.5px solid #e8eaf2; border-radius: 10px; padding: .7rem 1rem; font-size: .875rem; color: #1a1d2e; }
    .form-control:focus { border-color: #8199a5; box-shadow: 0 0 0 3px rgba(129,153,165,.15); background: #fff; }
    .error-msg { font-size: .78rem; color: #dc2626; margin-top: .3rem; }
    .form-footer { display: flex; gap: .75rem; margin-top: 1rem; }
    .btn-save { background: #8199a5; color: #fff; border: none; border-radius: 10px; padding: .65rem 1.5rem; font-weight: 700; cursor: pointer; }
    .btn-save:hover { background: #6b7f8f; }
    .btn-cancel { background: #f4f6fb; color: #6b6f85; text-decoration: none; border-radius: 10px; padding: .65rem 1.25rem; }
    .image-preview { margin-top: .5rem; }
    .image-preview img { max-width: 150px; border-radius: 8px; border: 1px solid #e8eaf2; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <a href="{{ route('restaurant-menus.index') }}" class="back-btn">&larr;</a>
        <h2>Edit Menu Restoran</h2>
    </div>

    <div class="form-card">
        <form action="{{ route('restaurant-menus.update', $restaurantMenu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Menu</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $restaurantMenu->name) }}" required>
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $restaurantMenu->description) }}</textarea>
                @error('description')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="price">Harga</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" value="{{ old('price', $restaurantMenu->price) }}" required>
                @error('price')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="foto">Upload Foto</label>
                @if($restaurantMenu->foto_url)
                    <div class="image-preview">
                        <img src="{{ asset('storage/' . $restaurantMenu->foto_url) }}" alt="{{ $restaurantMenu->name }}">
                        <p style="font-size: .8rem; color: #8a8fa8; margin-top: .3rem;">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                @error('foto')<div class="error-msg">{{ $message }}</div>@enderror
                <small style="color: #8a8fa8; margin-top: .3rem; display: block;">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, GIF, WebP. Ukuran maksimal: 2MB</small>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="available" {{ old('status', $restaurantMenu->status) === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="unavailable" {{ old('status', $restaurantMenu->status) === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
                @error('status')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-save">Update Menu</button>
                <a href="{{ route('restaurant-menus.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection