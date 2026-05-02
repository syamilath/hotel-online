<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $room->type->name ?? 'Kamar' }} — Hotel Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('fe.partials.scroll-smoother')
    <style>
        :root {
            --slate:        #8199a5;
            --slate-dark:   #526e7a;
            --slate-deeper: #2d4550;
            --slate-light:  #b0c4cd;
            --slate-pale:   #e4ecf0;
            --slate-ghost:  #f1f5f7;
            --bg:           #f7f5f2;
            --white:        #ffffff;
            --ink:          #1c2b31;
            --ink-mid:      #4d6470;
            --ink-faint:    #8199a5;
            --blue-deeper: #253b45;
            --radius-sm:    5px;
            --radius-md:    9px;
            --radius-lg:    14px;
            --radius-xl:    18px;
        }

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
            background: var(--blue-dark);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            border: 1px solid var(--blue-pale);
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
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.85rem;
            border-bottom: 1px solid var(--blue-pale);
            transition: background 0.2s;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: var(--blue-pale);
        }

        .dropdown-logout {
            color: #dc2626;
        }

        .dropdown-logout:hover {
            background: #fee2e2;
        }


        /* ── BREADCRUMB ──────────────────────────────── */
        .breadcrumb {
            margin-top: 106px;
            padding: 0 4rem;
            font-size: 0.73rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ink-faint);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .breadcrumb a { color: var(--slate-dark); text-decoration: none; transition: color 0.2s; }
        .breadcrumb a:hover { color: var(--ink); }
        .breadcrumb-sep { opacity: 0.4; }

        /* ── HERO ────────────────────────────────────── */
        .room-detail-hero {
            padding: 2rem 4rem 0;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 3rem;
            align-items: start;
            margin-top: 1.5rem;
        }

        /* Gallery */
        .room-gallery { display: flex; flex-direction: column; gap: 0.75rem; }

        .room-main-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: var(--radius-xl);
            display: block;
        }

        .room-thumbnails {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.65rem;
        }

        .room-thumb {
            width: 100%;
            height: 92px;
            object-fit: cover;
            border-radius: var(--radius-md);
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.25s, outline-color 0.25s;
            outline: 2.5px solid transparent;
            outline-offset: 2px;
        }
        .room-thumb:hover { opacity: 0.8; }
        .room-thumb.active {
            opacity: 1;
            outline-color: var(--slate-dark);
        }

        /* Sidebar */
        .room-info-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
            position: sticky;
            top: 96px;
        }

        .info-header { display: flex; flex-direction: column; gap: 0.85rem; }

        .info-badge {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--slate-light);
            color: var(--slate-dark);
            padding: 0.32rem 1rem;
            border-radius: 100px;
            font-size: 0.67rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            width: fit-content;
            background: rgba(129, 153, 165, 0.06);
        }

        .info-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.1;
        }
        .info-title em {
            font-style: italic;
            color: var(--slate-dark);
            font-weight: 400;
        }

        .info-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.82rem;
            color: var(--ink-mid);
        }
        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            flex-shrink: 0;
        }
        .status-dot.occupied { background: #ef4444; }
        .status-dot.maintenance { background: #f59e0b; }

        /* Price block */
        .info-price {
            background: var(--white);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-md);
            padding: 1.3rem 1.6rem;
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }
        .price-amount {
            font-family: 'Libre Baskerville', serif;
            font-size: 2.1rem;
            font-weight: 400;
            color: var(--ink);
            line-height: 1;
        }
        .price-label {
            font-size: 0.82rem;
            color: var(--ink-faint);
        }

        /* Book button */
        .btn-book-large {
            background: var(--slate-deeper);
            color: #fff;
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--radius-md);
            font-family: 'Jost', sans-serif;
            font-size: 0.83rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.25s, transform 0.2s, box-shadow 0.25s;
            width: 100%;
        }
        .btn-book-large:hover {
            background: var(--slate-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(45, 69, 80, 0.22);
        }
        .btn-book-large:disabled {
            background: var(--slate-pale);
            color: var(--ink-faint);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .sidebar-desc {
            font-size: 0.9rem;
            color: var(--ink-mid);
            line-height: 1.9;
        }

        /* ── CONTENT GRID ────────────────────────────── */
        .room-content {
            padding: 3.5rem 4rem 6rem;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 3rem;
        }

        .room-description { display: flex; flex-direction: column; }

        .desc-section {
            border-bottom: 1px solid var(--slate-pale);
            padding: 2rem 0;
        }
        .desc-section:first-child { padding-top: 0; }
        .desc-section:last-child { border-bottom: none; }

        .desc-title {
            font-family: 'Jost', sans-serif;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--slate-dark);
            margin-bottom: 1.2rem;
        }

        .desc-text {
            font-size: 0.92rem;
            color: var(--ink-mid);
            line-height: 1.9;
        }

        /* Amenities */
        .amenities-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.4rem 2rem;
        }
        .amenity-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.88rem;
            color: var(--ink);
            padding: 0.65rem 0;
            border-bottom: 1px solid var(--slate-ghost);
        }
     .amenity-icon {
    font-size: 0.9rem; /* Ukuran ikon disesuaikan */
    width: 30px; 
    height: 30px;
    display: flex; 
    align-items: center; 
    justify-content: center;
    background: var(--slate-ghost);
    border-radius: var(--radius-sm);
    flex-shrink: 0;
    color: var(--slate-dark); /* Warna ikon agar senada dengan tema */
}

        /* Info pills */
        .info-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
            margin-bottom: 1.2rem;
        }
        .info-pill {
            background: var(--white);
            border: 1px solid var(--slate-pale);
            padding: 0.45rem 1.1rem;
            border-radius: 100px;
            font-size: 0.8rem;
            color: var(--ink-mid);
        }
        .info-pill strong { color: var(--ink); font-weight: 600; }

        /* ── BOOKING SUMMARY ─────────────────────────── */
        .booking-summary {
            background: var(--white);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-xl);
            padding: 2rem;
            height: fit-content;
            position: sticky;
            top: 96px;
        }
        .booking-summary-title {
            font-family: 'Jost', sans-serif;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--slate-dark);
            margin-bottom: 1.5rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.9rem 0;
            border-bottom: 1px solid var(--slate-ghost);
            font-size: 0.88rem;
        }
        .summary-row:last-child { border-bottom: none; padding-bottom: 0; }
        .summary-row span { color: var(--ink-mid); }
        .summary-row strong { color: var(--ink); font-weight: 600; }
        .summary-total span { color: var(--ink); font-weight: 500; }
        .summary-total strong {
            font-family: 'Libre Baskerville', serif;
            color: var(--slate-deeper);
            font-size: 1.2rem;
            font-weight: 400;
        }

        /* ── RELATED ROOMS ───────────────────────────── */
        .related-section {
            padding: 4rem 4rem 6rem;
            border-top: 1px solid var(--slate-pale);
        }

        .related-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        .related-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.9rem;
            font-weight: 400;
            color: var(--ink);
            white-space: nowrap;
        }
        .related-title em { color: var(--slate-dark); }
        .related-line { flex: 1; height: 1px; background: var(--slate-pale); }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .room-card {
            background: var(--white);
            border: 1px solid var(--slate-pale);
            border-radius: var(--radius-xl);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .room-card:hover {
            transform: translateY(-5px);
            border-color: var(--slate-light);
            box-shadow: 0 16px 40px rgba(129, 153, 165, 0.15);
        }
        .card-img-wrap {
            overflow: hidden;
        }
        .card-img {
            width: 100%;
            height: 175px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }
        .room-card:hover .card-img { transform: scale(1.05); }
        .card-info { padding: 1.3rem 1.4rem; }
        .card-badge {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-faint);
            margin-bottom: 0.35rem;
        }
        .card-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 1rem;
            font-weight: 400;
            color: var(--ink);
            margin-bottom: 0.5rem;
        }
        .card-price {
            font-size: 0.84rem;
            color: var(--slate-dark);
            font-weight: 600;
        }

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

        /* ── USER DROPDOWN ───────────────────────────── */
        .user-dropdown-wrapper {
            position: relative;
        }

        .user-btn {
            background: var(--slate-deeper);
            color: #fff;
            padding: 0.6rem 1.4rem;
            border-radius: var(--radius-sm);
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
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

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 900px) {
            .room-detail-hero, .room-content {
                grid-template-columns: 1fr;
                padding: 1.5rem;
            }
            .related-section { padding: 3rem 1.5rem; }
            .related-grid { grid-template-columns: 1fr; }
            nav { width: 100%; padding: 1rem 1.5rem; left: 0; transform: none; border-radius: 0; border: none; margin: 0; }
            .breadcrumb { padding: 0 1.5rem; }
        }

        /* ── BREAKFAST CARD ──────────────────────────── */
