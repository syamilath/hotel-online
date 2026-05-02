<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midtrans Payment Restoran — Hotel Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('fe.partials.scroll-smoother')
    <style>
        :root {
            --blue-dark: #3d5a66;
            --blue-deeper: #253b45;
            --blue-light: #b8ccd4;
            --blue-pale: #dde8ec;
            --cream: #f5f3ef;
            --white: #ffffff;
            --text-dark: #1a2e35;
            --text-mid: #4a6572;
            --slate-deeper: #475569;
            --slate-dark: #334155;
            --slate-pale: #cbd5e1;
            --slate-ghost: #e2e8f0;
       

        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text-dark); -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
  
       
    /* NAV */
        nav {
            position: fixed; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 2rem;
            background: transparent;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            margin: 14px auto;
            width: 95%;
            left: 50%; transform: translateX(-50%);
            border-radius: var(--radius-lg);
            height: 62px;
        }
        .nav-logo {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.4rem; font-weight: 700;
            color: var(--ink);
            display: flex; align-items: center; gap: 0.7rem;
        }
        .nav-logo img { border-radius: var(--radius-sm); }
        .nav-links a {
            font-size: 0.88rem; font-weight: 400;
            color: var(--ink-mid); text-decoration: none;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--ink); }

        
          /* USER DROPDOWN */
        .user-dropdown-wrapper {
            position: relative;
        }

        .user-btn {
            background: var(--slate-deeper);
            color: #fff;
            padding: 0.6rem 1.4rem;
            border-radius: var(--radius-sm);
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 5px;
        }

        .user-btn:hover {
            background: var(--slate-dark);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-md);
            min-width: 200px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: none;
            flex-direction: column;
            z-index: 1000;
            margin-top: 0.5rem;
        }

        .dropdown-menu.active {
            display: flex;
        }

        .dropdown-item {
            padding: 0.8rem 1.2rem;
            color: var(--ink);
            text-decoration: none;
            font-size: 0.85rem;
            border-bottom: 1px solid var(--slate-ghost);
            transition: background 0.2s;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: var(--slate-ghost);
        }

        .dropdown-logout {
            color: #dc2626;
        }

        .dropdown-logout:hover {
            background: #fee2e2;
        }


        /* BREADCRUMB */
        .breadcrumb {
            margin-top: 100px;
            padding: 0 4rem;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-mid);
        }

        .breadcrumb a {
            color: var(--blue-dark);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover { color: var(--text-dark); }

        .page-wrap { margin-top: 120px; padding: 2rem 4rem 5rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
        .grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; }
        .card { background: var(--white); border: 1px solid var(--blue-pale); border-radius: 18px; padding: 2rem; }
        .item-row { display: flex; justify-content: space-between; gap: 1rem; padding-bottom: 0.9rem; margin-bottom: 0.9rem; border-bottom: 1px solid var(--cream); }
        .item-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .chip-wrap { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
        .chip { padding: 0.35rem 0.75rem; border-radius: 999px; border: 1px solid var(--blue-pale); font-size: 0.75rem; color: var(--text-mid); background: #fff; }
        .cta {
            width: 100%; margin-top: 1.5rem; padding: 1rem 1.2rem; border: none; border-radius: 12px; background: var(--blue-deeper);
            color: #fff; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
        }
        .cta:hover { background: var(--blue-dark); }
        .total-box { background: var(--blue-deeper); color: #fff; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }
     /* FOOTER */
        footer {
            background: var(--blue-deeper);
            color: rgba(255,255,255,0.65);
            padding: 3.5rem 4rem 2.5rem;
        }
        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem; margin-bottom: 3rem;
        }
        .footer-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem; color: var(--white); margin-bottom: 0.8rem;
        }
        .footer-tagline { font-size: 0.82rem; line-height: 1.7; max-width: 220px; }
        .footer-col h4 {
            font-size: 0.72rem; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--blue-light);
            margin-bottom: 1.2rem;
        }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
        .footer-col ul a {
            font-size: 0.83rem; color: rgba(255,255,255,0.55);
            text-decoration: none; transition: color 0.2s;
        }
        .footer-col ul a:hover { color: var(--white); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1.5rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-bottom p { font-size: 0.75rem; }

        .footer-logo {
            height: 50px;
            width: auto;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        @media (max-width: 900px) {
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
            .menu-detail-hero, .menu-content { padding: 1.5rem; grid-template-columns: 1fr; }
            footer { padding: 3rem 1.5rem 2rem; }
        }
    </style>
</head>
<body>
<nav>
    <div class="nav-logo">
        <a href="/"><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo" width="110" height="110">
        </a>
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
                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="{{ route('my-bookings') }}" class="dropdown-item">
                    <i class="fas fa-bookmark"></i> My Bookings
                </a>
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

<div class="page-wrap">
    <h1 style="font-size: 2.2rem; margin-bottom: 0.75rem;">Continue Restaurant Payment</h1>
    <p style="color: var(--text-mid); margin-bottom: 2rem;">Order ID #{{ $order->id }}</p>

    <div class="grid">
        <div class="card">
            <h2 style="font-size: 1.4rem; margin-bottom: 1.25rem;">Order Details</h2>
            @foreach($order->details as $detail)
                <div class="item-row">
                    <div>
                        <div style="font-weight: 600;">{{ $detail->menu->name }}</div>
                        <div style="font-size: 0.9rem; color: var(--text-mid);">{{ $detail->quantity }}x Rp {{ number_format($detail->price, 0, ',', '.') }}</div>
                    </div>
                    <div style="font-weight: 600;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                </div>
            @endforeach

            <h3 style="font-size: 1.1rem; margin: 1.75rem 0 0.5rem;">Payment via Midtrans</h3>
            <p style="color: var(--text-mid); line-height: 1.7;">Choose your final payment method directly from the Midtrans popup. You can use bank transfers, virtual accounts, QRIS, e-wallets, debit cards, or credit cards depending on available options.</p>
            <div class="chip-wrap">
                <span class="chip">Bank Transfer / VA</span>
                <span class="chip">QRIS & E-Wallet</span>
                <span class="chip">Debit / Credit Card</span>
                <span class="chip">Retail Outlets & Installments</span>
            </div>
            <button id="pay-button" class="cta">Open Midtrans Payment</button>
        </div>

        <div class="card">
            <div class="total-box">
                <div style="font-size: 0.9rem; color: rgba(255,255,255,0.75); margin-bottom: 0.4rem;">Total Payment</div>
                <div style="font-size: 2rem; font-weight: 700;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>
            <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">Information</h3>
            <p style="color: var(--text-mid); line-height: 1.7;">After a successful or pending payment, you will be redirected back to the order confirmation page and the status will be updated automatically.</p>
        </div>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-brand-name">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/hotel-logo.png') }}" alt="HotelKita Logo" class="footer-logo">
                </a>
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
                <li><a href="#">Spa & Wellness</a></li>
                <li><a href="#">Restaurant</a></li>
                <li><a href="#">Meeting Rooms</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Info</h4>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Policies</a></li>
                <li><a href="{{ route('login') }}">Admin Login</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Essence Hotel. All rights reserved.</p>
    </div>
</footer>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
    
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.user-dropdown-wrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            dropdown.classList.remove('active');
        }
    });
}

async function syncMidtransPayment(result) {
    if (!result || !result.order_id) {
        return;
    }

    try {
        await fetch('{{ route("midtrans.callback") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                order_id: result.order_id,
                transaction_id: result.transaction_id ?? null,
                transaction_status: result.transaction_status ?? null,
                fraud_status: result.fraud_status ?? null,
                payment_type: result.payment_type ?? null
            }),
            keepalive: true
        });
    } catch (error) {
        console.warn('Failed to sync Midtrans payment:', error);
    }
}

document.getElementById('pay-button').addEventListener('click', function() {
    const payButton = this;
    payButton.disabled = true;
    payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    snap.pay('{{ $snapToken }}', {
        onSuccess: async function(result) {
            await syncMidtransPayment(result);
            window.location.href = '{{ route("restaurant.order.confirmation", $order->id) }}';
        },
        onPending: async function(result) {
            await syncMidtransPayment(result);
            window.location.href = '{{ route("restaurant.order.confirmation", $order->id) }}';
        },
        onError: function() {
            payButton.disabled = false;
            payButton.textContent = 'Open Midtrans Payment';
            alert('Payment failed. Please try again.');
        },
        onClose: function() {
            payButton.disabled = false;
            payButton.textContent = 'Open Midtrans Payment';
        }
    });
});
</script>
</body>
</html>
