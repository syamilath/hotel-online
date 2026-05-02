@extends('layouts.admin-panel')

@section('page-title', 'Edit Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }

        .dashboard-wrap {
            background: #f4f6fb;
            min-height: 100vh;
            padding: 2rem 2.5rem;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: .85rem;
            margin-bottom: 1.75rem;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            color: #8199a5;
            text-decoration: none;
            transition: box-shadow .2s;
        }
        .back-btn:hover { box-shadow: 0 4px 14px rgba(0,0,0,.12); }
        .page-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1d2e;
            letter-spacing: -.3px;
        }

        /* Room identity pill */
        .room-identity {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: #e3eef5;
            border-radius: 10px;
            padding: .45rem 1rem;
            margin-bottom: 1.5rem;
        }
        .room-identity .room-icon {
            width: 28px; height: 28px;
            background: #8199a5;
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
        }
        .room-identity .label { font-size: .78rem; color: #8a8fa8; }
        .room-identity .num   { font-size: .95rem; font-weight: 700; color: #1a1d2e; }

        .form-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 14px rgba(0,0,0,.06);
            padding: 2rem 2.25rem;
            max-width: 560px;
        }
        .form-section-title {
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #b0b5cc;
            margin-bottom: 1.25rem;
        }

        .form-group { margin-bottom: 1.25rem; }
        .form-group label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: #4a4f6a;
            margin-bottom: .45rem;
        }
        .form-control {
            width: 100%;
            background: #f7f8fc;
            border: 1.5px solid #e8eaf2;
            border-radius: 10px;
            padding: .7rem 1rem;
            font-size: .875rem;
            color: #1a1d2e;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #8199a5;
            box-shadow: 0 0 0 3px rgba(129,153,165,.15);
            background: #fff;
        }
        .form-control::placeholder { color: #b0b5cc; }
        select.form-control { appearance: none; cursor: pointer; }

        .error-msg { font-size: .78rem; color: #dc2626; margin-top: .3rem; }
        .divider { border: none; border-top: 1px solid #f0f1f6; margin: 1.5rem 0; }

        .form-footer { display: flex; gap: .75rem; }
        .btn-update {
            background: #8199a5;
            color: #fff;
            font-size: .875rem;
            font-weight: 700;
            padding: .65rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(79,126,248,.35);
            transition: background .2s;
        }
        .btn-update:hover { background: #3a69e8; }
        .btn-cancel {
            background: #f4f6fb;
            color: #6b6f85;
            font-size: .875rem;
            font-weight: 600;
            padding: .65rem 1.25rem;
            border-radius: 10px;
            text-decoration: none;
            transition: background .2s;
        }
        .btn-cancel:hover { background: #e8eaf2; }

        .select-wrap { position: relative; }
        .select-wrap::after {
            content: '';
            pointer-events: none;
            position: absolute;
            right: 1rem; top: 50%;
            transform: translateY(-50%);
            border: 5px solid transparent;
            border-top-color: #8a8fa8;
            margin-top: 3px;
        }
    </style>
@endpush

@section('content')

    <div class="page-header">
        <a href="{{ route('rooms.index') }}" class="back-btn">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2>Edit Kamar</h2>
    </div>

    {{-- Room badge --}}
    <div class="room-identity">
        <div class="room-icon">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                <path stroke-linecap="round" d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1z"/>
            </svg>
        </div>
        <div>
            <div class="label">Nomor Kamar</div>
            <div class="num">{{ $room->room_number }}</div>
        </div>
    </div>

    <div class="form-card">
        <p class="form-section-title">Perbarui Informasi Kamar</p>

        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="image">Foto Kamar</label>
                <div style="position: relative; border: 2px dashed #e8eaf2; border-radius: 10px; padding: 2rem; text-align: center; cursor: pointer; transition: border-color .2s, background .2s;" id="imageDropZone">
                    <input type="file" id="image" name="image" accept="image/*" style="display: none;">
                    <div id="imagePreview" style="display: {{ $room->image ? 'block' : 'none' }}; margin-bottom: 1rem;">
                        <img id="previewImg" src="{{ $room->image_url }}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px;">
                    </div>
                    <div id="imagePlaceholder" style="display: {{ $room->image ? 'none' : 'block' }};">
                        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 0.5rem; color: #8199a5;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p style="font-size: 0.875rem; color: #6b7291; margin: 0;">Klik atau drag gambar kamar di sini</p>
                        <p style="font-size: 0.75rem; color: #b0b5cc; margin: 0.25rem 0 0;">JPG, PNG, GIF (Max 2MB)</p>
                    </div>
                </div>
                @error('image')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="room_type_id">Tipe Kamar</label>
                <div class="select-wrap">
                    <select id="room_type_id" name="room_type_id" class="form-control" required>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}"
                                {{ $room->room_type_id === $type->id ? 'selected' : '' }}>
                                {{ $type->name }} &nbsp;·&nbsp; Rp {{ number_format($type->price) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('room_type_id')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="room_number">Nomor Kamar</label>
                <input type="text" id="room_number" name="room_number"
                       class="form-control"
                       value="{{ old('room_number', $room->room_number) }}" required>
                @error('room_number')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status Kamar</label>
                <div class="select-wrap">
                    <select id="status" name="status" class="form-control" required>
                        <option value="available"   {{ $room->status === 'available'   ? 'selected' : '' }}>✓ Tersedia</option>
                        <option value="occupied"    {{ $room->status === 'occupied'    ? 'selected' : '' }}>● Terisi</option>
                        <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>⚠ Perbaikan</option>
                    </select>
                </div>
                @error('status')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <hr class="divider">

            <div class="form-footer">
                <button type="submit" class="btn-update">Simpan Perubahan</button>
                <a href="{{ route('rooms.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const imageInput = document.getElementById('image');
        const imageDropZone = document.getElementById('imageDropZone');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const previewImg = document.getElementById('previewImg');

        imageDropZone.addEventListener('click', () => imageInput.click());
        imageDropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            imageDropZone.style.borderColor = '#8199a5';
            imageDropZone.style.background = 'rgba(129,153,165,.05)';
        });
        imageDropZone.addEventListener('dragleave', () => {
            imageDropZone.style.borderColor = '#e8eaf2';
            imageDropZone.style.background = 'transparent';
        });
        imageDropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            imageDropZone.style.borderColor = '#e8eaf2';
            imageDropZone.style.background = 'transparent';
            const files = e.dataTransfer.files;
            if (files.length) {
                imageInput.files = files;
                handleImageSelect();
            }

        // Character count untuk description
        const descriptionField = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        descriptionField.addEventListener('input', () => {
            charCount.textContent = descriptionField.value.length;
        });
        });

        imageInput.addEventListener('change', handleImageSelect);

        function handleImageSelect() {
            const file = imageInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    imagePreview.style.display = 'block';
                    imagePlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

@endsection