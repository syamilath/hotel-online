@extends('layouts.admin-panel')

@section('page-title', 'Daftar Pesanan Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; }
    .btn-primary { display: inline-flex; align-items: center; gap: .45rem; background: #8199a5; color: #fff; font-size: .875rem; font-weight: 600; padding: .55rem 1.2rem; border-radius: 10px; text-decoration: none; transition: background .2s, box-shadow .2s; box-shadow: 0 4px 14px rgba(129,153,165,.35); }
    .btn-primary:hover { background: #3a69e8; }
    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden; }
    .table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f1f6; }
    .table-card-header h3 { font-size: 1rem; font-weight: 700; color: #1a1d2e; }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #f8f9fc; }
    th { text-align: left; padding: .85rem 1.25rem; font-size: .75rem; font-weight: 600; color: #8a8fa8; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #f0f1f6; }
    
    /* Column widths for bookings table */
    th:nth-child(1),
    td:nth-child(1) { width: 5%; }
    
    th:nth-child(2),
    td:nth-child(2) { width: 15%; }
    
    th:nth-child(3),
    td:nth-child(3) { width: 12%; }
    
    th:nth-child(4),
    td:nth-child(4) { width: 18%; }
    
    th:nth-child(5),
    td:nth-child(5) { width: 12%; }
    
    th:nth-child(6),
    td:nth-child(6) { width: 12%; }
    
    th:nth-child(7),
    td:nth-child(7) { width: 16%; }
    
    td { padding: 1rem 1.25rem; font-size: .875rem; color: #3d4157; vertical-align: middle; }
    tbody tr:hover { background: #fafbff; }
    .center { text-align: center; }
    .badge { padding: .25rem .6rem; border-radius: 12px; font-size: .75rem; font-weight: 600; }
    .badge-primary { background: #dbeafe; color: #1d4ed8; }
    .badge-info { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fde68a; color: #92400e; }
    .status-confirmed { background: #dbfbed; color: #166534; }
    .status-checked_in { background: #bfdbfe; color: #1e3a8a; }
    .status-checked_out { background: #dbeafe; color: #1d4ed8; }
    .status-cancelled { background: #fee2e2; color: #b91c1c; }

    .status-checked-out { 
    background: #e0e7ff; 
    color: #4338ca; 
    }

    .status-checked-in { 
    background: #e0f2fe; 
    color: #0369a1; 
    }


</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert-success" style="background:#eafaf1; border-left:4px solid #34d399; color:#065f46; padding:.85rem 1.1rem; border-radius:10px; margin-bottom:1.4rem; font-size:.875rem; font-weight:500;">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <h2>Pesanan Kamar</h2>
        <a href="{{ route('bookings.create') }}" class="btn-primary">Tambah Pesanan</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Kamar</th>
                    <th>Periode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->guest->name }}<br><small>{{ $booking->guest->email }}</small></td>
                        <td>{{ $booking->room->room_number }} ({{ $booking->room->type->name ?? 'Tipe tidak diketahui' }})</td>
                        <td>{{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }}</td>
                        <td>Rp {{ number_format($booking->total_price, 2, ',', '.') }}</td>
                        <td><span class="badge status-{{ str_replace('_', '-', $booking->status) }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span></td>
                        <td class="center">
                            <a href="{{ route('bookings.show', $booking) }}" class="badge badge-info">Lihat</a>
                            <a href="{{ route('bookings.edit', $booking) }}" class="badge badge-primary" style="margin-left:.3rem;">Ubah</a>
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display:inline-block; margin-left:.35rem;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus pesanan kamar #{{ $booking->id }}?')" class="badge" style="background:#fee2e2;color:#dc2626;border:none;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2rem;color:#b0b5cc;">Belum ada pesanan kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection