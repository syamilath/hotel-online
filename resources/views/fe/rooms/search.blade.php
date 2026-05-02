<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Search Results — Hotel Kita</title>
     <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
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
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
        }
        h1, h2, h3, .serif { font-family: 'Playfair Display', serif; }

        /* NAV */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.2rem 3rem;
            background: transparent;
            backdrop-filter: blur(10px);
            margin: 20px 0;
            width: 95%; left: 50%; transform: translateX(-50%);
            border-radius: 1rem;
            height: 64px;
        }
        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem; font-weight: 600;
            color: var(--text-dark); letter-spacing: 0.05em;
            cursor: pointer;
        }
        .nav-links { display: flex; gap: 3rem; }
        .nav-links a {
            font-size: 1rem; font-weight: 500;
            color: var(--text-dark); text-decoration: none;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: var(--text-mid); }
        .nav-btn {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.7rem 1.6rem; border-radius: 10px;
            font-size: 0.75rem; font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        /* PAGE HEADER */
        .page-header {
            margin-top: 130px;
            padding: 2rem 4rem;
            text-align: center;
        }
        .page-title {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .page-subtitle {
            color: var(--text-mid);
            font-size: 1rem;
        }

        /* SEARCH BAR */
        .search-section {
            padding: 0 4rem 3rem;
        }
        .search-bar {
            background: var(--white);
            border-radius: 12px;
            padding: 1.4rem 1.8rem;
            box-shadow: 0 4px 24px rgba(128,153,164,0.15);
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        .search-field {
            flex: 1;
            min-width: 140px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .search-field label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--blue-slate);
            font-weight: 500;
        }
        .search-field input, .search-field select {
            border: none;
            outline: none;
            font-size: 0.9rem;
            color: var(--text-dark);
            background: transparent;
        }
        .search-divider {
            width: 1px;
            height: 36px;
            background: var(--blue-pale);
        }
        .btn-search {
            background: var(--blue-deeper);
            color: var(--white);
            padding: 0.8rem 2rem;
            border-radius: 8px;
            border: none;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-search:hover { background: var(--blue-dark); }

        /* RESULTS SECTION */
        .results-section {
            padding: 0 4rem 5rem;
        }
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .results-count {
            font-size: 1rem;
            color: var(--text-mid);
        }

        /* ROOM GRID */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.4rem;
        }
        .room-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(128,153,164,0.1);
            transition: all 0.3s ease;
        }
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(128,153,164,0.2);
        }
        .room-img {
            height: 150px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, var(--cream) 0%, var(--blue-pale) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .room-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.4s ease;
        }
        .room-card:hover .room-img img { transform: scale(1.05); }
        .room-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--white);
            color: var(--blue-deeper);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 8px rgba(128,153,164,0.1);
        }
        .room-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue-deeper);
            flex-shrink: 0;
        }
        .room-info {
            padding: 1rem 1.2rem 1.2rem;
        }

          .room-info h3 {
             font-family: 'Playfair Display', serif;
             font-size: 1.25rem;
             font-weight: 700;
             color: var(--text-dark);
\        }

        .room-name {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.6rem;
            line-height: 1.3;
        }
        .room-desc {
            font-size: 0.78rem;
            color: var(--text-mid);
            line-height: 1.5;
            margin-bottom: 0.8rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .room-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
         .room-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; color: var(--blue-deeper);
        }
        .room-price small {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.72rem; color: var(--text-mid);
            font-weight: 400;
        }
        .room-avail {
            display: none;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 14px;
            margin: 2rem 0;
        }
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .empty-title {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        .empty-text {
            color: var(--text-mid);
            margin-bottom: 2rem;
        }
        .btn-back {
            background: var(--blue-pale);
            color: var(--blue-deeper);
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
            display: inline-block;
        }
        .btn-back:hover { background: var(--blue-light); }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
            border: 1px solid var(--blue-pale);
            text-decoration: none;
            color: var(--blue-deeper);
            transition: all 0.2s;
        }
        .pagination a:hover {
            background: var(--blue-pale);
        }
        .pagination .active {
            background: var(--blue-deeper);
            color: var(--white);
            border-color: var(--blue-deeper);
        }

        /* USER DROPDOWN */
        .user-dropdown-wrapper {
            position: relative;
        }

        .user-btn {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.7rem 1.6rem;
            border-radius: 5px;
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
            height: 50px; /* Atur tinggi sesuai kebutuhan */
            width: auto;  /* Agar proporsi tetap terjaga */
            object-fit: contain;
            margin-bottom: 1rem;
        }

        @media (max-width: 900px) {
            .payment-container { padding: 1.5rem; }
            .payment-grid { grid-template-columns: 1fr; }
            .payment-method { position: static; }
            nav { width: 100%; padding: 1rem 1.5rem; left: 0; transform: none; border-radius: 0; margin: 0; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" style="text-decoration: none; color: inherit; cursor: pointer;">
      <img src="{{ asset('img/hotel-logo.png') }}" alt="Logo Hotel" width="110" height="110">   
    </a>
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
                    <i class="fas fa-user"></i> Profil Saya
                </a>
                <a href="{{ route('my-bookings') }}" class="dropdown-item">
                    <i class="fas fa-bookmark"></i> Pemesanan Saya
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

<div class="page-header">
    <h1 class="page-title serif">Search Results</h1>
    <p class="page-subtitle">Found {{ $rooms->total() }} rooms matching your search</p>
</div>

<div class="search-section">
    <form action="{{ route('rooms.search') }}" method="GET" class="search-bar">
        <div class="search-field">
            <label>Check-in</label>
            <input type="date" name="check_in" value="{{ request('check_in') ?? '' }}">
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
            <label>Check-out</label>
            <input type="date" name="check_out" value="{{ request('check_out') ?? '' }}">
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
            <label>Guests</label>
            <select name="guests">
                <option value="">Select Number</option>
                <option value="1" {{ request('guests') === '1' ? 'selected' : '' }}>1 Guest</option>
                <option value="2" {{ request('guests') === '2' ? 'selected' : '' }}>2 Guests</option>
            </select>
        </div>
        <button type="submit" class="btn-search">Search Again</button>
    </form>
</div>

<div class="results-section">
    @if($rooms->count() > 0)
        <div class="results-header">
            <h2 class="results-count serif">{{ $rooms->total() }} Kamar Tersedia</h2>
        </div>
        <div class="room-grid">
            @foreach($rooms as $roomType)
            @if(isset($roomType['first_room']))
            <a href="{{ route('room.show', $roomType['first_room']) }}?check_in={{ request('check_in') }}&check_out={{ request('check_out') }}" style="text-decoration: none; color: inherit;">
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ $roomType['first_room']->image_url ?? asset('img/placeholder.jpg') }}" alt="{{ $roomType['name'] }}">
                        <span class="room-badge">{{ $roomType['available_count'] }} Tersedia</span>
                    </div>
                    <div class="room-info">
                        <h3 class="room-name">{{ $roomType['name'] }}</h3>
                        <div class="room-footer">
                            <div class="room-price">Rp {{ number_format($roomType['price'] ?? 0) }}/malam</div>
                            <div class="room-avail">● Tersedia</div>
                        </div>
                    </div>
                </div>
            </a>
            @endif
            @endforeach
        </div>

        <!-- Pagination -->
        @if($rooms->hasPages())
        <div class="pagination">
            @if($rooms->onFirstPage())
                <span style="opacity: 0.5;">← Sebelumnya</span>
            @else
                <a href="{{ $rooms->previousPageUrl() }}&check_in={{ request('check_in') }}&check_out={{ request('check_out') }}">← Sebelumnya</a>
            @endif

            @foreach($rooms->getUrlRange(1, $rooms->lastPage()) as $page => $url)
                @if($page == $rooms->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}&check_in={{ request('check_in') }}&check_out={{ request('check_out') }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($rooms->hasMorePages())
                <a href="{{ $rooms->nextPageUrl() }}&check_in={{ request('check_in') }}&check_out={{ request('check_out') }}">Selanjutnya →</a>
            @else
                <span style="opacity: 0.5;">Selanjutnya →</span>
            @endif
        </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-icon">🔍</div>
            <h3 class="empty-title">No Rooms Found</h3>
            <p class="empty-text">Sorry, no rooms match your search criteria. Please try with different filters.</p>
            <a href="/" class="btn-back">Back to Home</a>
        </div>
    @endif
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

