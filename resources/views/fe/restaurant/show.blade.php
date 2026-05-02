<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name }} — Hotel Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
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
            --slate-deeper: #475569;
            --slate-dark: #334155;  
            --slate-pale: #cbd5e1;
            --slate-ghost: #e2e8f0;
                --radius-sm: 8px;
                --radius-md: 12px;
                --radius-lg: 18px;  
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
        }

        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }

      
       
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
            background: #253b45;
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

        /* HERO */
        .menu-detail-hero {
            padding: 2rem 4rem 0;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 3rem;
            align-items: start;
            margin-top: 1.5rem;
        }

        .menu-gallery { display: flex; flex-direction: column; gap: 1rem; }

        .menu-main-image {
            width: 100%;
            height: 450px;
            object-fit: contain;
            border-radius: 16px;
            display: block;
            background: var(--cream);
        }

        /* Sidebar */
        .menu-info-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
            position: sticky;
            top: 96px;
        }

        .info-header { display: flex; flex-direction: column; gap: 1rem; }

        .info-badge {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--blue-light);
            color: var(--blue-dark);
            padding: 0.4rem 1.2rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            width: fit-content;
            background: rgba(129, 153, 165, 0.06);
        }

        .info-title {
            font-size: 2.4rem;
            font-weight: 600;
            color: var(--text-dark);
            line-height: 1.1;
        }

        .info-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--text-mid);
        }

        .status-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #22c55e; flex-shrink: 0;
        }

        .info-price {
            background: var(--white);
            border: 1px solid var(--blue-pale);
            border-radius: 10px;
            padding: 1.5rem;
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .price-amount {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 500;
            color: var(--blue-deeper);
        }

        .price-label { font-size: 0.8rem; color: var(--text-mid); }

        .qty-section { display: flex; flex-direction: column; gap: 0.5rem; }

        .qty-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-mid);
            font-weight: 500;
        }

        .qty-box {
            display: flex; align-items: center; gap: 1rem;
            background: var(--white);
            border: 1px solid var(--blue-pale);
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            width: fit-content;
        }

        .qty-btn {
            background: none; border: none; cursor: pointer;
            color: var(--blue-dark); font-size: 1.2rem;
        }

        .btn-order-large {
            background: var(--blue-deeper);
            color: var(--white);
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-order-large:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 59, 69, 0.3);
        }

        .btn-back-menu {
            background: var(--blue-pale);
            color: var(--blue-deeper);
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        /* CONTENT */
        .menu-content {
            padding: 3.5rem 4rem 6rem;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 3rem;
        }

        .desc-section {
            border-bottom: 1px solid var(--blue-pale);
            padding: 2rem 0;
        }

        .desc-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--blue-dark);
            margin-bottom: 1rem;
        }

        .desc-text { font-size: 0.95rem; color: var(--text-mid); line-height: 1.8; }

        .info-box {
            background: var(--white);
            border: 1px solid var(--blue-pale);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-box-title {
            font-weight: 600;
            color: var(--blue-dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-box-content {
            font-size: 0.85rem;
            color: var(--text-mid);
            line-height: 1.6;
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
                    <i class="fas fa-bookmark"></i>  My Bookings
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

<div class="breadcrumb">
    <a href="/">Home</a> <span style="opacity: 0.5;">/</span> <a href="/#restaurant">Restaurant</a> <span style="opacity: 0.5;">/</span> {{ $menu->name }}
</div>

<div class="menu-detail-hero">
    <div class="menu-gallery">
        @if($menu->foto_url)
            <img 
                src="{{ str_starts_with($menu->foto_url, 'http') ? $menu->foto_url : asset('storage/' . $menu->foto_url) }}" 
                alt="{{ $menu->name }}" 
                class="menu-main-image"
            >
        @else
            <div class="menu-main-image" style="display: flex; align-items: center; justify-content: center; font-size: 4rem; color: var(--text-mid);">
                <i class="fas fa-utensils"></i>
            </div>
        @endif
    </div>

    <div class="menu-info-sidebar">
        <div class="info-header">
            <span class="info-badge">Signature Dish</span>
            <h1 class="info-title">{{ $menu->name }}</h1>
            <div class="info-status">
                <span class="status-dot"></span>
                Available
            </div>
        </div>

        <div class="info-price">
            <span class="price-amount">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            <span class="price-label">/ serving</span>
        </div>

        <div class="qty-section">
            <label class="qty-label">Order Quantity</label>
            <div class="qty-box">
                <button class="qty-btn" onclick="decreaseQty()">−</button>
                <span class="qty-display" id="quantity">1</span>
                <button class="qty-btn" onclick="increaseQty()">+</button>
            </div>
        </div>

        <button class="btn-order-large" onclick="orderNow()">
            <i class="fas fa-shopping-cart" style="margin-right: 0.5rem;"></i>
            Order Now
        </button>

       
    </div>
</div>

<div class="menu-content">
    <div class="menu-description">
        <div class="desc-section">
            <h3 class="desc-title">Description</h3>
            <p class="desc-text">{{ $menu->description }}</p>
        </div>
    </div>

    <div class="sidebar-info">
        <div class="info-box">
            <div class="info-box-title">Note</div>
            <div class="info-box-content">
                This dish is served in standard portions. It is available at all times, prepared with the finest fresh ingredients.
            </div>
        </div>

        <div class="info-box">
            <div class="info-box-title">Serving Time</div>
            <div class="info-box-content">
                Your order will be ready in 20-30 minutes after we receive it.
            </div>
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


    <script>
        let quantity = 1;

        function increaseQty() {
            quantity++;
            document.getElementById('quantity').textContent = quantity;
        }

        function decreaseQty() {
            if (quantity > 1) {
                quantity--;
                document.getElementById('quantity').textContent = quantity;
            }
        }

        function orderNow() {
            const menuId = {{ $menu->id }};
            const currentQty = parseInt(document.getElementById('quantity').textContent);

            const orderBtn = document.querySelector('.btn-order-large');
            const originalText = orderBtn.innerHTML;
            orderBtn.disabled = true;
            orderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

            fetch('{{ route("restaurant.order.create") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items: [
                        { menu_id: menuId, quantity: currentQty }
                    ]
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    if (response.status === 401) {
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    throw new Error(data.message || 'Something went wrong');
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    // Redirect ke URL checkout dengan order_id agar Controller tidak menolak
                    window.location.href = '{{ route("restaurant.checkout") }}?order_id=' + data.order_id;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal: ' + error.message);
                orderBtn.disabled = false;
                orderBtn.innerHTML = originalText;
            });
        }

        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('active');
        }

        window.onclick = function(event) {
            if (!event.target.closest('.user-btn')) {
                const dropdowns = document.getElementsByClassName("dropdown-menu");
                for (let i = 0; i < dropdowns.length; i++) {
                    let openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('active')) {
                        openDropdown.classList.remove('active');
                    }
                }
            }
        }
    </script>
    
</body>
</html>
</body>
</html>