.breakfast-card {
    background: var(--white);
    border-radius: var(--radius-md);
    padding: 1.5rem;
    display: flex;
    gap: 1.2rem;
    align-items: flex-start;
                border: 1px solid var(--slate-pale);

}

.breakfast-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.breakfast-content {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    flex: 1;
}

.breakfast-title {
    font-family: 'Libre Baskerville', serif;
    font-size: 1.1rem;
    color: var(--ink);
    margin: 0;
    font-weight: 400;
}

.breakfast-desc {
    margin: 0;
    font-size: 0.92rem;
    color: var(--ink-mid);
    line-height: 1.9;
}

.breakfast-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 0.5rem;
}

.breakfast-detail-item {
    font-size: 0.88rem;
    color: var(--ink-mid);
    line-height: 1.7;
}

.breakfast-detail-item strong {
    color: var(--ink);
    display: block;
    margin-bottom: 0.3rem;
}

.breakfast-detail-item .price {
    font-size: 1.1rem;
    color: var(--slate-darker);
    font-weight: 600;
    margin-top: 0.3rem;
}

/* Responsive untuk mobile */
@media (max-width: 900px) {
    .breakfast-details { grid-template-columns: 1fr; }
}
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <div class="nav-logo">
       <a href="/"><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo" width="110" height="110" ></a> 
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
                    <i class="fas fa-user"></i> My Profile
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
    @endif</nav>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="/">Home</a>
    <span class="breadcrumb-sep">›</span>
    <strong>{{ $room->type->name ?? 'Standard' }}</strong>
</div>

<!-- HERO -->
<div class="room-detail-hero">

    <div class="room-gallery">
        <img src="{{ $room->image_url }}" alt="{{ $room->type->name }}" class="room-main-image" id="mainImage">
      
    </div>

    <div class="room-info-sidebar">
        <div class="info-header">
            <span class="info-badge">Room #{{ $room->room_number }}</span>
            <h1 class="info-title">
                {{ $room->type->name ?? 'Standard' }}
            </h1>
            <div class="info-status">
                <span class="status-dot {{ $room->status !== 'available' ? ($room->status === 'occupied' ? 'occupied' : 'maintenance') : '' }}"></span>
                <span>
                    @if($room->status === 'available') Available for booking
                    @elseif($room->status === 'occupied') Currently occupied
                    @else Under maintenance
                    @endif
                </span>
            </div>
        </div>

        <div class="info-price">
            <span class="price-amount">Rp {{ number_format($room->type->price ?? 0) }}</span>
            <span class="price-label">/ night</span>
        </div>

      

        <p class="sidebar-desc">
            {{ $room->type->description ?? 'A comfortable room with beautiful views, complete facilities and modern elegant interior design.' }}
        </p>
    </div>
</div>

<!-- ROOM CONTENT -->
<div class="room-content">
    <div class="room-description">

 <div class="desc-section">
    <div class="desc-title">Main Features</div>
    <div class="amenities-list">
        
        @php
            $roomType = strtolower($room->type->name ?? '');
        @endphp

        {{-- 1. STANDARD --}}
        @if($roomType === 'standard')
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bed"></i></span> Queen-Size Bed</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-shower"></i></span> Hot Water Shower</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-tv"></i></span> 32" LED TV</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-snowflake"></i></span> Standard AC</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-wifi"></i></span> Basic WiFi</div>

        {{-- 2. SUPERIOR --}}
        @elseif($roomType === 'superior')
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bed"></i></span> King-Size Bed</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bath"></i></span> Modern Bathroom</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-tv"></i></span> 40" LED TV</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-snowflake"></i></span> Automatic AC</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-wifi"></i></span> Fast WiFi</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-mug-hot"></i></span> Coffee/Tea Maker</div>

        {{-- 3. DELUXE --}}
        @elseif($roomType === 'deluxe')
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bed"></i></span> Premium King Bed</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bath"></i></span> Bathtub & Shower</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-tv"></i></span> Smart TV 43"</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-wifi"></i></span> Super Fast WiFi</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-wine-glass"></i></span> Daily Minibar</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-vault"></i></span> Personal Safe</div>

        {{-- 4. JUNIOR SUITE --}}
        @elseif($roomType === 'junior suite')
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bed"></i></span> Super King-Size</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-couch"></i></span> Relaxing Sofa Area</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bath"></i></span> Luxury Bathtub</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-tv"></i></span> Smart TV 50"</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-coffee-bean"></i></span> Capsule Coffee Machine</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-utensils"></i></span> Mini Dining Table</div>

        {{-- 5. SUITE --}}
        @elseif($roomType === 'suite')
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-crown"></i></span> Ultra Premium Bed</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-door-open"></i></span> Separate Living Room</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-hot-tub-person"></i></span> Private Jacuzzi</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-tv"></i></span> 4K Smart TV 55"</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bell"></i></span> 24-Hour Butler</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-briefcase"></i></span> VIP Lounge Access</div>

        {{-- DEFAULT --}}
        @else
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-bed"></i></span> Comfortable Bed</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-shower"></i></span> Private Bathroom</div>
            <div class="amenity-item"><span class="amenity-icon"><i class="fa-solid fa-wifi"></i></span> WiFi</div>
        @endif

    </div>
</div>

<!-- BREAKFAST CARD SECTION -->
<div class="desc-section">
    <div class="desc-title">Complimentary Breakfast</div>
    <div class="breakfast-card">
               <div class="breakfast-icon"><i class="fas fa-utensils"></i></div>
        <div class="breakfast-content">
            <h4 class="breakfast-title">Premium Breakfast Package</h4>
            <p class="breakfast-desc">Start your day with our exquisite a la carte breakfast experience, available from 07:00 AM to 10:00 AM. Choose from an extensive selection of international and local delicacies, fresh fruits, freshly baked pastries, and premium beverages.</p>
            {{-- <div class="breakfast-details">
                <div class="breakfast-detail-item">
                    <strong>What's Included:</strong>
                    ✓ Fresh juice & coffee<br>
                    ✓ Eggs & proteins<br>
                    ✓ Cereals & pastries
                </div>
                <div class="breakfast-detail-item">
                    <strong>Add-on Price:</strong>
                    <div class="price">Rp 80,000</div>
                    per person / per night
                </div>
            </div> --}}
        </div>
    </div>
</div>

   <div class="desc-section">
    <div class="desc-title">Purity in Detail</div>
    <p class="desc-text">Presenting harmony between modern functionality and ultimate comfort. Our bathrooms are curated to the highest standards to ensure your daily rituals become a pampering and unforgettable experience.</p>
</div>

        <div class="desc-section">
            <div class="desc-title">Additional Information</div>
            <div class="info-pills">
                <div class="info-pill"><strong>Check-in</strong> &nbsp;14:00</div>
                <div class="info-pill"><strong>Check-out</strong> &nbsp;11:00</div>
                <div class="info-pill"><strong>Capacity</strong> &nbsp;2 Guests</div>
                <div class="info-pill"><strong>Area</strong> &nbsp;45 m²</div>
                <div class="info-pill"><strong>Floor</strong> &nbsp;{{ rand(1,10) }}</div>
            </div>
            <p class="desc-text" style="font-size:0.85rem;">Bookings can be cancelled free of charge up to 24 hours before check-in.</p>
        </div>

    </div>

    <div class="booking-summary">
        <div class="booking-summary-title">Booking Summary</div>
        
        <!-- Date Selection -->
        <div style="display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--slate-ghost);">
            <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--slate-dark); text-transform: uppercase; letter-spacing: 0.1em;">Check-in</label>
                <input type="date" id="checkIn" style="padding: 0.6rem; border: 1px solid var(--slate-pale); border-radius: var(--radius-sm); font-size: 0.88rem; color: var(--ink);" min="{{ date('Y-m-d') }}">
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--slate-dark); text-transform: uppercase; letter-spacing: 0.1em;">Check-out</label>
                <input type="date" id="checkOut" style="padding: 0.6rem; border: 1px solid var(--slate-pale); border-radius: var(--radius-sm); font-size: 0.88rem; color: var(--ink);" min="{{ date('Y-m-d') }}">
            </div>
            <label style="display: flex; align-items: center; gap: 0.65rem; font-size: 0.86rem; color: var(--ink-mid); margin-top: 0.45rem; cursor: pointer;">
                <input type="checkbox" id="includeBreakfast" style="width: 16px; height: 16px; accent-color: var(--slate-deeper);">
                Include Breakfast
            </label>
        </div>

        @if(isset($restaurantMenus) && $restaurantMenus->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 0.7rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--slate-ghost);">
            <div style="font-size: 0.75rem; font-weight: 600; color: var(--slate-dark); text-transform: uppercase; letter-spacing: 0.1em;">
                restaurant menu
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.55rem; max-height: 220px; overflow-y: auto; padding-right: 0.25rem;">
                @foreach($restaurantMenus as $menu)
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.6rem; border: 1px solid var(--slate-pale); border-radius: var(--radius-sm); padding: 0.55rem 0.65rem; background: #fff;">
                    <div style="display: flex; align-items: center; gap: 0.55rem; min-width: 0;">
                        @if($menu->foto_url)
                        <img
                            src="{{ str_starts_with($menu->foto_url, 'http') ? $menu->foto_url : asset('storage/' . $menu->foto_url) }}"
                            alt="{{ $menu->name }}"
                            style="width: 36px; height: 36px; object-fit: cover; border-radius: 7px; flex-shrink: 0;"
                        >
                        @else
                        <div style="width: 36px; height: 36px; border-radius: 7px; background: var(--slate-ghost); border: 1px solid var(--slate-pale); flex-shrink: 0;"></div>
                        @endif
                        <div style="display: flex; flex-direction: column; gap: 0.15rem; min-width: 0;">
                            <div style="font-size: 0.86rem; color: var(--ink); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $menu->name }}</div>
                            <div style="font-size: 0.78rem; color: var(--ink-faint);">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.4rem;">
                        <button type="button" class="menu-qty-btn" data-menu-id="{{ $menu->id }}" data-action="minus" style="width: 26px; height: 26px; border: 1px solid var(--slate-pale); border-radius: 6px; background: #fff; color: var(--ink-mid); cursor: pointer;">-</button>
                        <span id="menuQty{{ $menu->id }}" class="menu-qty-display" data-menu-id="{{ $menu->id }}" data-menu-name="{{ $menu->name }}" data-menu-price="{{ (int) $menu->price }}" style="min-width: 16px; text-align: center; font-size: 0.85rem; font-weight: 600; color: var(--ink);">0</span>
                        <button type="button" class="menu-qty-btn" data-menu-id="{{ $menu->id }}" data-action="plus" style="width: 26px; height: 26px; border: 1px solid var(--slate-pale); border-radius: 6px; background: #fff; color: var(--ink-mid); cursor: pointer;">+</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <div class="summary-row">
            <span>Price per night</span>
            <strong>Rp {{ number_format($room->type->price ?? 0) }}</strong>
        </div>
        <div class="summary-row">
            <span>Number of nights</span>
            <strong id="nights">1</strong>
        </div>
        <div class="summary-row">
            <span>Breakfast add-on</span>
            <strong id="breakfastTotal">Rp 0</strong>
        </div>
        <div class="summary-row">
            <span>Restaurant menu</span>
            <strong id="restaurantTotal">Rp 0</strong>
        </div>
        <div class="summary-row summary-total">
            <span>Total</span>
            <strong id="total">Rp {{ number_format($room->type->price ?? 0) }}</strong>
        </div>

          <button class="btn-book-large" id="bookBtn" @if($room->status !== 'available') disabled @endif>
            @if($room->status === 'available') Order Now
            @else Room Not Available
            @endif
        </button>
        
    </div>
