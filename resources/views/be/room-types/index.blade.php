@extends('layouts.admin-panel')

@section('page-title', 'Daftar Tipe Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.75rem; }
    .page-header h2 { font-size: 1.6rem; font-weight: 700; color: #1a1d2e; letter-spacing: -0.3px; }
    .btn-primary { display: inline-flex; align-items: center; gap: .45rem; background: #8199a5; color: #fff; font-size: .875rem; font-weight: 600; padding: .55rem 1.2rem; border-radius: 10px; text-decoration: none; transition: background .2s, box-shadow .2s; box-shadow: 0 4px 14px rgba(129,153,165,.35); }
    .btn-primary:hover { background: #6b7f8f; }
    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden; }
    .table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f1f6; }
    .table-card-header h3 { font-size: 1rem; font-weight: 700; color: #1a1d2e; }
    
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #f8f9fc; }
    th { text-align: left; padding: .85rem 1.25rem; font-size: .75rem; font-weight: 600; color: #8a8fa8; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #f0f1f6; }
    
    /* Column width control */
    th:nth-child(1),
    td:nth-child(1) { width: 18%; }
    
    th:nth-child(2),
    td:nth-child(2) { width: 18%; }
    
    th:nth-child(3),
    td:nth-child(3) { width: 46%; }
    
    th:nth-child(4),
    td:nth-child(4) { width: 18%; }
    
    .center { text-align: center; }
    tbody tr { border-bottom: 1px solid #f7f8fc; transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fafbff; }
    
    td { padding: 1rem 1.25rem; font-size: .875rem; color: #3d4157; }
    
    /* Deskripsi dengan truncate */
    td:nth-child(3) { 
        max-width: 350px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .badge { padding: .35rem .7rem; border-radius: 8px; font-size: .75rem; font-weight: 600; text-decoration: none; display: inline-block; }
    .badge-primary { background: #dbeafe; color: #1d4ed8; }

    .type-chip {
        background: #e3eef5;
        color: black;
        font-weight: 600;
        font-size: .78rem;
        padding: .28rem .7rem;
        border-radius: 20px;
        display: inline-block;
    }
</style>
@endpush

@section('content')
    
    @if(session('success'))
        <div class="alert-success" style="background:#eafaf1; border-left:4px solid #34d399; color:#065f46; padding:.85rem 1.1rem; border-radius:10px; margin-bottom:1.4rem; font-size:.875rem; font-weight:500;">{{ session('success') }}</div>
    @endif

    <div class="table-card">
        <div class="table-card-header">
            <h3>Tipe Kamar</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga / Malam</th>
                    <th>Deskripsi</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roomTypes as $type)
                    <tr>
                        <td><span class="type-chip">{{ $type->name }}</span></td>
                        <td>Rp {{ number_format($type->price) }}</td>
                        <td>{{ $type->description ?? '—' }}</td>
                        <td class="center">
                            <a href="{{ route('room-types.edit', $type) }}" class="badge badge-primary">Edit</a>
                            <form action="{{ route('room-types.destroy', $type) }}" method="POST" style="display:inline-block; margin-left:.35rem;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus tipe kamar {{ $type->name }}?');" class="badge" style="background:#fee2e2;color:#dc2626;border:none;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:2rem; color:#b0b5cc;">Belum ada tipe kamar, silakan tambah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
