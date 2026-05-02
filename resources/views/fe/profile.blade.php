<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — Hotel Kita</title>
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
        .profile-container {
            margin-top: 106px;
            padding: 2rem 4rem 5rem;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: var(--text-dark);
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2.5rem;
            align-items: start;
        }

        /* PROFILE CARD */
        .profile-card {
            background: var(--white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--blue-deeper) 0%, var(--blue-dark) 100%);
            padding: 2rem;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .profile-avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 1rem;
        }

        .profile-avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            border: 4px solid rgba(255,255,255,0.3);
            object-fit: cover;
        }

        .profile-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .profile-role {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .profile-info {
            padding: 1.5rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--blue-pale);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-deeper);
            flex-shrink: 0;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.75rem;
            color: var(--text-mid);
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }

        .info-value {
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        /* EDIT FORM */
        .edit-form {
            background: var(--white);
            border-radius: 14px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .form-title {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-input {
            padding: 0.9rem;
            border: 1px solid var(--blue-pale);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--text-dark);
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--blue-slate);
            box-shadow: 0 0 0 3px rgba(128, 153, 164, 0.1);
        }

        .form-file-input {
            padding: 0.9rem;
            border: 2px dashed var(--blue-pale);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .form-file-input:hover {
            border-color: var(--blue-slate);
            background: rgba(128, 153, 164, 0.05);
        }

        .form-error {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.3rem;
        }

        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-primary {
            background: var(--blue-deeper);
            color: #fff;
            flex: 1;
        }

        .btn-primary:hover {
            background: var(--blue-dark);
        }

        .btn-secondary {
            background: var(--blue-pale);
            color: var(--blue-deeper);
        }

        .btn-secondary:hover {
            background: var(--blue-light);
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #10b981;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #ef4444;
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

<!-- NAV -->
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

<!-- PROFILE SECTION -->
<div class="profile-container">
    <h1 class="page-title">User Profile</h1>

    <!-- Messages -->
    @if($message = session('success'))
        <div class="success-message">
            <i class="fas fa-check-circle"></i> {{ $message }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i> 
            {{ $errors->first() }}
        </div>
    @endif

    <div class="profile-grid">
        <!-- LEFT: PROFILE INFO -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar-wrapper">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}" class="profile-avatar">
                    @else
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>
                <div class="profile-name">{{ auth()->user()->name }}</div>
<div class="profile-role" style="text-transform: capitalize;">
    {{ auth()->user()->role ?? 'Member' }}
</div>            </div>

            <div class="profile-info">
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ auth()->user()->email }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value">{{ auth()->user()->phone ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Member Since</div>
                        <div class="info-value">{{ auth()->user()->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: EDIT FORM -->
        <div class="edit-form">
            <div class="form-title">
                <i class="fas fa-edit"></i> Edit Profile
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label">Profile Picture</label>
                    <label class="form-file-input">
                        <input type="file" name="profile_picture" accept="image/*" style="display: none;" id="profile_picture_input">
                        <div style="padding: 1.5rem; text-align: center; cursor: pointer;">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 1.8rem; color: var(--blue-slate); margin-bottom: 0.5rem; display: block;"></i>
                            <span style="font-size: 0.9rem; color: var(--text-mid);">Click to upload (Max: 2MB)</span>
                        </div>
                    </label>
                    <small style="color: var(--text-mid); font-size: 0.8rem;">Format: JPG, PNG, GIF</small>
                    @error('profile_picture')
                        <div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" class="form-input" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" class="form-input" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" value="{{ auth()->user()->phone }}" placeholder="+62 or 0..." class="form-input" required>
                    <small style="color: var(--text-mid); margin-top: 0.3rem;">Format: +62812345678 or 08123456789</small>
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Account number</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', auth()->user()->bank_account_number) }}" placeholder="Example: BCA - 1234567890" class="form-input">
                    <small style="color: var(--text-mid); margin-top: 0.3rem;">Enter your bank name and account number.</small>
                    @error('bank_account_number')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">New Password (Optional)</label>
                    <input type="password" name="password" placeholder="Leave blank if you don't want to change" class="form-input">
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Confirm new password" class="form-input">
                    @error('password_confirmation')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center;">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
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

// Show selected file name
document.getElementById('profile_picture_input')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    if (fileName) {
        const label = e.target.closest('label');
        label.querySelector('span').textContent = 'File: ' + fileName;
    }
});
</script>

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

</body>
</html>

