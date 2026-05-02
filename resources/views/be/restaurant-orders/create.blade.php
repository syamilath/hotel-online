@extends('layouts.admin-panel')

@section('page-title', 'Tambah Pesanan Restoran')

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
</style>
@endpush

@section('content')
    <div class="page-header">
        <a href="{{ route('restaurant-orders.index') }}" class="back-btn">&larr;</a>
        <h2>Tambah Pesanan Restoran</h2>
    </div>

    <div class="form-card">
        <form action="{{ route('restaurant-orders.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="user_id">Pelanggan</label>
                <select name="user_id" id="user_id" class="form-control" required>
                    <option value="">— Pilih Pelanggan —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                @error('user_id')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="menu_id">Menu</label>
                <select name="menu_id" id="menu_id" class="form-control" required>
                    <option value="">— Pilih Menu —</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}" {{ old('menu_id') == $menu->id ? 'selected' : '' }}>
                            {{ $menu->name }} - Rp {{ number_format($menu->price,2,',','.') }}
                        </option>
                    @endforeach
                </select>
                @error('menu_id')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah</label>
                <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="{{ old('quantity', 1) }}" required>
                @error('quantity')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-save">Simpan Pesanan</button>
                <a href="{{ route('restaurant-orders.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection