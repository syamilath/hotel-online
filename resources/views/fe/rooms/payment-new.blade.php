<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Kamar — Hotel Kita</title>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text-dark); -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

        .fade-in { animation: fadeIn 0.6s ease-out; }
        .slide-up { animation: slideUp 0.7s ease-out; }
        .slide-down { animation: slideDown 0.6s ease-out; }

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

        .payment-container { margin-top: 120px; padding: 2rem 4rem 5rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
        .page-title { font-size: 2.2rem; margin-bottom: 0.75rem; color: var(--text-dark); font-weight: 700; }
        .page-subtitle { color: var(--text-mid); margin-bottom: 2rem; }
        .payment-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2.5rem; align-items: start; }
        .booking-details, .payment-method {
            background: var(--white); border: 1px solid var(--blue-pale); border-radius: 18px; padding: 2rem; display: flex; flex-direction: column;
        }
        .booking-details { gap: 2rem; }
        .payment-method { gap: 1.5rem; position: sticky; top: 100px; }
        .detail-section { display: flex; flex-direction: column; gap: 1rem; }
        .detail-section-title, .method-title {
            font-size: 0.85rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--blue-dark);
        }
        .detail-row {
            display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; padding-bottom: 0.8rem; border-bottom: 1px solid var(--cream);
        }
        .detail-row:last-child { border-bottom: none; padding-bottom: 0; }
        .detail-label { color: var(--text-mid); }
        .detail-value { color: var(--text-dark); font-weight: 600; }

        .room-card { display: flex; gap: 1rem; padding: 1rem; background: var(--cream); border-radius: 12px; }
        .room-img { width: 80px; height: 80px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
        .room-info { flex: 1; }
        .room-name { font-weight: 600; color: var(--text-dark); margin-bottom: 0.3rem; }
        .room-desc { font-size: 0.85rem; color: var(--text-mid); }

        .payment-intro {
            margin-top: -0.25rem; padding: 1rem 1.1rem; background: rgba(61, 90, 102, 0.06); border: 1px solid var(--blue-pale);
            border-radius: 12px; color: var(--text-mid); font-size: 0.88rem; line-height: 1.6;
        }
        .payment-methods { display: flex; flex-direction: column; gap: 1rem; }
        .method-radio {
            display: flex; align-items: flex-start; gap: 1rem; padding: 1rem; border: 2px solid var(--blue-pale); border-radius: 12px; cursor: pointer; transition: all 0.2s;
        }
        .method-radio:has(input:checked) { border-color: var(--blue-dark); background: rgba(61, 90, 102, 0.05); }
        .method-radio input[type="radio"] { width: 20px; height: 20px; accent-color: var(--blue-deeper); margin-top: 2px; cursor: pointer; }
        .method-info { flex: 1; }
        .method-label { font-weight: 700; color: var(--text-dark); margin-bottom: 0.25rem; }
        .method-desc { font-size: 0.84rem; color: var(--text-mid); }
        .method-badges { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        .method-badge {
            display: inline-flex; align-items: center; padding: 0.35rem 0.7rem; border-radius: 999px; background: var(--white);
            border: 1px solid var(--blue-pale); font-size: 0.75rem; color: var(--text-mid); font-weight: 500;
        }
        .price-summary { background: var(--cream); border-radius: 12px; padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
        .price-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; }
        .price-row.total { border-top: 1px solid var(--blue-pale); padding-top: 1rem; margin-top: 0.5rem; }
        .price-label { color: var(--text-mid); }
        .price-value { color: var(--text-dark); font-weight: 600; }
        .price-row.total .price-value { font-size: 1.3rem; font-family: 'Playfair Display', serif; color: var(--blue-deeper); }
        .btn-pay {
            background: var(--blue-deeper); color: #fff; padding: 1rem 2rem; border: none; border-radius: 12px; font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; transition: all 0.25s; width: 100%;
        }
        .btn-pay:hover { background: var(--blue-dark); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37, 59, 69, 0.22); }
        .btn-pay:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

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
<body>

<nav class="fade-in">
    <div class="nav-logo">
        <a href="/"><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo"></a>
    </div>
    <div class="nav-links">
        <a href="/">← Kembali ke Beranda</a>
    </div>
    @if(auth()->check())
        <div class="user-dropdown-wrapper">
            <button class="user-btn" onclick="toggleDropdown()">
                @include('fe.partials.user-avatar')
                {{ auth()->user()->name }}
            </button>
            <div class="dropdown-menu" id="userDropdown">
                <a href="{{ route('profile.edit') }}" class="dropdown-item"><i class="fas fa-user"></i> Profile</a>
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

<div class="payment-container">
    <h1 class="page-title slide-down">Pembayaran Kamar</h1>
    <p class="page-subtitle slide-down">Selesaikan reservasi kamar dengan metode pembayaran yang paling nyaman.</p>

    <div class="payment-grid">
        <!-- Left Section -->
        <div>
            <!-- Detail Pemesanan -->
            <div class="booking-details slide-up" style="animation-delay: 0.1s;">
                <div>
                    <h2 class="detail-section-title">Detail Kamar</h2>
                    
                    <div class="room-card" style="margin-top: 1rem;">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->type->name }}" class="room-img">
                        @endif
                        <div class="room-info">
                            <div class="room-name">{{ $room->type->name }}</div>
                            <div class="room-desc">Room #{{ $room->room_number }}</div>
                            <div class="room-desc" style="margin-top: 0.5rem;">{{ $room->type->description }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Pemesanan -->
            <div class="booking-details slide-up" style="animation-delay: 0.15s;">
                <h2 class="detail-section-title">Rincian Pemesanan</h2>
                
                <div class="detail-row">
                    <span class="detail-label">Check-in</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($checkIn)->format('d M Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-out</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Jumlah Malam</span>
                    <span class="detail-value">{{ $nights }} malam</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Harga per Malam</span>
                    <span class="detail-value">Rp {{ number_format($room->type->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <form action="{{ route('payment.store') }}" method="POST" id="paymentForm">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">
                <input type="hidden" name="check_in" value="{{ $checkIn }}">
                <input type="hidden" name="check_out" value="{{ $checkOut }}">
                <input type="hidden" name="nights" value="{{ $nights }}">
                <input type="hidden" name="total_price" value="{{ $totalPrice }}">

                <div class="booking-details slide-up" style="animation-delay: 0.2s;">
                    <h2 class="detail-section-title">Metode Pembayaran</h2>
                    
                    <div class="payment-intro">
                        Pilih metode pembayaran yang paling nyaman untuk Anda. Opsi Midtrans menyediakan berbagai pilihan pembayaran dalam satu platform.
                    </div>

                    <div class="payment-methods" style="margin-top: 1.5rem;">
                        <label class="method-radio">
                            <input type="radio" name="payment_method" value="cash" checked required>
                            <div class="method-info">
                                <div class="method-label"><i class="fas fa-money-bill-wave"></i> Bayar Saat Check-in</div>
                                <div class="method-desc">Pembayaran dilakukan di hotel saat proses check-in.</div>
                            </div>
                        </label>

                        <label class="method-radio">
                            <input type="radio" name="payment_method" value="midtrans" required>
                            <div class="method-info">
                                <div class="method-label"><i class="fas fa-credit-card"></i> Midtrans</div>
                                <div class="method-desc">Pembayaran online dengan banyak pilihan metode.</div>
                                <div class="method-badges">
                                    <span class="method-badge">Transfer bank / VA</span>
                                    <span class="method-badge">QRIS & e-wallet</span>
                                    <span class="method-badge">Kartu debit / kredit</span>
                                    <span class="method-badge">Gerai & cicilan</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="btn-pay" id="submitBtn" style="margin-top: 2rem;">
                        <i class="fas fa-check-circle"></i> Lanjutkan Pembayaran
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Section - Payment Summary -->
        <div class="payment-method slide-up" style="animation-delay: 0.25s;">
            <div>
                <h2 class="method-title">Ringkasan Pembayaran</h2>
                
                <div class="price-summary">
                    <div class="price-row">
                        <span class="price-label">Harga per Malam</span>
                        <span class="price-value">Rp {{ number_format($room->type->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Jumlah Malam</span>
                        <span class="price-value">{{ $nights }}x</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Pajak & Biaya</span>
                        <span class="price-value">Rp 0</span>
                    </div>
                    <div class="price-row total">
                        <span class="price-label">Total Pembayaran</span>
                        <span class="price-value">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="method-title" style="margin-top: 2rem;">Informasi Penting</h2>
                <ul style="display: flex; flex-direction: column; gap: 1rem; font-size: 0.85rem; color: var(--text-mid); list-style: none; padding: 0;">
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--blue-darker); font-weight: 600; flex-shrink: 0;">✓</span>
                        <span>Pembayaran Midtrans terenkripsi dan aman.</span>
                    </li>
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--blue-darker); font-weight: 600; flex-shrink: 0;">✓</span>
                        <span>Konfirmasi booking langsung setelah pembayaran berhasil.</span>
                    </li>
                    <li style="display: flex; gap: 0.8rem;">
                        <span style="color: var(--blue-darker); font-weight: 600; flex-shrink: 0;">✓</span>
                        <span>Dapat membatalkan hingga 2 hari sebelum check-in.</span>
                    </li>
                </ul>
            </div>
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
        <p>&copy; 2024 Hotel Kita. All rights reserved.</p>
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

    document.getElementById('paymentForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 0.5rem;"></i>Memproses';
        }
    });
</script>

</body>
</html>
