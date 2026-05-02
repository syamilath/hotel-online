<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Kamar — Hotel Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('fe.partials.scroll-smoother')
    <style>
        :root {
            --slate: #8199a5;
            --slate-dark: #526e7a;
            --slate-deeper: #2d4550;
            --slate-light: #b0c4cd;
            --slate-pale: #e4ecf0;
            --slate-ghost: #f1f5f7;
            --bg: #f7f5f2;
            --white: #ffffff;
            --ink: #1c2b31;
            --ink-mid: #4d6470;
            --ink-faint: #8199a5;
            --radius-sm: 5px;
            --radius-md: 9px;
            --radius-lg: 14px;
            --radius-xl: 18px;
            --blue-deeper: #253b45;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background: var(--bg); color: var(--ink); -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: 'Libre Baskerville', serif; }

        nav {
            position: fixed; top: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 2rem; background: transparent; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            margin: 14px auto; width: 95%; left: 50%; transform: translateX(-50%); border-radius: var(--radius-lg); height: 62px;
        }
        .nav-logo img { border-radius: var(--radius-sm); width: auto; height: 45px; }
        .nav-links a { font-size: 0.88rem; font-weight: 400; color: var(--ink-mid); text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: var(--ink); }
        .nav-btn, .user-btn {
            background: var(--slate-deeper); color: #fff; padding: 0.6rem 1.4rem; border-radius: var(--radius-sm); font-size: 0.78rem; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem;
        }
        .user-btn:hover, .nav-btn:hover { background: var(--slate-dark); }
        .user-dropdown-wrapper { position: relative; }
        .dropdown-menu {
            position: absolute; top: 100%; right: 0; background: var(--white); border: 1px solid var(--slate-pale); border-radius: var(--radius-md);
            min-width: 200px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: none; flex-direction: column; z-index: 1000; margin-top: 0.5rem;
        }
        .dropdown-menu.active { display: flex; }
        .dropdown-item {
            padding: 0.8rem 1.2rem; color: var(--ink); text-decoration: none; font-size: 0.85rem; border-bottom: 1px solid var(--slate-ghost); transition: background 0.2s;
        }
        .dropdown-item:last-child { border-bottom: none; }
        .dropdown-item:hover { background: var(--slate-ghost); }
        .dropdown-logout { color: #dc2626; }
        .dropdown-logout:hover { background: #fee2e2; }

        .payment-container { margin-top: 120px; padding: 2rem 4rem 5rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
        .page-title { font-size: 2.2rem; margin-bottom: 0.75rem; color: var(--ink); }
        .page-subtitle { color: var(--ink-mid); margin-bottom: 2rem; }
        .payment-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2.5rem; align-items: start; }
        .booking-details, .payment-method {
            background: var(--white); border: 1px solid var(--slate-pale); border-radius: var(--radius-xl); padding: 2rem; display: flex; flex-direction: column;
        }
        .booking-details { gap: 2rem; }
        .payment-method { gap: 1.5rem; position: sticky; top: 100px; }
        .detail-section { display: flex; flex-direction: column; gap: 1rem; }
        .detail-section-title, .method-title {
            font-size: 0.85rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--slate-dark);
        }
        .detail-row {
            display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; padding-bottom: 0.8rem; border-bottom: 1px solid var(--slate-ghost);
        }
        .detail-row:last-child { border-bottom: none; padding-bottom: 0; }
        .detail-label { color: var(--ink-mid); }
        .detail-value { color: var(--ink); font-weight: 600; }
        .room-preview { display: flex; gap: 1rem; padding: 1rem; background: var(--slate-ghost); border-radius: var(--radius-md); }
        .room-preview-img { width: 80px; height: 80px; border-radius: var(--radius-md); overflow: hidden; flex-shrink: 0; }
        .room-preview-img img { width: 100%; height: 100%; object-fit: cover; }
        .room-preview-info { display: flex; flex-direction: column; justify-content: center; gap: 0.3rem; }
        .room-preview-name { font-weight: 600; color: var(--ink); font-size: 0.95rem; }
        .room-preview-type { font-size: 0.8rem; color: var(--ink-faint); }
        .payment-intro {
            margin-top: -0.25rem; padding: 1rem 1.1rem; background: rgba(129, 153, 165, 0.08); border: 1px solid var(--slate-pale);
            border-radius: var(--radius-md); color: var(--ink-mid); font-size: 0.88rem; line-height: 1.6;
        }
        .payment-methods { display: flex; flex-direction: column; gap: 1rem; }
        .method-radio {
            display: flex; align-items: flex-start; gap: 1rem; padding: 1rem; border: 2px solid var(--slate-pale); border-radius: var(--radius-md); cursor: pointer; transition: all 0.2s;
        }
        .method-radio:has(input:checked) { border-color: var(--slate-dark); background: rgba(41, 128, 185, 0.05); }
        .method-radio input[type="radio"] { width: 20px; height: 20px; cursor: pointer; accent-color: var(--slate-deeper); margin-top: 2px; }
        .method-info { flex: 1; }
        .method-label { font-weight: 600; color: var(--ink); margin-bottom: 0.2rem; }
        .method-desc { font-size: 0.8rem; color: var(--ink-faint); }
        .method-badges { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        .method-badge {
            display: inline-flex; align-items: center; padding: 0.35rem 0.7rem; border-radius: 999px; background: var(--white);
            border: 1px solid var(--slate-pale); font-size: 0.75rem; color: var(--ink-mid); font-weight: 500;
        }
        .price-summary { background: var(--slate-ghost); border-radius: var(--radius-md); padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
        .price-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; }
        .price-row.total { border-top: 1px solid var(--slate-pale); padding-top: 1rem; margin-top: 0.5rem; }
        .price-label { color: var(--ink-mid); }
        .price-value { color: var(--ink); font-weight: 600; }
        .price-row.total .price-value { font-size: 1.3rem; font-weight: 600; font-family: 'Libre Baskerville', serif; color: var(--slate-deeper); }
        .btn-pay {
            background: var(--slate-deeper); color: #fff; padding: 1rem 2rem; border: none; border-radius: var(--radius-md);
            font-family: 'Jost', sans-serif; font-size: 0.9rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; transition: all 0.25s; width: 100%;
        }
        .btn-pay:hover { background: var(--slate-dark); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(45, 69, 80, 0.22); }
        .btn-pay:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

        footer { background: var(--blue-deeper); color: rgba(255,255,255,0.65); padding: 3.5rem 4rem 2.5rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-brand-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--white); margin-bottom: 0.8rem; }
        .footer-tagline { font-size: 0.82rem; line-height: 1.7; max-width: 220px; }
        .footer-col h4 { font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--slate-light); margin-bottom: 1.2rem; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
        .footer-col ul a { font-size: 0.83rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-col ul a:hover { color: var(--white); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .footer-bottom p { font-size: 0.75rem; }
        .footer-logo { height: 50px; width: auto; object-fit: contain; margin-bottom: 1rem; }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        .serif { font-family: 'Libre Baskerville', serif; }
        h1, h2, h3 { font-family: 'Libre Baskerville', serif; }

        /* ── NAV ─────────────────────────────────────── */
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
        .nav-links { display: flex; gap: 2.5rem; }
        .nav-links a {
            font-size: 0.88rem; font-weight: 400; letter-spacing: 0.05em;
            color: var(--ink-mid); text-decoration: none;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--ink); }
        .nav-btn {
            background: var(--slate-deeper);
            color: #fff;
            padding: 0.6rem 1.4rem;
            border-radius: var(--radius-sm);
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem; font-weight: 700;
            letter-spacing: 0.05em;
            text-decoration: none;
            transition: all 0.25s;
            border: none;
            cursor: pointer;
        }
        .nav-btn:hover { background: var(--slate-dark); }

        /* USER DROPDOWN */
        .user-dropdown-wrapper {
            position: relative;
        }

        .user-btn {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.7rem 1.6rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            border-radius: 10px;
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
            display: flex;
            align-items: center;
            gap: 0.5rem;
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

        /* ── PAYMENT CONTAINER ───────────────────────── */
        .payment-container {
            margin-top: 106px;
            padding: 3rem 4rem 6rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-title {
            font-size: 2.2rem;
            margin-bottom: 0.75rem;
            color: var(--ink);
        }

        .page-subtitle {
            color: var(--ink-mid);
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2.5rem;
            align-items: start;
        }

        .booking-details, .payment-method {
            background: var(--white);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-xl);
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .booking-details { gap: 2rem; }

        .payment-method {
            gap: 1.5rem;
            position: sticky;
            top: 96px;
            height: fit-content;
        }

        .detail-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .detail-section-title, .method-title {
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--slate-dark);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--slate-ghost);
        }

        .detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .detail-label {
            color: var(--ink-mid);
        }

        .detail-value {
            color: var(--ink);
            font-weight: 600;
        }

        .room-preview {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            background: var(--slate-ghost);
            border-radius: var(--radius-md);
        }

        .room-preview-img {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-md);
            overflow: hidden;
            flex-shrink: 0;
        }

        .room-preview-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-preview-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.3rem;
        }

        .room-preview-name {
            font-weight: 600;
            color: var(--ink);
            font-size: 0.95rem;
        }

        .room-preview-type {
            font-size: 0.8rem;
            color: var(--ink-faint);
        }

        .payment-intro {
            margin-top: -0.25rem;
            padding: 1rem 1.1rem;
            background: rgba(129, 153, 165, 0.08);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-md);
            color: var(--ink-mid);
            font-size: 0.88rem;
            line-height: 1.6;
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .method-radio {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            border: 2px solid var(--slate-pale);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.2s;
        }

        .method-radio:has(input:checked) {
            border-color: var(--slate-dark);
            background: rgba(41, 128, 185, 0.05);
        }

        .method-radio input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--slate-deeper);
            margin-top: 2px;
            flex-shrink: 0;
        }

        .method-info {
            flex: 1;
        }

        .method-label {
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 0.2rem;
        }

        .method-desc {
            font-size: 0.8rem;
            color: var(--ink-faint);
        }

        .method-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.75rem;
        }

        .method-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            background: var(--white);
            border: 1px solid var(--slate-pale);
            font-size: 0.75rem;
            color: var(--ink-mid);
            font-weight: 500;
        }

        .price-summary {
            background: var(--slate-ghost);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }

        .price-row.total {
            border-top: 1px solid var(--slate-pale);
            padding-top: 1rem;
            margin-top: 0.5rem;
        }

        .price-label {
            color: var(--ink-mid);
        }

        .price-value {
            color: var(--ink);
            font-weight: 600;
        }

        .price-row.total .price-value {
            font-size: 1.3rem;
            font-weight: 600;
            font-family: 'Libre Baskerville', serif;
            color: var(--slate-deeper);
        }

        .btn-pay {
            background: var(--slate-deeper);
            color: #fff;
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--radius-md);
            font-family: 'Jost', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s;
            width: 100%;
        }

        .btn-pay:hover {
            background: var(--slate-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(45, 69, 80, 0.22);
        }

        .btn-pay:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* ── ERROR MESSAGE ───────────────────────────── */
        .error-message {
            background: #fee2e2;
            border: 1px solid #dc2626;
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 2rem;
            color: #991b1b;
        }

        .error-message-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .error-message ul {
            margin: 0;
            padding-left: 1.5rem;
            list-style: none;
        }

        .error-message li {
            margin-bottom: 0.3rem;
        }

        /* ── FOOTER ──────────────────────────────────── */
        footer {
            background: var(--blue-deeper);
            color: rgba(255,255,255,0.65);
            padding: 3.5rem 4rem 2.5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--white);
            margin-bottom: 0.8rem;
        }

        .footer-brand-name a {
            text-decoration: none;
            display: inline-block;
        }

        .footer-tagline {
            font-size: 0.82rem;
            line-height: 1.7;
            max-width: 220px;
        }

        .footer-col h4 {
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.75);
            margin-bottom: 1.2rem;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .footer-col ul li {
            margin: 0;
        }

        .footer-col ul a {
            font-size: 0.83rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-col ul a:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-bottom p {
            font-size: 0.75rem;
            margin: 0;
        }

        .footer-logo {
            height: 50px;
            width: auto;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 900px) {
            .payment-container {
                padding: 1.5rem;
            }
            .payment-grid {
                grid-template-columns: 1fr;
            }
            .payment-method {
                position: static;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
            footer {
                padding: 3rem 1.5rem 2rem;
            }
            nav {
                width: 100%;
                padding: 1rem 1.5rem;
                left: 0;
                transform: none;
                border-radius: 0;
                margin: 0;
            }
            .page-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 640px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 0.8rem;
                text-align: center;
            }
            .payment-container {
                padding: 1rem;
            }
            .booking-details, .payment-method {
                padding: 1.5rem;
            }
        }
    </style>

<body>
    <!-- NAV -->
<nav>
    <div class="nav-logo">
        <a href="/"><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo" width="110" height="110"></a>
    </div>
    <div class="nav-links">
        <a href="/">← Back to Home</a>
    </div>
    @if(auth()->check())
        <div class="user-dropdown-wrapper">
            <button class="user-btn" onclick="toggleDropdown(event)">
                @include('fe.partials.user-avatar')
                {{ auth()->user()->name }}
            </button>
            <div class="dropdown-menu" id="userDropdown">
                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                    <i class="fas fa-user"></i> My Profile
                </a>
                <a href="{{ route('my-bookings') }}" class="dropdown-item">
                    <i class="fas fa-bookmark"></i> My Bookings
                </a>
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="dropdown-item dropdown-logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 0.8rem 1.2rem;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    @else
        <a href="{{ route('login') }}" class="nav-btn">Login</a>
    @endif
</nav>

<div class="payment-container">
    <h1 class="page-title">Secure Checkout</h1>
    <p class="page-subtitle">Please select a payment method to complete your room reservation.</p>

    @if ($errors->any())
        <div class="error-message">
            <div class="error-message-title">Validation Error:</div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="payment-grid">
        <div class="booking-details">
            <div class="detail-section">
                <div class="detail-section-title">Selected Accommodation</div>
                <div class="room-preview">
                    <div class="room-preview-img">
                        <img src="{{ $room->image_url }}" alt="{{ $room->type->name }}">
                    </div>
                    <div class="room-preview-info">
                        <div class="room-preview-name">{{ $room->type->name ?? 'Standard' }}</div>
                        <div class="room-preview-type">Room #{{ $room->room_number }}</div>
                        <div class="room-preview-type">Rp {{ number_format($room->type->price ?? 0) }} / night</div>
                    </div>
                </div>
            </div>
<div class="detail-section">
    <div class="detail-section-title">Price Breakdown</div>
    <div class="detail-row">
        <span class="detail-label">Room × {{ $nights }} night(s)</span>
        <span class="detail-value">Rp {{ number_format($roomTotal) }}</span>
    </div>
    @if(($includeBreakfast ?? false))
    <div class="detail-row">
        <span class="detail-label">Breakfast × {{ $nights }} night(s)</span>
        <span class="detail-value">Rp {{ number_format($breakfastAddon) }}</span>
    </div>
    @endif
    @if(($restaurantTotal ?? 0) > 0)
    <div class="detail-row">
        <span class="detail-label">Restaurant Menu</span>
        <span class="detail-value">Rp {{ number_format($restaurantTotal) }}</span>
    </div>
    @endif
</div>
@if(!empty($selectedRestaurantItems))
<div class="detail-section">
    <div class="detail-section-title">Selected Restaurant Menu</div>
    @foreach($selectedRestaurantItems as $item)
    <div class="detail-row">
        <span class="detail-label">{{ $item['name'] }} Ã— {{ $item['quantity'] }}</span>
        <span class="detail-value">Rp {{ number_format($item['subtotal']) }}</span>
    </div>
    @endforeach
</div>
@endif
        </div>

        <form action="{{ route('payment.store') }}" method="POST" id="paymentForm">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">
            <input type="hidden" name="check_in" value="{{ $checkIn }}">
            <input type="hidden" name="check_out" value="{{ $checkOut }}">
            <input type="hidden" name="include_breakfast" value="{{ ($includeBreakfast ?? false) ? 1 : 0 }}">
            <input type="hidden" name="total_price" value="{{ $totalPrice }}">
            <input type="hidden" name="nights" value="{{ $nights }}">
            <input type="hidden" name="restaurant_items" value="{{ json_encode(collect($selectedRestaurantItems ?? [])->map(fn($item) => ['menu_id' => $item['menu_id'], 'quantity' => $item['quantity']])->values()->all()) }}">

            <div class="payment-method">
                <div class="method-title">Payment Method</div>
                <div class="payment-intro">
                    The manual bank transfer option has been replaced by Midtrans. In the next step, you can choose from bank transfers, virtual accounts, QRIS, e-wallets, credit cards, and other available methods.
                </div>

                <div class="payment-methods">
                    <label class="method-radio">
                        <input type="radio" name="payment_method" value="cash" checked required>
                        <div class="method-info">
                            <div class="method-label"><i class="fas fa-money-bill-wave"></i> Cash at Hotel</div>
                            <div class="method-desc">Pay upon check-in at the hotel.</div>
                        </div>
                    </label>

                    <label class="method-radio">
                        <input type="radio" name="payment_method" value="midtrans" required>
                        <div class="method-info">
                            <div class="method-label"><i class="fas fa-credit-card"></i> Midtrans</div>
                            <div class="method-desc">Online payment with multiple payment options.</div>
                            <div class="method-badges">
                                <span class="method-badge">Bank Transfer / VA</span>
                                <span class="method-badge">QRIS & E-Wallet</span>
                                <span class="method-badge">Debit / Credit Card</span>
                                <span class="method-badge">Over-the-counter & Installments</span>
                            </div>
                        </div>
                    </label>
                </div>

                <div class="price-summary">
                    <div class="price-row">
                        <span class="price-label">Room × {{ $nights }} night(s)</span>
                        <span class="price-value">Rp {{ number_format($roomTotal) }}</span>
                    </div>
                    @if(($includeBreakfast ?? false))
                    <div class="price-row">
                        <span class="price-label">Breakfast × {{ $nights }} night(s)</span>
                        <span class="price-value">Rp {{ number_format($breakfastAddon) }}</span>
                    </div>
                    @endif
                    @if(($restaurantTotal ?? 0) > 0)
                    <div class="price-row">
                        <span class="price-label">Restaurant Menu</span>
                        <span class="price-value">Rp {{ number_format($restaurantTotal) }}</span>
                    </div>
                    @endif
                    <div class="price-row total">
                        <span class="price-label">Total Amount</span>
                        <span class="price-value">Rp {{ number_format($totalPrice) }}</span>
                    </div>
                </div>
                <button type="submit" class="btn-pay" id="submitBtn">
                    <i class="fas fa-check-circle"></i> Confirm Reservation
                </button>
            </div>
        </form>
    </div>
</div>
<!-- FOOTER -->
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

    <script>
    function toggleDropdown(event) {
        event?.stopPropagation?.();
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('active');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.user-dropdown-wrapper');
        const dropdown = document.getElementById('userDropdown');
        if (wrapper && !wrapper.contains(event.target)) {
            dropdown?.classList.remove('active');
        }
    });

    const baseTotal = {{ (int) $totalPrice }};
    const breakfastFee = {{ (int) ($breakfastFee ?? 80000) }};
    const breakfastCheckbox = document.getElementById('includeBreakfast');
    const totalPriceInput = document.getElementById('totalPriceInput');
    const summaryBreakfastValue = document.getElementById('summaryBreakfastValue');
    const summaryFinalTotal = document.getElementById('summaryFinalTotal');
    const leftBreakfastValue = document.getElementById('leftBreakfastValue');

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function recalculateTotalPrice() {
        const breakfastAddon = breakfastCheckbox?.checked ? breakfastFee : 0;
        const finalTotal = baseTotal + breakfastAddon;

        if (summaryBreakfastValue) summaryBreakfastValue.textContent = formatRupiah(breakfastAddon);
        if (summaryFinalTotal) summaryFinalTotal.textContent = formatRupiah(finalTotal);
        if (leftBreakfastValue) leftBreakfastValue.textContent = formatRupiah(breakfastAddon);
        if (totalPriceInput) totalPriceInput.value = finalTotal;
    }

    breakfastCheckbox?.addEventListener('change', recalculateTotalPrice);
    recalculateTotalPrice();

    // Handle form submission
    document.getElementById('paymentForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        }
    });
    </script>

            <style>

                @media (max-width: 900px) {
                    .payment-container { padding: 1.5rem; }
                    .payment-grid { grid-template-columns: 1fr; }
                    .payment-method { position: static; }
                    .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
                    footer { padding: 3rem 1.5rem 2rem; }
                    nav { width: 100%; padding: 1rem 1.5rem; left: 0; transform: none; border-radius: 0; margin: 0; }
                }

                @media (max-width: 640px) {
                    .footer-grid { grid-template-columns: 1fr; }
                    .footer-bottom { flex-direction: column; gap: 0.8rem; text-align: center; }
                }
            </style>
</head>
