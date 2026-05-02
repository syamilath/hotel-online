@extends('layouts.app')

@section('content')
@php
    $payment = $booking->payment;
    $isMidtrans = $payment && $payment->payment_method === 'midtrans';
    
    // Check if payment is completed
    $isPaid = false;
    if ($payment) {
        if ($payment->payment_method === 'cash' && $payment->payment_status === 'completed') {
            $isPaid = true;
        }
        if ($payment->payment_method === 'midtrans' && 
            ($payment->midtrans_status === 'settlement' || $payment->midtrans_status === 'capture')) {
            $isPaid = true;
        }
    }
    $isPending = $payment && ($payment->payment_status === 'pending' || $payment->verification_status === 'pending' || $payment->midtrans_status === 'pending');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil — Hotel Kita</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('fe.partials.scroll-smoother')
    <style>
        :root {
            --blue-slate: #8099a4;
            --blue-dark: #3d5a66;
            --blue-deeper: #253b45;
            --blue-light: #b8ccd4;
            --blue-pale: #dde8ec;
            --cream: #f5f3ef;
            --white: #ffffff;
            --text-dark: #1a2e35;
            --text-mid: #4a6572;
            --success: #10b981;
            --success-light: #d1fae5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text-dark); -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes checkmark { 0% { transform: scale(0) rotate(-45deg); } 50% { transform: scale(1.2); } 100% { transform: scale(1) rotate(0); } }

        .fade-in { animation: fadeIn 0.6s ease-out; }
        .slide-up { animation: slideUp 0.7s ease-out; }
        .pulse-animation { animation: pulse 2s ease-in-out infinite; }
        .checkmark-animation { animation: checkmark 0.6s ease-out; }

        nav {
            position: fixed; top: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 2rem; background: transparent; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            margin: 14px auto; width: 95%; left: 50%; transform: translateX(-50%); border-radius: 14px; height: 62px;
        }
        .nav-logo { display: flex; align-items: center; }
        .nav-logo img { border-radius: 5px; width: auto; height: 45px; }
        .nav-links { display: flex; gap: 2.5rem; }
        .nav-links a { font-size: 0.88rem; font-weight: 400; color: var(--text-mid); text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: var(--text-dark); }
        .nav-btn, .user-btn {
            background: var(--blue-deeper); color: #fff; padding: 0.6rem 1.4rem; border-radius: 5px; font-size: 0.78rem;
            font-weight: 600; border: none; cursor: pointer; transition: all 0.3s; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;
        }
        .nav-btn:hover, .user-btn:hover { background: var(--blue-dark); }
        .user-dropdown-wrapper { position: relative; }
        .dropdown-menu {
            position: absolute; top: 100%; right: 0; background: var(--white); border: 1px solid var(--blue-pale); border-radius: 12px;
            min-width: 200px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: none; flex-direction: column; z-index: 1000; margin-top: 0.5rem; overflow: hidden;
        }
        .dropdown-menu.active { display: flex; }
        .dropdown-item {
            padding: 0.8rem 1.2rem; color: var(--text-dark); text-decoration: none; font-size: 0.85rem; border-bottom: 1px solid var(--cream); transition: background 0.2s;
        }
        .dropdown-item:last-child { border-bottom: none; }
        .dropdown-item:hover { background: var(--cream); }
        .dropdown-logout { color: #dc2626; }
        .dropdown-logout:hover { background: #fee2e2; }

        .confirmation-container { margin-top: 120px; padding: 2rem 4rem 5rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
        .success-header { text-align: center; margin-bottom: 3rem; }
        .success-icon {
            width: 100px; height: 100px; margin: 0 auto 1.5rem; 
            background: var(--success-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;
        }
        .success-icon i { color: var(--success); font-size: 2.5rem; }
        .success-title { font-size: 2.2rem; margin-bottom: 0.5rem; color: var(--text-dark); font-weight: 700; }
        .success-subtitle { font-size: 1rem; color: var(--text-mid); margin-bottom: 0; }
        
        .confirmation-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2.5rem; align-items: start; }
        .detail-card, .sidebar-card {
            background: var(--white); border: 1px solid var(--blue-pale); border-radius: 18px; padding: 2rem;
        }
        .detail-card { display: flex; flex-direction: column; gap: 2rem; margin-bottom: 2rem;}
        .sidebar-card { position: sticky; top: 100px; }
        
        .card-title { font-size: 1rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--blue-dark); margin-bottom: 1.5rem; }
        .info-row { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--blue-pale); }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-label { color: var(--text-mid); font-size: 0.9rem; }
        .info-value { font-weight: 600; color: var(--text-dark); }
        .status-badge {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.9rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
        }
        .status-paid { background: #d1fae5; color: var(--success); }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-unpaid { background: #f3f4f6; color: var(--text-mid); }

        .info-box {
            background: var(--cream); border: 1px solid var(--blue-pale); border-radius: 12px; padding: 1rem;
            font-size: 0.85rem; color: var(--text-mid); line-height: 1.6;
        }

        .action-buttons { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
        .btn { padding: 0.9rem 1.5rem; border-radius: 12px; font-size: 0.85rem; font-weight: 600; text-decoration: none; 
               text-align: center; transition: all 0.3s; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .btn-primary { background: var(--blue-deeper); color: #fff; }
        .btn-primary:hover { background: var(--blue-dark); transform: translateY(-2px); box-shadow: 0 8px 16px rgba(37, 59, 69, 0.15); }
        .btn-secondary { background: transparent; border: 1.5px solid var(--blue-pale); color: var(--text-dark); }
        .btn-secondary:hover { background: var(--cream); border-color: var(--blue-dark); }
        .print-only { display: none; }

        .total-row { display: flex; justify-content: space-between; align-items: center; font-size: 1rem; padding-top: 1rem; border-top: 2px solid var(--blue-pale); margin-top: 1rem; }
        .total-label { color: var(--text-mid); }
        .total-value { font-size: 1.4rem; font-weight: 700; color: var(--blue-deeper); font-family: 'Playfair Display', serif; }

        footer { background: var(--blue-deeper); color: rgba(255,255,255,0.65); padding: 3.5rem 4rem 2.5rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-brand-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--white); margin-bottom: 0.8rem; }
        .footer-tagline { font-size: 0.82rem; line-height: 1.7; max-width: 220px; }
        .footer-col h4 { font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--blue-light); margin-bottom: 1.2rem; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
        .footer-col ul a { font-size: 0.83rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-col ul a:hover { color: var(--white); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .footer-bottom p { font-size: 0.75rem; margin: 0; }
        .footer-logo { height: 50px; width: auto; object-fit: contain; margin-bottom: 1rem; }

        @media (max-width: 900px) {
            .confirmation-container { padding: 1.5rem; }
            .confirmation-grid { grid-template-columns: 1fr; }
            .sidebar-card { position: static; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
            footer { padding: 3rem 1.5rem 2rem; }
            nav { width: 100%; padding: 1rem 1.5rem; left: 0; transform: none; border-radius: 0; margin: 0; }
        }

        @media (max-width: 640px) {
            .success-header { margin-bottom: 2rem; }
            .success-title { font-size: 1.6rem; }
            .success-icon { width: 80px; height: 80px; }
            .success-icon i { font-size: 2rem; }
            .confirmation-container { margin-top: 80px; padding: 1rem; }
            .detail-card, .sidebar-card { padding: 1.5rem; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 0.8rem; text-align: center; }
        }

        @media print {
            @page { size: A4; margin: 1.5cm; }
            html, body { margin: 0 !important; padding: 0 !important; background: #fff !important; }
            nav, footer, .confirmation-grid, .success-header { display: none !important; }
            .confirmation-container { margin: 0 !important; padding: 0 !important; max-width: none !important; }
            .print-only { display: block !important; }
            .print-sheet { width: 100%; }
            .kop-surat { display: flex; align-items: center; border-bottom: 3px solid #000; padding-bottom: 5px; margin-bottom: 2px; }
            .kop-surat-border-bottom { border-bottom: 1px solid #000; margin-bottom: 18px; }
            .logo-area { width: 96px; flex: 0 0 96px; }
            .logo-area img { width: 78px; height: auto; }
            .instansi-area { flex: 1; text-align: center; transform: translateX(-46px); }
            .instansi-area h1, .instansi-area h2, .instansi-area p { margin: 0; line-height: 1.25; }
            .instansi-area h1 { font-size: 18pt; font-weight: 700; }
            .instansi-area h2 { font-size: 13pt; font-weight: 700; }
            .instansi-area p { font-size: 10pt; font-style: italic; margin-top: 2px; }
            .report-title { text-align: center; margin: 10px 0 16px; text-decoration: underline; font-size: 13pt; font-weight: 700; }
            .print-summary-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
            .print-summary-table td { padding: 9px 11px; border: 1px solid #000; font-size: 10.5pt; }
            .print-summary-table td:first-child { font-weight: 700; width: 58%; }
            .print-summary-table td:last-child { text-align: right; font-weight: 700; }
            .section-head td { background: #e8eef7 !important; text-align: center; font-weight: 700; font-size: 11pt; padding: 10px; }
            .detail-table { width: 100%; border-collapse: collapse; }
            .detail-table td { padding: 9px 11px; border: 1px solid #000; font-size: 10.5pt; }
            .detail-table td:first-child { width: 34%; font-weight: 700; background: #fafafa; }
            .print-note { margin-top: 16px; font-size: 10pt; color: #374151; line-height: 1.6; }
            .print-meta { font-size: 10pt; color: #374151; margin-bottom: 12px; }
        }
    </style>
</head>
<body>
<body>

<nav class="fade-in">
    <div class="nav-logo">
        <a href="/"><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo"></a>
    </div>
    <div class="nav-links">
        <a href="/">← Back to Home</a>
    </div>
    @if(auth()->check())
        <div class="user-dropdown-wrapper">
            <button class="user-btn" onclick="toggleDropdown()">
                @include('fe.partials.user-avatar')
                {{ auth()->user()->name }}
            </button>
            <div class="dropdown-menu" id="userDropdown">
                <a href="{{ route('profile.edit') }}" class="dropdown-item"><i class="fas fa-user"></i> Profile</a>
                <a href="{{ route('my-bookings') }}" class="dropdown-item"><i class="fas fa-key"></i> My Bookings</a>
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="dropdown-item dropdown-logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    @else
        <a href="{{ route('login') }}" class="nav-btn">Login</a>
    @endif
</nav>

<div class="confirmation-container">
    <div class="success-header slide-up">
        <div class="success-icon pulse-animation">
            <i class="fas fa-check checkmark-animation"></i>
        </div>
        <h1 class="success-title">Booking Successfully Created</h1>
        <p class="success-subtitle">
            @if($isPaid)
                Your payment was successful! Your booking is confirmed and the room has been reserved for you.
            @elseif($isMidtrans)
                Your booking has been received. Please complete your payment via Midtrans.
            @else
                Your booking has been received. Payment will be processed upon check-in at the hotel.
            @endif
        </p>
    </div>

    <div class="confirmation-grid">
        <div>
            <div class="detail-card slide-up" style="animation-delay: 0.1s;">
                <div>
                    <h2 class="card-title">Booking Details</h2>
                    <div class="info-row">
                        <span class="info-label">Booking Number</span>
                        <span class="info-value">#{{ $booking->id }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Room</span>
                        <span class="info-value">{{ $booking->room->room_number }} - {{ $booking->room->type->name ?? 'Standard' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Check-in</span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Check-out</span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Length of Stay</span>
                        <span class="info-value">{{ $booking->nights }} night(s)</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Breakfast</span>
                        <span class="info-value">{{ $booking->include_breakfast ? 'Included (+Rp 80.000)' : 'Not included' }}</span>
                    </div>
                    <div class="total-row">
                        <span class="total-label">Total Amount</span>
                        <span class="total-value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="detail-card slide-up" style="animation-delay: 0.2s;">
                <h2 class="card-title">Payment Information</h2>
                
                <div class="info-row">
                    <span class="info-label">Payment Method</span>
                    <span class="info-value">
                        @if($isMidtrans)
                            <i class="fas fa-credit-card" style="margin-right: 0.5rem;"></i> Midtrans
                        @else
                            <i class="fas fa-money-bill-wave" style="margin-right: 0.5rem;"></i> Pay at Check-in
                        @endif
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Payment Status</span>
                    <span class="info-value">
                        @if($isPaid)
                            <span class="status-badge status-paid"><i class="fas fa-check-circle"></i> Paid</span>
                        @elseif($isMidtrans && $isPending)
                            <span class="status-badge status-pending"><i class="fas fa-hourglass-half"></i> Pending</span>
                        @else
                            <span class="status-badge status-unpaid"><i class="fas fa-clock"></i> Unpaid</span>
                        @endif
                    </span>
                </div>

                <div class="info-box" style="margin-top: 1.5rem;">
                    @if($isMidtrans)
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Midtrans provides various payment methods: bank transfer, virtual account, QRIS, e-wallet, debit/credit cards, and installments.
                    @else
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Please complete your payment during check-in at the hotel front desk.
                    @endif
                </div>
            </div>

          <h2 class="card-title">Booking Confirmation</h2>
            <div class="info-box">
                <div><b>Booking Code:</b> #{{ $booking->id }}</div>
                <div><b>Guest Name:</b> {{ $booking->guest->name ?? '-' }}</div>
                <div><b>Booking Date:</b> {{ $booking->created_at->format('d M Y H:i') }}</div>
                <div><b>Room:</b> {{ $booking->room->room_number }} - {{ $booking->room->type->name ?? 'Standard' }}</div>
                
                <div style="margin-top: 0.7rem; color: #4a6572; font-size: 0.92em;">
                    Please present this confirmation during check-in. You may <b>screenshot</b> or <b>print</b> this page as proof of your booking.
                </div>
            </div>
        </div>

        <div class="sidebar-card slide-up" style="animation-delay: 0.3s;">
            @if(!$isPaid)
                <h2 class="card-title">Next Steps</h2>

                <div style="display: flex; flex-direction: column; gap: 1.2rem; font-size: 0.9rem; color: var(--text-mid); margin-bottom: 2rem;">
                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--success-light); flex-shrink: 0; color: var(--success);">
                            <i class="fas fa-check text-sm"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Save Booking Number</div>
                            <div>Your booking number is <strong>#{{ $booking->id }}</strong>. Please keep it for reference during check-in.</div>
                        </div>
                    </div>

                    @if($isMidtrans)
                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-2"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Complete Payment</div>
                            <div>Complete your payment via Midtrans using your preferred method.</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-3"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Enjoy Your Stay</div>
                            <div>Arrive at the hotel during check-in hours and enjoy your experience.</div>
                        </div>
                    </div>
                    @else
                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-2"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Prepare Payment</div>
                            <div>Prepare your payment to be settled upon arrival at the hotel.</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-3"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Check-in & Enjoy</div>
                            <div>Complete your check-in and enjoy an extraordinary stay.</div>
                        </div>
                    </div>
                    @endif
                </div>
            @else
                <div style="text-align: center; padding: 2rem 0;">
                    <div style="margin-bottom: 1rem;">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--success);"></i>
                    </div>
                    <div style="font-weight: 700; font-size: 1.1rem; color: var(--text-dark); margin-bottom: 0.5rem;">Payment Successful!</div>
                    <div style="font-size: 0.9rem; color: var(--text-mid);">Your booking is confirmed and your room is ready for you.</div>
                </div>
            @endif

            <div class="action-buttons">
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i>Print Proof of Order
                </button>
                <a href="{{ route('my-bookings') }}" class="btn btn-primary">
                    <i class="fas fa-key"></i> View My Bookings
                </a>
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
<div class="print-only">
    <div class="print-sheet">
        <div class="kop-surat">
            <div class="logo-area">
                <img src="{{ asset('img/logo3.png') }}" alt="Logo">
            </div>
            <div class="instansi-area">
                <h1>PT Essence Hotel</h1>
                <h2>South Jakarta - Indonesia</h2>
                <p>Jl. Sudirman No. 88, Central Jakarta 10220</p>
            </div>
        </div>
        <div class="kop-surat-border-bottom"></div>
        <div class="report-title">HOTEL BOOKING CONFIRMATION</div>
        <div class="print-meta">
            Booking Number: <strong>#{{ $booking->id }}</strong> |
            Guest Name: <strong>{{ $booking->guest->name ?? '-' }}</strong> |
            Status: <strong>{{ ucfirst($booking->status) }}</strong>
        </div>

        <table class="print-summary-table">
            <tr class="section-head">
                <td colspan="2">BOOKING SUMMARY</td>
            </tr>
            <tr><td>Booking Code</td><td>#{{ $booking->id }}</td></tr>
            <tr><td>Guest Name</td><td>{{ $booking->guest->name ?? '-' }}</td></tr>
            <tr><td>Booking Date</td><td>{{ $booking->created_at->format('d M Y H:i') }}</td></tr>
            <tr><td>Total Payment</td><td>IDR {{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
        </table>

        <table class="detail-table">
            <tr class="section-head">
                <td colspan="2">BOOKING DETAILS</td>
            </tr>
            <tr><td>Room</td><td>{{ $booking->room->room_number }} - {{ $booking->room->type->name ?? 'Standard' }}</td></tr>
            <tr><td>Check-in</td><td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</td></tr>
            <tr><td>Check-out</td><td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</td></tr>
            <tr><td>Duration</td><td>{{ $booking->nights }} night(s)</td></tr>
            <tr><td>Breakfast</td><td>{{ $booking->include_breakfast ? 'Included (+IDR 80,000)' : 'Not included' }}</td></tr>
            <tr><td>Payment Status</td><td>{{ $payment?->payment_status ? ucfirst($payment->payment_status) : 'N/A' }}</td></tr>
        </table>

        <div class="print-note">
            Please present this confirmation during check-in. Our hotel staff will verify your booking using the reference number provided above.
        </div>
    </div>
</div>
<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-brand-name">
                <a href="{{ url('/') }}"><img src="{{ asset('img/hotel-logo.png') }}" alt="HotelKita Logo" class="footer-logo"></a>
            </div>
            <p class="footer-tagline">Experience the purest essence of luxury stay, where every detail is meticulously crafted to ensure your ultimate comfort and tranquility.</p>
        </div>
        <div class="footer-col">
            <h4>Rooms</h4>
            <ul>
                <li><a href="#">Standard Room</a></li>
                <li><a href="#">Superior Room</a></li>
                <li><a href="#">Deluxe Room</a></li>
                <li><a href="#">Junior Suite</a></li>
                <li><a href="#">Suite Room</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Amenities</h4>
            <ul>
                <li><a href="#">Swimming Pool</a></li>
                <li><a href="#">Fitness Center</a></li>
                <li><a href="#">Spa & Wellness</a></li>
                <li><a href="#">Restaurant</a></li>
                <li><a href="#">Conference</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li><a href="#">+62 21 1234 5678</a></li>
                <li><a href="#">info@hotel.com</a></li>
                <li><a href="#">Support</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Booking</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Essence Hotel. All rights reserved.</p>
        <div style="display: flex; gap: 2rem;">
            <a href="#" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.75rem; transition: color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Privacy Policy</a>
            <a href="#" style="color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.75rem; transition: color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Terms & Conditions</a>
        </div>
    </div>
</footer>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('active');
    }

    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.user-dropdown-wrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            document.getElementById('userDropdown').classList.remove('active');
        }
    });
</script>

</body>
</html>
@endsection
