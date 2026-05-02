@extends('layouts.admin-panel')

@section('page-title', 'Kelola Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }

    .dashboard-wrap {
        background: #f4f6fb;
        min-height: 100vh;
        padding: 2rem 2.5rem;
    }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }
        .page-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1d2e;
            letter-spacing: -0.3px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            background: #8199a5;
            color: #fff;
            font-size: .875rem;
            font-weight: 600;
            padding: .55rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            transition: background .2s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(129,153,165,.35);
        }
        .btn-primary:hover { background: #6b7f8f; }

        /* ── Alert ── */
        .alert-success {
            background: #eafaf1;
            border-left: 4px solid #34d399;
            color: #065f46;
            padding: .85rem 1.1rem;
            border-radius: 10px;
            margin-bottom: 1.4rem;
            font-size: .875rem;
            font-weight: 500;
        }

        /* ── Stat Cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.1rem;
            margin-bottom: 1.75rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.3rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }
        .stat-card .label {
            font-size: .8rem;
            color: #8a8fa8;
            font-weight: 500;
            margin-bottom: .4rem;
        }
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1d2e;
            line-height: 1.1;
        }
        .stat-card .badge {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            font-size: .75rem;
            font-weight: 600;
            margin-top: .45rem;
            padding: .18rem .55rem;
            border-radius: 20px;
        }
        .badge-green  { background: #d1fae5; color: #059669; }
        .badge-red    { background: #fee2e2; color: #dc2626; }
        .badge-yellow { background: #fef9c3; color: #b45309; }

        /* ── Table Card ── */
        .table-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .table-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f0f1f6;
        }
        .table-card-header h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #1a1d2e;
        }

        /* search box */
        .search-box {
            display: flex;
            align-items: center;
            background: #f4f6fb;
            border-radius: 8px;
            padding: .4rem .85rem;
            gap: .5rem;
            font-size: .85rem;
            color: #8a8fa8;
        }
        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: .85rem;
            color: #1a1d2e;
            width: 180px;
        }

        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #f8f9fc; }
        th {
            text-align: left;
            padding: .85rem 1.25rem;
            font-size: .75rem;
            font-weight: 600;
            color: #8a8fa8;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid #f0f1f6;
        }
        
        /* Column widths for rooms table */
        th:nth-child(1),
        td:nth-child(1) { width: 8%; }
        
        th:nth-child(2),
        td:nth-child(2) { width: 12%; }
        
        th:nth-child(3),
        td:nth-child(3) { width: 15%; }
        
        th:nth-child(4),
        td:nth-child(4) { width: 15%; }
        
        th:nth-child(5),
        td:nth-child(5) { width: 15%; }
        
        th:nth-child(6),
        td:nth-child(6) { width: 15%; }
        
        th.center, td.center { text-align: center; }

        tbody tr {
            border-bottom: 1px solid #f7f8fc;
            transition: background .15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafbff; }

        td { padding: 1rem 1.25rem; font-size: .875rem; color: #3d4157; }

        .room-num {
            font-weight: 700;
            color: #1a1d2e;
            background: #eef2ff;
            padding: .3rem .7rem;
            border-radius: 8px;
            display: inline-block;
        }
        .room-image {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            background: #f0f1f6;
        }
        .type-chip {
            background: #e3eef5;
            color: black;
            font-weight: 600;
            font-size: .78rem;
            padding: .28rem .7rem;
            border-radius: 20px;
        }
        .price { font-weight: 600; color: #1a1d2e; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            font-size: .78rem;
            font-weight: 600;
            padding: .3rem .8rem;
            border-radius: 20px;
        }
        .status-badge::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            display: inline-block;
        }
        .s-available { background: #d1fae5; color: #059669; }
        .s-available::before { background: #059669; }
        .s-occupied   { background: #fee2e2; color: #dc2626; }
        .s-occupied::before { background: #dc2626; }
        .s-maintenance { background: #fef9c3; color: #b45309; }
        .s-maintenance::before { background: #f59e0b; }

        .action-group { display: flex; gap: .5rem; justify-content: center; }
        .btn-edit, .btn-del {
            font-size: .78rem;
            font-weight: 600;
            padding: .35rem .85rem;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity .15s;
        }
        .btn-edit { background: #e3eef5; color: #8199a5; }
        .btn-edit:hover { background: #d4e2ec; }
        .btn-del  { background: #fee2e2; color: #dc2626; }
        .btn-del:hover  { background: #fecaca; }

        .empty-row td { text-align: center; color: #b0b5cc; padding: 3rem; font-size: .9rem; }
    </style>
@endpush

@section('content')

    {{-- Header --}}
    <div class="page-header">
        <h2>Kelola Kamar</h2>
        <div style="display:flex; gap: 0.75rem; align-items:center;">
            <a href="{{ route('room-types.create') }}" class="btn-primary" style="background: #43B430; box-shadow: 0 4px 14px rgba(67,180,48,.35);">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Tipe Kamar
            </a>
            <a href="{{ route('rooms.create') }}" class="btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kamar
            </a>
        </div>
    </div>

    {{-- Alert --}}
    @if($message = Session::get('success'))
        <div class="alert-success">✓ {{ $message }}</div>
    @endif

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="label">Total Kamar</div>
            <div class="value">{{ $rooms->count() }}</div>
            <span class="badge badge-green">● Aktif</span>
        </div>
        <div class="stat-card">
            <div class="label">Tersedia</div>
            <div class="value">{{ $rooms->where('status','available')->count() }}</div>
            <span class="badge badge-green">↑ Siap ditempati</span>
        </div>
        <div class="stat-card">
            <div class="label">Terisi</div>
            <div class="value">{{ $rooms->where('status','occupied')->count() }}</div>
            <span class="badge badge-red">● Occupied</span>
        </div>
        <div class="stat-card">
            <div class="label">Perbaikan</div>
            <div class="value">{{ $rooms->where('status','maintenance')->count() }}</div>
            <span class="badge badge-yellow">⚠ Maintenance</span>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-card-header">
            <h3>Daftar Kamar</h3>
            <div class="search-box">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="text" placeholder="Cari kamar…">
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>No Kamar</th>
                    <th>Tipe</th>
                    <th>Harga / Malam</th>
                    <th>Status</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td><img src="{{ $room->image_url }}" alt="Room {{ $room->room_number }}" class="room-image"></td>
                    <td><span class="room-num">{{ $room->room_number }}</span></td>
                    <td><span class="type-chip">{{ $room->type->name ?? 'Belum ada tipe' }}</span></td>
                    <td class="price">Rp {{ number_format($room->type->price ?? 0) }}</td>
                    <td>
                        @php
                            $s = $room->status;
                            $cls = $s === 'available' ? 's-available' : ($s === 'occupied' ? 's-occupied' : 's-maintenance');
                            $label = $s === 'available' ? 'Tersedia' : ($s === 'occupied' ? 'Terisi' : 'Perbaikan');
                        @endphp
                        <span class="status-badge {{ $cls }}">{{ $label }}</span>
                    </td>
                    <td class="center">
                        <div class="action-group">
                            <a href="{{ route('rooms.edit', $room) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kamar {{ $room->room_number }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-del">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="6">
                        <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="#d1d5e8" stroke-width="1.5" style="margin:0 auto .75rem;display:block">
                            <path stroke-linecap="round" d="M3 10.5h18M3 6h18M3 15h10m4 3h4m-2-2v4"/>
                        </svg>
                        Belum ada data kamar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection