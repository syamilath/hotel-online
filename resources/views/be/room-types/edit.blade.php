@extends('layouts.admin-panel')

@section('page-title', 'Edit Tipe Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.75rem; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.07); color: #8199a5; text-decoration: none; transition: box-shadow .2s; }
    .back-btn:hover { box-shadow: 0 4px 14px rgba(0,0,0,.12); }
    .page-header h2 { font-size: 1.6rem; font-weight: 700; color: #1a1d2e; letter-spacing: -.3px; }
    .form-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 14px rgba(0,0,0,.06); padding: 2rem 2.25rem; max-width: 560px; }
    .form-section-title { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: #b0b5cc; margin-bottom: 1.25rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-size: .82rem; font-weight: 600; color: #4a4f6a; margin-bottom: .45rem; }
    .form-control { width: 100%; background: #f7f8fc; border: 1.5px solid #e8eaf2; border-radius: 10px; padding: .7rem 1rem; font-size: .875rem; color: #1a1d2e; outline: none; transition: border-color .2s, box-shadow .2s; box-sizing: border-box; }
    .form-control:focus { border-color: #8199a5; box-shadow: 0 0 0 3px rgba(129,153,165,.15); background: #fff; }
    .error-msg { font-size: .78rem; color: #dc2626; margin-top: .3rem; }
    .divider { border: none; border-top: 1px solid #f0f1f6; margin: 1.5rem 0; }
    .form-footer { display: flex; gap: .75rem; }
    .btn-save { background: #8199a5; color: #fff; font-size: .875rem; font-weight: 700; padding: .65rem 1.5rem; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 14px rgba(129,153,165,.35); transition: background .2s; }
    .btn-save:hover { background: #6b7f8f; }
    .btn-cancel { background: #f4f6fb; color: #6b6f85; font-size: .875rem; font-weight: 600; padding: .65rem 1.25rem; border-radius: 10px; text-decoration: none; transition: background .2s; }
    .btn-cancel:hover { background: #e8eaf2; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <a href="{{ route('room-types.index') }}" class="back-btn">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2>Edit Tipe Kamar</h2>
    </div>

    <div class="form-card">
        <p class="form-section-title">Perbarui detail</p>
        <form action="{{ route('room-types.update', $roomType) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Tipe</label>
                <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $roomType->name) }}" required>
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="price">Harga / Malam</label>
                <input id="price" name="price" type="number" min="0" class="form-control" value="{{ old('price', $roomType->price) }}" required>
                @error('price')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $roomType->description) }}</textarea>
                @error('description')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <hr class="divider">
            <div class="form-footer">
                <button type="submit" class="btn-save">Simpan Perubahan</button>
                <a href="{{ route('room-types.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection
