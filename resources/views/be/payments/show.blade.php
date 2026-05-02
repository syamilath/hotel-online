<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - Admin</title>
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
        .container { max-width: 1000px; margin: 0 auto; padding: 2rem; }
        .header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--blue-dark);
        }
        .header h1 { font-size: 2rem; color: var(--blue-deeper); margin: 0; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
        .card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card-title { font-size: 0.9rem; font-weight: 600; text-transform: uppercase; color: var(--blue-slate); margin-bottom: 1rem; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 0.8rem; }
        .info-label { color: var(--blue-slate); font-size: 0.9rem; }
        .info-value { font-weight: 600; color: var(--blue-deeper); }
        .proof-image {
            max-width: 100%;
            border-radius: 10px;
            margin-top: 1rem;
            border: 2px solid var(--blue-slate);
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #dcfce7; color: #166534; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--blue-slate);
            border-radius: 5px;
            font-family: inherit;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }
        .btn-success {
            background: #10b981;
            color: white;
        }
        .btn-success:hover { background: #059669; }
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        .btn-danger:hover { background: #dc2626; }
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-file-invoice-dollar"></i> Detail Pembayaran</h1>
        <span class="status-badge status-{{ $payment->verification_status }}">
            {{ $payment->verification_status === 'pending' ? 'Menunggu' : 
               ($payment->verification_status === 'verified' ? 'Terverifikasi' : 'Ditolak') }}
        </span>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid">
        <!-- Informasi Pembayaran -->
        <div class="card">
            <div class="card-title"><i class="fas fa-money-bill-wave"></i> Informasi Pembayaran</div>
            <div class="info-row">
                <span class="info-label">ID Pembayaran</span>
                <span class="info-value">#{{ $payment->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jumlah</span>
                <span class="info-value">Rp {{ number_format($payment->amount) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Metode</span>
                <span class="info-value">
                    @if($payment->payment_method === 'midtrans')
                        <i class="fas fa-credit-card"></i> Midtrans
                    @elseif($payment->payment_method === 'bank_transfer')
                        <i class="fas fa-building"></i> Transfer Bank
                    @else
                        <i class="fas fa-money-bill-wave"></i> Tunai
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Status Pembayaran</span>
                <span class="info-value">{{ ucfirst($payment->payment_status) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Dibuat</span>
                <span class="info-value">{{ $payment->created_at->format('d M Y H:i') }}</span>
            </div>

            @if($payment->bankAccount)
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
                    <div style="font-weight: 600; margin-bottom: 0.5rem;">Detail Bank</div>
                    <div class="info-row">
                        <span class="info-label">Bank</span>
                        <span class="info-value">{{ $payment->bankAccount->bank_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Rekening</span>
                        <span class="info-value">{{ $payment->bankAccount->account_number }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Atas Nama</span>
                        <span class="info-value">{{ $payment->bankAccount->account_holder_name }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Informasi Booking -->
        <div class="card">
            <div class="card-title"><i class="fas fa-calendar"></i> Informasi Booking</div>
            <div class="info-row">
                <span class="info-label">ID Booking</span>
                <span class="info-value">#{{ $payment->booking->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tamu</span>
                <span class="info-value">{{ $payment->booking->guest->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $payment->booking->guest->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kamar</span>
                <span class="info-value">{{ $payment->booking->room->type->name }} (#{{ $payment->booking->room->room_number }})</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-in</span>
                <span class="info-value">{{ $payment->booking->check_in->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-out</span>
                <span class="info-value">{{ $payment->booking->check_out->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Malam</span>
                <span class="info-value">{{ $payment->booking->nights }}</span>
            </div>
        </div>
    </div>

    <!-- Bukti Transfer -->
    @if($payment->payment_proof_path)
        <div class="card">
            <div class="card-title"><i class="fas fa-image"></i> Bukti Transfer</div>
            <img src="{{ asset('storage/' . $payment->payment_proof_path) }}" alt="Bukti Transfer" class="proof-image">
        </div>
    @endif

    <!-- Form Verifikasi -->
    @if($payment->verification_status === 'pending')
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Form Setujui -->
            <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="card">
                @csrf
                <div class="card-title"><i class="fas fa-check-circle"></i> Setujui Pembayaran</div>
                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <textarea name="note" rows="3" placeholder="Tambahkan catatan verifikasi..."></textarea>
                </div>
                <button type="submit" class="btn btn-success" onclick="return confirm('Setujui pembayaran ini?')">
                    <i class="fas fa-check"></i> Setujui Pembayaran
                </button>
            </form>

            <!-- Form Tolak -->
            <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="card">
                @csrf
                <div class="card-title"><i class="fas fa-times-circle"></i> Tolak Pembayaran</div>
                <div class="form-group">
                    <label>Alasan Penolakan <span style="color: red;">*</span></label>
                    <textarea name="reason" rows="3" required placeholder="Mengapa pembayaran ditolak?"></textarea>
                </div>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak pembayaran ini?')">
                    <i class="fas fa-times"></i> Tolak Pembayaran
                </button>
            </form>
        </div>
    @elseif($payment->verification_status === 'verified' || $payment->verification_status === 'rejected')
        <div class="card">
            <div class="card-title">
                @if($payment->verification_status === 'verified')
                    <i class="fas fa-check-circle"></i> Verifikasi Selesai
                @else
                    <i class="fas fa-times-circle"></i> Pembayaran Ditolak
                @endif
            </div>
            @if($payment->verifiedByUser)
                <div class="info-row">
                    <span class="info-label">Diverifikasi oleh</span>
                    <span class="info-value">{{ $payment->verifiedByUser->name }}</span>
                </div>
            @endif
            @if($payment->verified_at)
                <div class="info-row">
                    <span class="info-label">Tanggal Verifikasi</span>
                    <span class="info-value">{{ $payment->verified_at->format('d M Y H:i') }}</span>
                </div>
            @endif
            @if($payment->verification_note)
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
                    <div style="font-weight: 600; margin-bottom: 0.5rem;">
                        {{ $payment->verification_status === 'verified' ? 'Catatan' : 'Alasan Penolakan' }}
                    </div>
                    <p>{{ $payment->verification_note }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
</body>
</html>
