@extends('layouts.admin-panel')

@section('page-title', 'Daftar Menu Restoran')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; justify-content: space-between; margin-bottom: 1.75rem; align-items: center; }
    .btn-primary { display: inline-flex; align-items: center; gap: .45rem; background: #8199a5; color: #fff; font-size: .875rem; font-weight: 600; padding: .55rem 1.2rem; border-radius: 10px; text-decoration: none; transition: background .2s, box-shadow .2s; box-shadow: 0 4px 14px rgba(129,153,165,.35); }
    .btn-primary:hover { background: #6b7f8f; }

    /* Stat Cards */
    .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
    .stat-card { background: #fff; border-radius: 16px; padding: 1.25rem 1.5rem; border: 0.5px solid #e8eaf2; }
    .stat-card .stat-label { font-size: .75rem; font-weight: 600; color: #8a8fa8; text-transform: uppercase; letter-spacing: .5px; margin: 0 0 .4rem; }
    .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; color: #1a1d2e; margin: 0 0 .6rem; }
    .stat-badge { font-size: .7rem; font-weight: 600; padding: .2rem .55rem; border-radius: 20px; display: inline-block; }
    .badge-blue { background: #e3eef5; color: #8199a5; }
    .badge-green { background: #eafaf1; color: #059669; }
    .badge-yellow { background: #fef9ee; color: #d97706; }
    .badge-red { background: #fef2f2; color: #dc2626; }

    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden; }
    .table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f1f6; }
    .table-card-header h3 { font-size: 1rem; font-weight: 700; color: #1a1d2e; }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #f8f9fc; }
    th { text-align: left; padding: .85rem 1.25rem; font-size: .75rem; font-weight: 600; color: #8a8fa8; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #f0f1f6; }
    
    /* Column widths for restaurant menus table */
    th:nth-child(1),
    td:nth-child(1) { width: 8%; }
    
    th:nth-child(2),
    td:nth-child(2) { width: 18%; }
    
    th:nth-child(3),
    td:nth-child(3) { width: 12%; }
    
    th:nth-child(4),
    td:nth-child(4) { width: 42%; }
    
    th:nth-child(5),
    td:nth-child(5) { width: 14%; }
    
    td { padding: 1rem 1.25rem; font-size: .875rem; color: #3d4157; vertical-align: middle; }
    tbody tr:hover { background: #fafbff; }
    .center { text-align: center; }
    .badge { padding: .25rem .6rem; border-radius: 12px; font-size: .75rem; font-weight: 600; }
    .badge-primary { background: #dbeafe; color: #1d4ed8; }
    .menu-avatar { width: 64px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e8eaf2; }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert-success" style="background:#eafaf1; border-left:4px solid #34d399; color:#065f46; padding:.85rem 1.1rem; border-radius:10px; margin-bottom:1.4rem; font-size:.875rem; font-weight:500;">{{ session('success') }}</div>
    @endif

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Total Menu</p>
            <p class="stat-value">{{ $totalMenu }}</p>
            <span class="stat-badge badge-blue">&#x2022; Jumlah</span>
        </div>
        <div class="stat-card">
            <p class="stat-label">Tersedia</p>
            <p class="stat-value">{{ $totalAvailable }}</p>
            <span class="stat-badge badge-green">&#x2191; Siap dijual</span>
        </div>
        <div class="stat-card">
            <p class="stat-label">Tidak Tersedia</p>
            <p class="stat-value">{{ $totalUnavailable }}</p>
            <span class="stat-badge badge-yellow">&#x2022; Perlu update</span>
        </div>
        <div class="stat-card">
            <p class="stat-label">Tidak Aktif</p>
            <p class="stat-value">0</p>
            <span class="stat-badge badge-red">&#x26A0; Nonaktif</span>
        </div>
    </div>

    <div class="page-header">
        <h2>Menu Restoran</h2>
        <a href="{{ route('restaurant-menus.create') }}" class="btn-primary">Tambah Menu</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td>
                            @if($menu->foto_url)
                                <img src="{{ asset('storage/' . $menu->foto_url) }}" alt="{{ $menu->name }}" class="menu-avatar">
                            @else
                                <span style="color:#8a8fa8;">Tidak ada</span>
                            @endif
                        </td>
                        <td>{{ $menu->name }}</td>
                        <td>Rp {{ number_format($menu->price, 2, ',', '.') }}</td>
                        <td>{{ $menu->description ?? '-' }}</td>
                        <td class="center">
                            <a href="{{ route('restaurant-menus.edit', $menu) }}" class="badge badge-primary">Edit</a>
                            <form action="{{ route('restaurant-menus.destroy', $menu) }}" method="POST" style="display:inline-block;margin-left:.35rem;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus menu {{ $menu->name }}?')" class="badge" style="background:#fee2e2;color:#dc2626;border:none;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:2rem;color:#b0b5cc;">Belum ada menu restoran. Tambah menu baru sekarang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
