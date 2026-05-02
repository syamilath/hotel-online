<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Essence Hotel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
           *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #F2EFE9;
            --dark-teal: #1E3A47;
            --mid-teal: #2D5566;
            --accent: #4A7D94;
            --text-dark: #1a2e38;
            --text-muted: #7a8f98;
            --border: #d8d2c8;
            --white: #ffffff;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Jost', sans-serif;
            display: flex;
            flex-direction: row;
            min-height: 100vh;
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            flex: 1;
            min-width: 0;
            background: linear-gradient(160deg, var(--dark-teal) 0%, var(--mid-teal) 60%, var(--accent) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -100px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.07);
            pointer-events: none;
        }

         .panel-left img {
            width: 150px;
            height: 55px;
            margin-left: -10px;
        }


        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            position: relative;
            z-index: 1;
            text-decoration: none;
        }

        .brand-icon { width: 32px; height: 32px; opacity: 0.9; }

        .brand-text { display: flex; flex-direction: column; line-height: 1; }

        .brand-name {
            font-family: 'Jost', sans-serif;
            font-weight: 500;
            font-size: 0.95rem;
            letter-spacing: 0.18em;
            color: var(--white);
            text-transform: uppercase;
        }

        .brand-sub {
            font-size: 0.55rem;
            letter-spacing: 0.25em;
            color: rgba(255,255,255,0.45);
            text-transform: uppercase;
            margin-top: 3px;
        }

        .panel-tagline {
            position: relative;
            z-index: 1;
        }

        .diamond {
            display: block;
            width: 7px;
            height: 7px;
            background: rgba(255,255,255,0.35);
            transform: rotate(45deg);
            margin-bottom: 1.2rem;
        }

        .panel-tagline h1 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 300;
            font-size: clamp(2rem, 3vw, 3.2rem);
            line-height: 1.2;
            color: var(--white);
        }

        .panel-tagline h1 em {
            font-style: italic;
            color: rgba(255,255,255,0.65);
        }

        .panel-tagline p {
            margin-top: 1.2rem;
            font-size: 0.8rem;
            font-weight: 300;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.04em;
            line-height: 1.8;
            max-width: 280px;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            width: 440px;
            flex-shrink: 0;
            background: var(--cream);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3.5rem 3rem;
            position: relative;
            overflow-y: auto;
            
        }

        .login-header { margin-bottom: 2.5rem; }

        .diamond-sm {
            display: block;
            width: 5px;
            height: 5px;
            background: var(--accent);
            transform: rotate(45deg);
            margin-bottom: 0.9rem;
        }

        .login-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 400;
            font-size: 2.2rem;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 0.4rem;
        }

        .login-header p {
            font-size: 0.78rem;
            color: var(--text-muted);
            letter-spacing: 0.04em;
            font-weight: 300;
        }

        .login-header {
            margin-top: 50px;
        }

        /* Session status */
        .session-alert {
            background: rgba(74,125,148,0.08);
            border-left: 2px solid var(--accent);
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            color: var(--mid-teal);
            margin-bottom: 1.5rem;
            letter-spacing: 0.02em;
        }

        /* Form */
        .form-group { margin-bottom: 1.6rem; }

        .field-label {
            display: block;
            font-size: 0.62rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            font-weight: 400;
        }

        .field-input {
            width: 100%;
            padding: 0.85rem 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--border);
            font-family: 'Jost', sans-serif;
            font-size: 0.9rem;
            font-weight: 300;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.3s ease;
            letter-spacing: 0.03em;
            border-radius: 0;
            -webkit-appearance: none;
        }

        .field-input:focus { border-bottom-color: var(--dark-teal); }
        .field-input::placeholder { color: #ccc7bc; font-weight: 300; }

        .field-error {
            font-size: 0.72rem;
            color: #a0524a;
            margin-top: 0.35rem;
            letter-spacing: 0.02em;
        }

        /* Remember + Forgot */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            margin-top: 0.5rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 300;
            cursor: pointer;
        }

        .check-input {
            width: 14px;
            height: 14px;
            border: 1px solid var(--border);
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            position: relative;
            background: transparent;
            flex-shrink: 0;
        }

        .check-input:checked { background: var(--dark-teal); border-color: var(--dark-teal); }

        .check-input:checked::after {
            content: '';
            position: absolute;
            left: 3px; top: 1px;
            width: 5px; height: 8px;
            border: 1.5px solid white;
            border-top: none; border-left: none;
            transform: rotate(40deg);
        }

        .forgot-link {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-decoration: none;
            letter-spacing: 0.05em;
            transition: color 0.2s;
            font-weight: 300;
        }

        .forgot-link:hover { color: var(--dark-teal); }

        /* Submit */
        .btn-login {
            width: 100%;
            padding: 1rem;
            background: var(--dark-teal);
            color: var(--white);
            border: none;
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-login:hover { background: var(--mid-teal); }

        .panel-right-footer {
            position: absolute;
            bottom: -7rem;
            left: 0; right: 0;
            text-align: center;
            font-size: 0.6rem;
            letter-spacing: 0.12em;
            color: var(--border);
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .panel-left { min-height: 260px; flex: none; }
            .panel-right { width: 100%; padding: 2.5rem 1.5rem; }
        }
    </style>
</head>
<body>

    {{-- LEFT PANEL (SAMA) --}}
    <div class="panel-left">
        <a href="/" class="brand">
        <img src="{{ asset('img/hotel-logo.png') }}" alt="Essence Hotel" class="brand-icon">
            <div class="brand-text">
             
            </div>
        </a>

        <div class="panel-tagline">
            <span class="diamond"></span>
            <h1>Create your <em>sanctuary</em><br>with timeless<br><em>elegance.</em></h1>
            <p>Join us and experience refined hospitality crafted for your comfort.</p>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="panel-right">

        <div class="login-header">
            <span class="diamond-sm"></span>
            <h2>Create Account</h2>
            <p>Register to begin your luxury experience</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="form-group">
                <label class="field-label">Full Name</label>
                <input type="text" name="name" class="field-input"
                       value="{{ old('name') }}" required placeholder="Your name">
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label class="field-label">Email Address</label>
                <input type="email" name="email" class="field-input"
                       value="{{ old('email') }}" required placeholder="your@email.com">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="form-group">
                <label class="field-label">Phone Number</label>
                <input type="tel" name="phone" class="field-input"
                       value="{{ old('phone') }}" required placeholder="+62812345678">
                @error('phone')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="field-label">Password</label>
                <input type="password" name="password" class="field-input"
                       required placeholder="••••••••">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="form-group">
                <label class="field-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="field-input"
                       required placeholder="••••••••">
                @error('password_confirmation')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Redirect Login --}}
            <div class="form-options" style="justify-content: flex-end;">
                <a href="{{ route('login') }}" class="forgot-link">
                    Already have an account?
                </a>
            </div>

            <button type="submit" class="btn-login">Register</button>
        </form>

        <div class="panel-right-footer">
            © {{ date('Y') }} Essence Hotel · All rights reserved
        </div>
    </div>

</body>
</html>