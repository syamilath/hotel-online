@extends('layouts.admin-panel')

@section('page-title', 'Ubah Status Pesanan Restoran')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.75rem; }
    .back-btn { width: 36px; height: 36px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.07); color: #8199a5; display: flex; align-items: center; justify-content: center; text-decoration: none; }
    .form-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 14px rgba(0,0,0,.06); padding: 2rem 2.25rem; max-width: 560px; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-size: .82rem; font-weight: 600; color: #4a4f6a; margin-bottom: .45rem; }
    .form-control { width: 100%; background: #f7f8fc; border: 1.5px solid #e8eaf2; border-radius: 10px; padding: .7rem 1rem; font-size: .875rem; color: #1a1d2e; }
    .btn-save { background: #8199a5; color: #fff; border: none; border-radius: 10px; padding: .65rem 1.5rem; font-weight: 700; cursor: pointer; }
    .btn-save:hover { background: #6b7f8f; }
    .btn-cancel { background: #f4f6fb; color: #6b6f85; text-decoration: none; border-radius: 10px; padding: .65rem 1.25rem; }
    .error-msg { font-size: .78rem; color: #dc2626; margin-top: .3rem; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <a href="{{ route('restaurant-orders.index') }}" class="back-btn">&larr;</a>
        <h2>Ubah Status Pesanan #{{ $restaurantOrder->id }}</h2>
    </div>

    <div class="form-card">
        <form action="{{ route('restaurant-orders.update', $restaurantOrder) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="pending" {{ old('status', $restaurantOrder->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="ordered" {{ old('status', $restaurantOrder->status) === 'ordered' ? 'selected' : '' }}>Ordered</option>
                    <option value="confirmed" {{ old('status', $restaurantOrder->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                </select>
                @error('status')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-save">Simpan</button>
                <a href="{{ route('restaurant-orders.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection