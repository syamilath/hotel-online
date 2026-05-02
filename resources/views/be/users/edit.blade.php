@extends('layouts.admin-panel')

@section('page-title', 'Edit User')

@push('styles')
<style>
    .form-container {
        background: #fff;
        border-radius: 14px;
        padding: 28px;
        border: 0.5px solid #E8EAF2;
        max-width: 500px;
        margin: 20px auto;
    }

    .form-title {
        font-size: 20px;
        font-weight: 600;
        color: #1A1D2E;
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #3D4263;
        margin-bottom: 6px;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #E8EAF2;
        border-radius: 8px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        transition: border-color .2s;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #8199a5;
        box-shadow: 0 0 0 3px rgba(129, 153, 165, 0.1);
    }

    .error-message {
        color: #DC2626;
        font-size: 12px;
        margin-top: 4px;
    }

    .form-input.is-error,
    .form-select.is-error {
        border-color: #DC2626;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-submit {
        flex: 1;
        background: #8199a5;
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-submit:hover {
        background: #6b7f8f;
    }

    .btn-cancel {
        flex: 1;
        background: #E8EAF2;
        color: #3D4263;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        transition: background .2s;
    }

    .btn-cancel:hover {
        background: #D8DEF0;
    }

    .alert-error-top {
        background: #FEE2E2;
        border: 1px solid #FECACA;
        color: #DC2626;
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .password-hint {
        font-size: 11px;
        color: #8B90A7;
        margin-top: 6px;
    }

    .info-box {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1D4ED8;
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 12px;
    }
</style>
@endpush

@section('content')
<div style="padding: 20px;">
    <div class="form-container">
        <h2 class="form-title">Edit User: {{ $user->name }}</h2>

        <div class="info-box">
            <strong>ID User:</strong> #{{ $user->id }} • <strong>Terdaftar:</strong> {{ $user->created_at->format('d M Y H:i') }}
        </div>

        @if ($errors->any())
            <div class="alert-error-top">
                <strong>Terjadi kesalahan!</strong>
                <ul style="margin-top: 8px; margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-input @error('name') is-error @enderror"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name', $user->name) }}"
                >
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-input @error('email') is-error @enderror"
                    placeholder="nama@example.com"
                    value="{{ old('email', $user->email) }}"
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nomor Telepon -->
            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input 
                    type="tel"
                    name="phone" 
                    class="form-input @error('phone') is-error @enderror"
                    placeholder="0812xxxxxx"
                    value="{{ old('phone', $user->phone) }}"
                >
                @error('phone')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- No. Rekening -->
            <div class="form-group">
                <label class="form-label">No. Rekening</label>
                <input 
                    type="text" 
                    name="bank_account_number" 
                    class="form-input @error('bank_account_number') is-error @enderror"
                    placeholder="Masukkan no. rekening"
                    value="{{ old('bank_account_number', $user->bank_account_number) }}"
                >
                @error('bank_account_number')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role -->
            <div class="form-group">
                <label class="form-label">Role</label>
                <select 
                    name="role" 
                    class="form-select @error('role') is-error @enderror"
                >
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User Biasa</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner</option>
                </select>
                @error('role')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input 
                    type="password" 
                    name="password" 
                    class="form-input @error('password') is-error @enderror"
                    placeholder="Masukkan password baru (minimum 8 karakter)"
                >
                <div class="password-hint">Minimal 8 karakter. Kosongkan untuk tidak mengubah password.</div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    class="form-input @error('password_confirmation') is-error @enderror"
                    placeholder="Ketik ulang password baru"
                >
                @error('password_confirmation')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
