@extends('layouts.admin-panel')

@section('page-title', 'Detail Pesanan Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .page-header { 
        display: flex; 
        align-items: center; 
        justify-content: space-between;
        gap: .85rem; 
        margin-bottom: 2rem; 
    }
    
    .header-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .back-btn { 
        width: 40px; 
        height: 40px; 
        background: #fff; 
        border-radius: 12px; 
        box-shadow: 0 2px 8px rgba(0,0,0,.07); 
        color: #8199a5; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        text-decoration: none;
        font-size: 1.2rem;
        transition: all 0.3s;
    }
    
    .back-btn:hover {
        background: #f5f7fa;
        color: #253b45;
    }
    
    .page-header h2 {
        font-size: 1.8rem;
        color: #253b45;
        margin: 0;
        font-weight: 700;
    }
    
    .status-badge-header {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .status-pending { background: #fde68a; color: #92400e; }
    .status-confirmed { background: #dbfbed; color: #166534; }
    .status-checked_in { background: #bfdbfe; color: #1e3a8a; }
    .status-checked_out { background: #dbeafe; color: #1d4ed8; }
    .status-cancelled { background: #fee2e2; color: #b91c1c; }
    
    .card { 
        background: #fff; 
        border-radius: 16px; 
        box-shadow: 0 2px 16px rgba(0,0,0,.07); 
        padding: 2rem; 
        margin-bottom: 1.5rem;
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #253b45;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    
    .section-title i {
        color: #8199a5;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem 3rem;
        margin-bottom: 2rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 0.9rem;
        color: #8199a5;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.4rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #253b45;
        font-weight: 600;
    }
    
    .info-value.email {
        color: #4b5c68;
        font-weight: 500;
        font-size: 0.95rem;
    }
    
    .divider {
        border-top: 1px solid #f0f1f6;
        margin: 2rem 0;
    }
    
    .payment-proof-section {
        margin-top: 2rem;
        padding: 1.5rem;
        background: #f8f9fb;
        border-radius: 12px;
        border: 1px solid #e8eaf0;
    }
    
    .payment-proof-image {
        max-width: 100%;
        max-height: 400px;
        border-radius: 12px;
        margin-top: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        object-fit: cover;
    }
    
    .no-proof {
        color: #8199a5;
        font-style: italic;
        margin-top: 1rem;
        font-size: 0.95rem;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #8199a5;
        color: #fff;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }
    
    .btn-edit:hover {
        background: #6a7d8a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-edit {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <div class="header-title">
            <a href="{{ route('bookings.index') }}" class="back-btn">&larr;</a>
            <div>
                <h2>Detail Pesanan #{{ $booking->id }}</h2>
            </div>
        </div>
        <span class="status-badge-header status-{{ $booking->status }}">
            <i class="fas fa-circle-dot"></i> {{ str_replace('_', ' ', ucfirst($booking->status)) }}
        </span>
    </div>

    <!-- Informasi Pesanan -->
    <div class="card">
        <div class="section-title">
            <i class="fas fa-user-circle"></i> Informasi Pelanggan
        </div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Nama Pelanggan</span>
                <span class="info-value">{{ $booking->guest->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value email">{{ $booking->guest->email }}</span>
            </div>
        </div>
    </div>

    <!-- Informasi Kamar & Periode -->
    <div class="card">
        <div class="section-title">
            <i class="fas fa-door-open"></i> Informasi Kamar
        </div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Nomor Kamar</span>
                <span class="info-value">{{ $booking->room->room_number }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tipe Kamar</span>
                <span class="info-value">{{ $booking->room->type->name ?? 'Tipe tidak diketahui' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Check-in</span>
                <span class="info-value">{{ $booking->check_in->format('d M Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Check-out</span>
                <span class="info-value">{{ $booking->check_out->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Informasi Pembayaran -->
    <div class="card">
        <div class="section-title">
            <i class="fas fa-credit-card"></i> Informasi Pembayaran
        </div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Total Harga</span>
                <span class="info-value" style="color: #10b981;">Rp {{ number_format($booking->total_price, 2, ',', '.') }}</span>
            </div>
            @if($booking->payment)
                <div class="info-item">
                    <span class="info-label">Metode Pembayaran</span>
                    <span class="info-value">
                        @if($booking->payment->payment_method === 'bank_transfer')
                            <i class="fas fa-building"></i> Transfer Bank
                        @elseif($booking->payment->payment_method === 'midtrans')
                            <i class="fas fa-credit-card"></i> Midtrans
                        @else
                            <i class="fas fa-money-bill-wave"></i> Tunai
                        @endif
                    </span>
                </div>

                @if($booking->payment->payment_method === 'bank_transfer')
                    <div class="info-item">
                        <span class="info-label">Status Verifikasi</span>
                        <span class="info-value">
                            @if($booking->payment->verification_status === 'pending')
                                <span style="color: #f59e0b;">Menunggu Verifikasi</span>
                            @elseif($booking->payment->verification_status === 'verified')
                                <span style="color: #10b981;">✓ Terverifikasi</span>
                            @else
                                <span style="color: #ef4444;">✕ Ditolak</span>
                            @endif
                        </span>
                    </div>
                @elseif($booking->payment->payment_method === 'midtrans')
                    <div class="info-item">
                        <span class="info-label">Status Pembayaran Midtrans</span>
                        <span class="info-value">
                            @if(($booking->payment->midtrans_status === 'settlement' || $booking->payment->midtrans_status === 'capture') || $booking->payment->payment_status === 'completed')
                                <span style="color: #10b981;">✓ Sukses</span>
                            @elseif($booking->payment->midtrans_status === 'pending')
                                <span style="color: #f59e0b;">Menunggu Pembayaran</span>
                            @elseif(in_array($booking->payment->midtrans_status, ['deny', 'cancel', 'expire']))
                                <span style="color: #ef4444;">Gagal / Dibatalkan</span>
                            @else
                                <span style="color: #64748b;">{{ ucfirst($booking->payment->midtrans_status ?? 'Unknown') }}</span>
                            @endif
                        </span>
                    </div>
                @endif
            @endif
        </div>

        <!-- Bukti Transfer (Foto) -->
        @if($booking->payment && $booking->payment->payment_method === 'bank_transfer')
            <div class="divider"></div>
            <div class="payment-proof-section">
                <div class="section-title">
                    <i class="fas fa-image"></i> Bukti Transfer
                </div>
                @if($booking->payment->payment_proof_path)
                    <img src="{{ asset('storage/' . $booking->payment->payment_proof_path) }}" 
                         alt="Bukti Transfer" 
                         class="payment-proof-image">
                @else
                    <p class="no-proof">Belum ada bukti transfer yang diunggah</p>
                @endif
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('bookings.edit', $booking) }}" class="btn-edit">
            <i class="fas fa-edit"></i> Ubah Pesanan
        </a>
    </div>
@endsection