</div>

<!-- RELATED ROOMS -->
@if($relatedRooms->count() > 0)
<div class="related-section">
    <div class="related-header">
        <h2 class="related-title">Other <em>Similar</em> Rooms</h2>
        <div class="related-line"></div>
    </div>
    <div class="related-grid">
        @foreach($relatedRooms as $relatedRoom)
        <a href="{{ route('room.show', $relatedRoom) }}" style="text-decoration:none; color:inherit;">
            <div class="room-card">
                <div class="card-img-wrap">
                    <img src="{{ $relatedRoom->image_url }}" alt="{{ $relatedRoom->type->name }}" class="card-img">
                </div>
                <div class="card-info">
                    <div class="card-badge">Room #{{ $relatedRoom->room_number }}</div>
                    <div class="card-title">{{ $relatedRoom->type->name ?? 'Standard' }}</div>
                    <div class="card-price">Rp {{ number_format($relatedRoom->type->price ?? 0) }} / night</div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif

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
function imageGallery(el) {
    const mainImage = document.getElementById('mainImage');
    document.querySelectorAll('.room-thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    mainImage.src = el.src;
}

// Get query parameters from URL
function getQueryParam(param) {
    const params = new URLSearchParams(window.location.search);
    return params.get(param);
}

// Update total price based on nights
function updateTotal() {
    const price = {{ $room->type->price ?? 0 }};
    const breakfastFee = 80000; // Rp 80,000 per malam
    const includeBreakfast = document.getElementById('includeBreakfast')?.checked;
    const checkInInput = document.getElementById('checkIn').value;
    const checkOutInput = document.getElementById('checkOut').value;
    const menuQtyEls = document.querySelectorAll('.menu-qty-display');
    let restaurantTotal = 0;

    menuQtyEls.forEach((el) => {
        const qty = Number(el.textContent || '0');
        const price = Number(el.dataset.menuPrice || '0');
        restaurantTotal += qty * price;
    });
    
    if (!checkInInput || !checkOutInput) {
        document.getElementById('nights').innerText = '1';
        // Jika belum ada tanggal, breakfast hanya 1 malam
        const breakfastAddon = includeBreakfast ? breakfastFee : 0;
        document.getElementById('breakfastTotal').innerText = 'Rp ' + breakfastAddon.toLocaleString('id-ID');
        document.getElementById('restaurantTotal').innerText = 'Rp ' + restaurantTotal.toLocaleString('id-ID');
        document.getElementById('total').innerText = 'Rp ' + (price + breakfastAddon + restaurantTotal).toLocaleString('id-ID');
        return;
    }
    
    // Parse dates manually to avoid timezone issues
    const [inYear, inMonth, inDay] = checkInInput.split('-').map(Number);
    const [outYear, outMonth, outDay] = checkOutInput.split('-').map(Number);
    
    const checkIn = new Date(inYear, inMonth - 1, inDay, 0, 0, 0);
    const checkOut = new Date(outYear, outMonth - 1, outDay, 0, 0, 0);
    
    // Calculate difference in days precisely
    const diffMs = checkOut - checkIn;
    const diffDays = diffMs / (1000 * 60 * 60 * 24);
    const nights = Math.max(1, Math.ceil(diffDays));
    
    console.log('updateTotal():', {
        checkInInput,
        checkOutInput,
        checkIn: checkIn.toString(),
        checkOut: checkOut.toString(),
        diffMs,
        diffDays,
        nights
    });
    
    // ⭐ PERUBAHAN UTAMA: Breakfast fee dikalikan dengan jumlah malam
    const breakfastAddon = includeBreakfast ? (breakfastFee * nights) : 0;
    
    document.getElementById('nights').innerText = nights;
    document.getElementById('breakfastTotal').innerText = 'Rp ' + breakfastAddon.toLocaleString('id-ID');
    document.getElementById('restaurantTotal').innerText = 'Rp ' + restaurantTotal.toLocaleString('id-ID');
    document.getElementById('total').innerText = 'Rp ' + ((price * nights) + breakfastAddon + restaurantTotal).toLocaleString('id-ID');
}

// Load dates from URL query parameters on page load
document.addEventListener('DOMContentLoaded', function() {
    const checkInParam = getQueryParam('check_in');
    const checkOutParam = getQueryParam('check_out');
    const includeBreakfastParam = getQueryParam('include_breakfast');
    
    if (checkInParam) {
        document.getElementById('checkIn').value = checkInParam;
    }
    if (checkOutParam) {
        document.getElementById('checkOut').value = checkOutParam;
    }
    if (includeBreakfastParam === '1') {
        const breakfastCheckbox = document.getElementById('includeBreakfast');
        if (breakfastCheckbox) {
            breakfastCheckbox.checked = true;
        }
    }
    
    // Update total after loading
    updateTotal();
    
    // Add event listeners for date inputs
    document.getElementById('checkIn').addEventListener('change', updateTotal);
    document.getElementById('checkOut').addEventListener('change', updateTotal);
    document.getElementById('includeBreakfast')?.addEventListener('change', updateTotal);

    document.querySelectorAll('.menu-qty-btn').forEach((btn) => {
        btn.addEventListener('click', function() {
            const menuId = this.dataset.menuId;
            const action = this.dataset.action;
            const qtyEl = document.getElementById(`menuQty${menuId}`);
            if (!qtyEl) return;

            const current = Number(qtyEl.textContent || '0');
            const next = action === 'plus' ? current + 1 : Math.max(0, current - 1);
            qtyEl.textContent = String(next);
            updateTotal();
        });
    });
});

// Book button click handler
document.getElementById('bookBtn')?.addEventListener('click', function() {
    if (this.disabled) return;
    
    const checkInValue = document.getElementById('checkIn').value;
    const checkOutValue = document.getElementById('checkOut').value;
    
    console.log('Book button clicked:', {
        checkInValue,
        checkOutValue,
        checkInLength: checkInValue?.length,
        checkOutLength: checkOutValue?.length,
        checkInEmpty: !checkInValue,
        checkOutEmpty: !checkOutValue,
    });
    
    if (!checkInValue || !checkOutValue) {
        alert('Please select check-in and check-out dates first!');
        return;
    }
    
    // Use values directly - HTML5 date input already gives us YYYY-MM-DD format
    const checkIn = checkInValue; // Already in YYYY-MM-DD
    const checkOut = checkOutValue; // Already in YYYY-MM-DD
    const includeBreakfast = document.getElementById('includeBreakfast')?.checked ? 1 : 0;
    const selectedRestaurantItems = [];
    document.querySelectorAll('.menu-qty-display').forEach((el) => {
        const quantity = Number(el.textContent || '0');
        const menuId = Number(el.dataset.menuId || '0');
        if (menuId > 0 && quantity > 0) {
            selectedRestaurantItems.push({
                menu_id: menuId,
                quantity: quantity,
            });
        }
    });
    
    // Calculate nights on client side for verification
    const [inY, inM, inD] = checkIn.split('-').map(Number);
    const [outY, outM, outD] = checkOut.split('-').map(Number);
    const clientCheckIn = new Date(inY, inM - 1, inD, 0, 0, 0);
    const clientCheckOut = new Date(outY, outM - 1, outD, 0, 0, 0);
    const clientNights = Math.max(1, Math.ceil((clientCheckOut - clientCheckIn) / (1000 * 60 * 60 * 24)));
    
    const restaurantItemsParam = encodeURIComponent(JSON.stringify(selectedRestaurantItems));
    const paymentUrl = `{{ route('room.payment', $room->id) }}?check_in=${checkIn}&check_out=${checkOut}&include_breakfast=${includeBreakfast}&restaurant_items=${restaurantItemsParam}`;
    
    console.log('Sending to payment page:', {
        checkIn,
        checkOut,
        includeBreakfast,
        selectedRestaurantItems,
        clientNights,
        paymentUrl,
        timestamp: new Date().toISOString(),
    });
    
    // Redirect to payment page with dates
    window.location.href = paymentUrl;
});

// Toggle user dropdown menu
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.user-dropdown-wrapper');
        if (!wrapper.contains(event.target)) {
            dropdown.classList.remove('active');
        }
    });
}

</script>

</body>
</html>

