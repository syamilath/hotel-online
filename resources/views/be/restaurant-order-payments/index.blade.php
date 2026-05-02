<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran Restoran - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --blue-deeper: #253b45;
            --blue-dark: #3d5a66;
            --blue-slate: #8099a4;
            --cream: #f5f3ef;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--cream);
            color: #1a2e35;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--blue-dark);
        }
        .header h1 { font-size: 2rem; color: var(--blue-deeper); margin: 0; }
        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .filters select {
            padding: 0.5rem 1rem;
            border: 1px solid var(--blue-slate);
            border-radius: 5px;
            background: white;
            font-size: 0.9rem;
        }
        .filters button {
            padding: 0.5rem 1.5rem;
            background: var(--blue-dark);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
        }
        .table-wrapper {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: var(--blue-deeper);
            color: white;
        }
        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        tr:hover { background: #fafafa; }
        .status-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #dcfce7; color: #166534; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary {
            background: var(--blue-dark);
            color: white;
        }
        .btn-primary:hover { background: var(--blue-deeper); }
        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--blue-slate);
        }
        .amount {
            font-weight: 600;
            color: var(--blue-deeper);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-utensils"></i> Verifikasi Pembayaran Restoran</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="filters">
        <form method="GET" style="display: flex; gap: 1rem;">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <select name="method">
                <option value="">Semua Metode</option>
                <option value="midtrans" {{ request('method') === 'midtrans' ? 'selected' : '' }}>Midtrans</option>
                <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Tunai</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    @if($payments->count() > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Nama Pemesan</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td><strong>#{{ $payment->restaurant_order_id }}</strong></td>
                            <td>{{ $payment->restaurantOrder->user->name ?? 'N/A' }}</td>
                            <td class="amount">Rp {{ number_format($payment->amount) }}</td>
                            <td>
                                @if($payment->payment_method === 'midtrans')
                                    <i class="fas fa-credit-card"></i> Midtrans
                                @elseif($payment->payment_method === 'bank_transfer')
                                    <i class="fas fa-building"></i> Transfer Bank
                                @else
                                    <i class="fas fa-money-bill-wave"></i> Tunai
                                @endif
                            </td>
                            <td>
                                <span class="status-badge status-{{ $payment->verification_status }}">
                                    {{ $payment->verification_status === 'pending' ? 'Menunggu' : 
                                       ($payment->verification_status === 'verified' ? 'Terverifikasi' : 'Ditolak') }}
                                </span>
                            </td>
                            <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.restaurant-order-payments.show', $payment) }}" class="btn btn-primary btn-small">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem;">
            {{ $payments->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p>Tidak ada pembayaran restoran yang ditemukan</p>
        </div>
    @endif
</div>
</body>
</html>
