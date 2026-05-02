@extends('layouts.admin-panel')

@section('page-title', 'Daftar Pesanan Restoran')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; }
    .btn-primary { display: inline-flex; align-items: center; gap: .45rem; background: #8199a5; color: #fff; font-size: .875rem; font-weight: 600; padding: .55rem 1.2rem; border-radius: 10px; text-decoration: none; transition: background .2s, box-shadow .2s; box-shadow: 0 4px 14px rgba(129,153,165,.35); }
    .btn-primary:hover { background: #3a69e8; }
    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden; }
    .table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f0f1f6; }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #f8f9fc; }
    th { text-align: left; padding: .85rem 1.25rem; font-size: .75rem; font-weight: 600; color: #8a8fa8; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #f0f1f6; }
    
    /* Column widths for restaurant orders table */
    th:nth-child(1),
    td:nth-child(1) { width: 5%; }
    
    th:nth-child(2),
    td:nth-child(2) { width: 15%; }
    
    th:nth-child(3),
    td:nth-child(3) { width: 22%; }
    
    th:nth-child(4),
    td:nth-child(4) { width: 12%; }
    
    th:nth-child(5),
    td:nth-child(5) { width: 12%; }
    
    th:nth-child(6),
    td:nth-child(6) { width: 14%; }
    
    td { padding: 1rem 1.25rem; font-size: .875rem; color: #3d4157; vertical-align: top; }
    tbody tr:hover { background: #fafbff; }
    .center { text-align: center; }
    .badge { padding: .25rem .6rem; border-radius: 12px; font-size: .75rem; font-weight: 600; }
    .badge-primary { background: #dbeafe; color: #1d4ed8; }
    .badge-info { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fde68a; color: #92400e; }
    .status-confirmed { background: #bbf7d0; color: #065f46; }
    .status-ordered { background: #bfdbfe; color: #1e3a8a; }
    .status-paid { background: #bbf7d0; color: #065f46; }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert-success" style="background:#eafaf1; border-left:4px solid #34d399; color:#065f46; padding:.85rem 1.1rem; border-radius:10px; margin-bottom:1.4rem; font-size:.875rem; font-weight:500;">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <h2>Pesanan Restoran</h2>
        <a href="{{ route('restaurant-orders.create') }}" class="btn-primary">Tambah Pesanan</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name }}<br><small>{{ $order->user->email }}</small></td>
                        <td>
                            @foreach($order->details as $detail)
                                <strong>{{ $detail->menu->name }}</strong> x {{ $detail->quantity }}<br>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($order->total_price, 2, ',', '.') }}</td>
                        <td><span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td class="center">
                            <a href="{{ route('restaurant-orders.show', $order) }}" class="badge badge-info">Lihat</a>
                            <a href="{{ route('restaurant-orders.edit', $order) }}" class="badge badge-primary" style="margin-left:.3rem;">Ubah</a>
                            <form action="{{ route('restaurant-orders.destroy', $order) }}" method="POST" style="display:inline-block; margin-left:.35rem;">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus pesanan #{{ $order->id }}?')" class="badge" style="background:#fee2e2;color:#dc2626;border:none;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:2rem;color:#b0b5cc;">Belum ada pesanan restoran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection