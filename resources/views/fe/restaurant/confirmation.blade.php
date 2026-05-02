<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title noprint>Pesanan Berhasil — Essence Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color:
        
        
        var(--text-dark); -webkit-font-smoothing: antialiased; }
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
        .order-item { display: flex; gap: 1rem; padding: 1rem; background: var(--cream); border-radius: 12px; align-items: flex-start; justify-content: space-between; }
        .item-info { flex: 1; }
        .item-name { font-weight: 600; color: var(--text-dark); margin-bottom: 0.3rem; }
        .item-qty { font-size: 0.85rem; color: var(--text-mid); }
        .item-total { font-weight: 600; color: var(--text-dark); white-space: nowrap; }

        .info-row { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--blue-pale); }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-label { color: var(--text-mid); font-size: 0.9rem; }
        .info-value { font-weight: 600; color: var(--text-dark); }
        .status-badge {
            display: inline-block; padding: 0.4rem 0.9rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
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
        .footer-bottom p { font-size: 0.75rem; }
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
                <a href="{{ route('restaurant.orders') }}" class="dropdown-item"><i class="fas fa-utensils"></i> My Orders</a>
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
    @php
        $payment = $order->payment;
        $isMidtrans = $payment && $payment->payment_method === 'midtrans';
        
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
    @endphp

    <div class="success-header slide-up">
        <div class="success-icon pulse-animation">
            <i class="fas fa-check checkmark-animation"></i>
        </div>
        <h1 class="success-title">Restaurant Order Created Successfully</h1>
        <p class="success-subtitle">
            @if($isPaid)
                Your payment was successful! Your order is being processed and will be ready for pickup.
            @elseif($isMidtrans)
                Your order has been received. Please complete your payment via Midtrans.
            @else
                Your order has been received. Please settle the payment at the restaurant counter or upon pickup.
            @endif
        </p>
    </div>

    <div class="confirmation-grid">
        <div>
            <div class="detail-card slide-up" style="animation-delay: 0.1s;">
                <h2 class="card-title">Order Details</h2>
                <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                    @foreach($order->details as $detail)
                        <div class="order-item">
                            <div class="item-info">
                                <div class="item-name">{{ $detail->menu->name }}</div>
                                <div class="item-qty">{{ $detail->quantity }}x Rp {{ number_format($detail->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="item-total">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="total-row">
                    <span class="total-label">Total Payment</span>
                    <span class="total-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="detail-card slide-up" style="animation-delay: 0.2s;">
                <h2 class="card-title">Payment Information</h2>
                
                <div class="info-row">
                    <span class="info-label">Order Number</span>
                    <span class="info-value">#{{ $order->id }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Payment Method</span>
                    <span class="info-value">
                        @if($isMidtrans)
                            <i class="fas fa-credit-card" style="margin-right: 0.5rem;"></i> Midtrans (Online)
                        @else
                            <i class="fas fa-money-bill-wave" style="margin-right: 0.5rem;"></i> Pay at Restaurant
                        @endif
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Payment Status</span>
                    <span class="info-value">
                        @php
                            $isPending = $payment && ($payment->payment_status === 'pending' || $payment->verification_status === 'pending' || $payment->midtrans_status === 'pending');
                        @endphp
                        @if($isPaid)
                            <span class="status-badge status-paid"><i class="fas fa-check-circle"></i> Paid</span>
                        @elseif($isMidtrans && $isPending)
                            <span class="status-badge status-pending"><i class="fas fa-hourglass-half"></i> Awaiting Payment</span>
                        @else
                            <span class="status-badge status-unpaid"><i class="fas fa-clock"></i> Unpaid</span>
                        @endif
                    </span>
                </div>

                <div class="info-box" style="margin-top: 1.5rem;">
                    @if($isMidtrans)
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Midtrans supports various payment methods: Bank Transfer, Virtual Account, QRIS, E-Wallets, and Credit Cards.
                    @else
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Please complete your payment during order pickup or at the restaurant cashier.
                    @endif
                </div>
            </div>

           <div class="detail-card slide-up" style="animation-delay: 0.15s;">
            <h2 class="card-title">Order Confirmation</h2>
                <div class="info-box">
                    <div><b>Order ID:</b> #{{ $order->id }}</div>
                    <div><b>Customer Name:</b> {{ $order->user->name ?? '-' }}</div>
                    <div><b>Order Date:</b> {{ $order->created_at->format('d M Y H:i') }}</div>
                    
                    <div style="margin-top: 0.7rem; color: #4a6572; font-size: 0.92em;">
                        Please present this confirmation when picking up your order. You may <b>screenshot</b> or <b>print</b> this page as proof of purchase.
                    </div>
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
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Save Order Number</div>
                            <div>Keep order <strong>#{{ $order->id }}</strong> as a reference for your transaction.</div>
                        </div>
                    </div>

                    @if($isMidtrans)
                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-2"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Complete Payment</div>
                            <div>Follow the Midtrans instructions to finish your payment.</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-3"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Monitor Status</div>
                            <div>Your order status will be updated automatically once payment is verified.</div>
                        </div>
                    </div>
                    @else
                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-2"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Pay at Venue</div>
                            <div>Pay directly at the cashier when you arrive to pick up your food.</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <div style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: var(--cream); flex-shrink: 0; color: var(--text-mid);">
                            <i class="fas fa-3"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.2rem;">Pick Up Order</div>
                            <div>Pick up your order at the designated time.</div>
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
                    <div style="font-size: 0.9rem; color: var(--text-mid);">Your order has been paid and is now being prepared.</div>
                </div>
            @endif

            <div class="action-buttons">
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Proof of Order
                </button>
                <a href="{{ route('restaurant.orders') }}" class="btn btn-primary">
                    <i class="fas fa-utensils"></i> View My Orders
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
        <div class="report-title">RESTAURANT ORDER RECEIPT</div>
        <div class="print-meta">
            Order Number: <strong>#{{ $order->id }}</strong> |
            Customer Name: <strong>{{ $order->user->name ?? '-' }}</strong> |
            Status: <strong>{{ ucfirst($order->status) }}</strong>
        </div>

        <table class="print-summary-table">
            <tr class="section-head">
                <td colspan="2">ORDER SUMMARY</td>
            </tr>
            <tr><td>Order ID</td><td>#{{ $order->id }}</td></tr>
            <tr><td>Customer Name</td><td>{{ $order->user->name ?? '-' }}</td></tr>
            <tr><td>Order Date</td><td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
            <tr><td>Total Payment</td><td>IDR {{ number_format($order->total_price, 0, ',', '.') }}</td></tr>
        </table>

        <table class="detail-table">
            <tr class="section-head">
                <td colspan="2">ORDER DETAILS</td>
            </tr>
            @foreach($order->details as $detail)
                <tr>
                    <td style="width: 35%; font-weight: 700;">{{ $detail->menu->name }}</td>
                    <td>
                        {{ $detail->quantity }} x IDR {{ number_format($detail->price, 0, ',', '.') }}<br>
                        Subtotal: IDR {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td>Payment Status</td>
                <td>{{ $order->payment?->payment_status ? ucfirst($order->payment->payment_status) : 'N/A' }}</td>
            </tr>
        </table>

        <div class="print-note">
            Please present this receipt when picking up your order. If necessary, restaurant staff will verify your order using the reference number provided above.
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
                <li><a href="#">Junior Suite Room</a></li>
                <li><a href="#">Suite Room</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Amenities</h4>
            <ul>
                <li><a href="#">Swimming Pool</a></li>
                <li><a href="#">Fitness Center</a></li>
                <li><a href="#">Spa</a></li>
                <li><a href="#">Conference</a></li>
                <li><a href="#">Restaurant</a></li>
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
        <p>&copy; Essence Hotel. All rights reserved.</p>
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
        if (!wrapper.contains(event.target)) {
            document.getElementById('userDropdown').classList.remove('active');
        }
    });
</script>

</body>
</html>
