<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings — Hotel Kita</title>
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
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
        }
        h1, h2, h3 { font-family: 'Playfair Display', serif; font-weight: 600; }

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
            border-radius: 14px;
            height: 62px;
        }
        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700;
            color: var(--text-dark);
            display: flex; align-items: center; gap: 0.7rem;
        }
        .nav-logo img { border-radius: 5px; width: auto; height: 45px; }
        .nav-links { display: flex; gap: 2.5rem; }
        .nav-links a {
            font-size: 0.88rem; font-weight: 400; letter-spacing: 0.05em;
            color: var(--text-mid); text-decoration: none;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--text-dark); }
        .nav-btn {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.6rem 1.4rem;
            border-radius: 5px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem; font-weight: 700;
            letter-spacing: 0.05em;
            text-decoration: none;
            transition: all 0.25s;
        }
        .nav-btn:hover { background: var(--blue-dark); }

        /* USER DROPDOWN */
        .user-dropdown-wrapper {
            position: relative;
        }

        .user-btn {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.6rem 1.4rem;
            border-radius: 5px;
            font-family: 'DM Sans', sans-serif;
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
            background: var(--cream);
        }

        .dropdown-logout {
            color: #dc2626;
        }

        .dropdown-logout:hover {
            background: #fee2e2;
        }

        /* CONTAINER */
        .bookings-container {
            margin-top: 106px;
            padding: 3rem 4rem 5rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-title {
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: var(--text-dark);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .btn-back {
            background: var(--blue-pale);
            color: var(--text-dark);
            padding: 0.7rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-back:hover {
            background: var(--blue-light);
            transform: translateX(-2px);
        }

        /* BOOKINGS LIST */
        .bookings-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .booking-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--blue-pale);
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.2s;
        }

        .booking-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .booking-header {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 2rem;
            padding: 1.5rem;
            border-bottom: 1px solid var(--blue-pale);
            align-items: center;
        }

        .booking-number {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .booking-date {
            font-size: 0.85rem;
            color: var(--text-mid);
        }

        .booking-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-confirmed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-failed {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .booking-body {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 2rem;
        }

        .booking-room {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .room-image {
            width: 120px;
            height: 90px;
            border-radius: 8px;
            background: var(--blue-pale);
            flex-shrink: 0;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        

        .room-info {
            flex: 1;
        }

        .room-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.3rem;
        }

        .room-type {
            font-size: 0.85rem;
            color: var(--text-mid);
            margin-bottom: 0.5rem;
        }

        .info-grid {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .info-item-icon {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-deeper);
            flex-shrink: 0;
        }

        .info-item-label {
            font-size: 0.75rem;
            color: var(--text-mid);
            text-transform: uppercase;
        }

        .info-item-value {
            font-weight: 500;
            color: var(--text-dark);
        }

        .booking-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--blue-pale);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-price {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .total-label {
            font-size: 0.85rem;
            color: var(--text-mid);
            text-transform: uppercase;
        }

        .total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--blue-deeper);
        }

        .action-buttons {
            display: flex;
            gap: 0.8rem;
        }

        .btn {
            padding: 0.7rem 1.2rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-view {
            background: var(--blue-deeper);
            color: #fff;
        }

        .btn-view:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
        }

        .btn-download {
            background: var(--blue-pale);
            color: var(--text-dark);
        }

        .btn-download:hover {
            background: var(--blue-light);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 12px;
            border: 1px dashed var(--blue-pale);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--blue-light);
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

        .empty-cta {
            background: var(--blue-deeper);
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }

        .empty-cta:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .pagination a, .pagination span {
            padding: 0.6rem 0.9rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            border: 1px solid var(--blue-pale);
            color: var(--text-dark);
            transition: all 0.2s;
        }

        .pagination a:hover {
            background: var(--cream);
            border-color: var(--blue-slate);
        }

        .pagination .active {
            background: var(--blue-deeper);
            color: #fff;
            border-color: var(--blue-deeper);
        }

        /* TABS */
        .tabs-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--blue-pale);
        }

        .tab-btn {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--text-mid);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: -2px;
        }

        .tab-btn:hover {
            color: var(--text-dark);
        }

        .tab-btn.active {
            color: var(--blue-deeper);
            border-bottom-color: var(--blue-deeper);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .order-items-list {
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .order-items-list li {
            padding: 0.3rem 0;
            display: flex;
            justify-content: space-between;
        }

        .item-qty {
            color: var(--text-mid);
            margin-left: 1rem;
        }

        @media (max-width: 768px) {
            .bookings-container {
                padding: 2rem;
            }
            .page-title {
                font-size: 1.8rem;
            }
            .booking-header {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .booking-body {
                grid-template-columns: 1fr;
            }
            .booking-footer {
                flex-direction: column;
                gap: 1rem;
            }
            .action-buttons {
                width: 100%;
            }
            .btn {
                flex: 1;
            }
            .tabs-container {
                gap: 0;
            }
            .tab-btn {
                padding: 0.8rem 1rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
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

<!-- BOOKINGS CONTAINER -->
<div class="bookings-container">
    <div class="page-header">
        <h1 class="page-title">My Bookings</h1>
        <a href="{{ route('profile.edit') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Profile
        </a>
    </div>

    <!-- TABS -->
    <div class="tabs-container">
        <button class="tab-btn active" onclick="switchTab('rooms')">
            <i class="fas fa-door-open"></i> Room Bookings ({{ $bookings->count() }})
        </button>
        <button class="tab-btn" onclick="switchTab('restaurant')">
            <i class="fas fa-utensils"></i> Restaurant Orders ({{ $restaurantOrders->count() }})
        </button>
    </div>

    <!-- ROOMS TAB -->
    <div id="rooms-tab" class="tab-content active">
        @if($bookings->count() > 0)
            <div class="bookings-list">
                @foreach($bookings as $booking)
                    <div class="booking-card">
                        <!-- HEADER -->
                        <div class="booking-header">
                            <div>
                                <div class="booking-number">Order #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="booking-date">{{ $booking->created_at->format('d M Y H:i') }}</div>
                            </div>
                            <div class="booking-status status-{{ strtolower($booking->status) }}">
                                @if($booking->status === 'confirmed')
                                    <i class="fas fa-check-circle"></i>
                                @elseif($booking->status === 'pending')
                                    <i class="fas fa-hourglass"></i>
                                @else
                                    <i class="fas fa-times-circle"></i>
                            @endif
                            {{ ucfirst($booking->status) }}
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="booking-body">
                        <div class="booking-room">
                            @if($booking->room->image)
                                <div class="room-image">
                                    <img src="{{ asset('storage/' . $booking->room->image) }}" alt="{{ $booking->room->room_number }}">
                                </div>
                            @else
                                <div class="room-image" style="background: var(--blue-pale); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-door-open" style="font-size: 2.5rem; color: var(--text-mid);"></i>
                                </div>
                            @endif
                            <div class="room-info">
                                <div class="room-name">Room {{ $booking->room->room_number }}</div>
                                <div class="room-type">{{ $booking->room->type->name ?? 'Standard' }}</div>
                                @if($booking->room->description)
                                    <p style="font-size: 0.85rem; color: var(--text-mid); margin-top: 0.5rem;">{{ Str::limit($booking->room->description, 100) }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Check In</div>
                                    <div class="info-item-value">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Check Out</div>
                                    <div class="info-item-value">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-moon"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Duration</div>
                                    <div class="info-item-value">{{ $booking->nights }} Nights</div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-mug-hot"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Breakfast</div>
                                    <div class="info-item-value">{{ $booking->include_breakfast ? 'Included' : 'No' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Payment Method</div>
                                    <div class="info-item-value">
                                        @if($booking->payment)
                                            @if($booking->payment->payment_method === 'bank_transfer' || $booking->payment->payment_method === 'transfer')
                                                <i class="fas fa-building"></i> Bank Transfer
                                            @elseif($booking->payment->payment_method === 'cash')
                                                <i class="fas fa-money-bill-wave"></i> Cash
                                            @else
                                                {{ ucfirst($booking->payment->payment_method) }}
                                            @endif
                                        @else
                                            N/A
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-item-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div>
                                    <div class="info-item-label">Payment Status</div>
                                    <div class="info-item-value">
                                      @if($booking->payment)
    @php
        $paymentStatus = $booking->status === 'confirmed'
            ? 'paid'
            : $booking->payment->payment_status;
    @endphp

    <span style="
        padding: 0.2rem 0.6rem;
        border-radius: 4px;
        font-size: 0.75rem;
        @if($paymentStatus === 'paid')
            background: rgba(16, 185, 129, 0.2);
            color: var(--success);
        @elseif($paymentStatus === 'pending')
            background: rgba(245, 158, 11, 0.2);
            color: var(--warning);
        @else
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
        @endif
    ">
        {{ ucfirst($paymentStatus) }}
    </span>
@else
    N/A
@endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FOOTER -->
                    <div class="booking-footer">
                        <div class="total-price">
                            <div class="total-label">Total Price</div>
                            <div class="total-amount">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="action-buttons">
                            <a href="{{ route('home') }}" class="btn btn-view">
                                <i class="fas fa-eye"></i> View Other Rooms
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $bookings->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="empty-title">No Room Bookings</h2>
            <p class="empty-text">You haven't made any room bookings yet. Explore our rooms and make your first booking!</p>
            <a href="{{ route('home') }}" class="empty-cta">
                <i class="fas fa-arrow-right" style="margin-right: 0.5rem;"></i> View Our Rooms
            </a>
        </div>
    @endif
    </div>

    <!-- RESTAURANT TAB -->
    <div id="restaurant-tab" class="tab-content">
        @if($restaurantOrders->count() > 0)
            <div class="bookings-list">
                @foreach($restaurantOrders as $order)
                    <div class="booking-card">
                        <!-- HEADER -->
                        <div class="booking-header">
                            <div>
                                <div class="booking-number">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="booking-date">{{ $order->created_at->format('d M Y H:i') }}</div>
                            </div>
                            <div class="booking-status status-{{ strtolower($order->status) }}">
                                @if($order->status === 'completed' || $order->status === 'confirmed')
                                    <i class="fas fa-check-circle"></i>
                                @elseif($order->status === 'pending' || $order->status === 'processing')
                                    <i class="fas fa-hourglass"></i>
                                @else
                                    <i class="fas fa-times-circle"></i>
                                @endif
                                {{ ucfirst($order->status) }}
                            </div>
                        </div>

                        <!-- BODY -->
                        <div class="booking-body">
                            <div class="booking-room">
                                @php
                                    $firstItem = $order->details->first();
                                @endphp
                                @if($firstItem && $firstItem->menu->foto_url)
                                    <div class="room-image" style="background: transparent">
                                        <img src="{{ asset('storage/' . $firstItem->menu->foto_url) }}" alt="{{ $firstItem->menu->name }}" style="object-fit: contain">
                                    </div>
                                @else
                                    <div class="room-image" style="background: var(--blue-pale); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-utensils" style="font-size: 2.5rem; color: var(--text-mid);"></i>
                                    </div>
                                @endif
                                <div style="flex: 1;">
                                    <div class="room-name">Order List</div>
                                    <div class="room-type">{{ $order->details->count() }} item(s)</div>
                                    <ul class="order-items-list" style="margin-top: 0.8rem; list-style: none;">
                                        @foreach($order->details->take(3) as $detail)
                                            <li>
                                                <span>{{ Str::limit($detail->menu->name, 25) }}</span>
                                                <span class="item-qty">×{{ $detail->quantity }}</span>
                                            </li>
                                        @endforeach
                                        @if($order->details->count() > 3)
                                            <li style="color: var(--text-mid); font-style: italic;">
                                                ...dan {{ $order->details->count() - 3 }} item lainnya
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-item-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <div class="info-item-label">Order Date</div>
                                        <div class="info-item-value">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-item-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <div class="info-item-label">Order Time</div>
                                        <div class="info-item-value">{{ \Carbon\Carbon::parse($order->created_at)->format('H:i') }}</div>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-item-icon">
                                        <i class="fas fa-concierge-bell"></i>
                                    </div>
                                    <div>
                                        <div class="info-item-label">Item</div>
                                        <div class="info-item-value">{{ $order->details->count() }} Item</div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-item-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div>
                                        <div class="info-item-label">Status</div>
                                        <div class="info-item-value">{{ ucfirst($order->status) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FOOTER -->
                        <div class="booking-footer">
                            <div class="total-price">
                                <div class="total-label">Total Harga</div>
                                <div class="total-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                            </div>
                            <div class="action-buttons">
                                <a href="{{ route('home') }}" class="btn btn-view">
                                    <i class="fas fa-eye"></i> View Other Menus
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h2 class="empty-title">No Restaurant Orders</h2>
                <p class="empty-text">You haven't placed any restaurant orders yet. Explore our menu and order now!</p>
                <a href="{{ route('restaurant.index') }}" class="empty-cta">
                    <i class="fas fa-arrow-right" style="margin-right: 0.5rem;"></i> View Restaurant Menu
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const userBtn = document.querySelector('.user-btn');
    if (!dropdown.contains(event.target) && !userBtn.contains(event.target)) {
        dropdown.classList.remove('active');
    }
});

// Tab switching function
function switchTab(tabName) {
    // Hide all tabs
    document.getElementById('rooms-tab').classList.remove('active');
    document.getElementById('restaurant-tab').classList.remove('active');
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    if (tabName === 'rooms') {
        document.getElementById('rooms-tab').classList.add('active');
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
    } else if (tabName === 'restaurant') {
        document.getElementById('restaurant-tab').classList.add('active');
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
    }
}
</script>

</body>
</html>

