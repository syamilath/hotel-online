<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Hotel Kita') }} - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    @stack('styles')
</head>
<body>
    <div class="dashboard-wrapper">
        <button class="mobile-menu-toggle" type="button" aria-label="Buka menu admin" aria-controls="adminSidebar" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <button class="sidebar-overlay" type="button" aria-label="Tutup menu"></button>

        <!-- SIDEBAR -->
        <div class="sidebar" id="adminSidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
<img src="{{ asset('img/hotel-logo.png') }}" alt="Logo Hotel" width="200" height="200">             </div>
            
            <!-- Navigation -->
            <div class="nav-section">
                @if(auth()->user()->isOwner())
                <div class="nav-label">Statistik</div>
                    <a href="{{ route('owner.dashboard') }}" class="nav-item {{ Route::is('owner.dashboard') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 5h4"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('reports.transactions') }}" 
                        class="nav-item {{ Route::is('reports.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i>
                        Laporan Keuangan
                    </a>
                @else
                  
                @endif
            </div>

            @if(auth()->user()->isAdmin())
                <div class="nav-section">
                    <div class="nav-label">Statistik</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 5h4"/>
                        </svg>
                        Dashboard
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-label">Manajemen Kamar</div>
                    <a href="{{ route('rooms.index') }}" class="nav-item {{ Route::is('rooms.*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5.581m0 0H9m12 0a2 2 0 01-2 2H7a2 2 0 01-2-2m15 0H4"/>
                        </svg>
                        Kelola Kamar
                    </a>

                    <a href="{{ route('room-types.index') }}" class="nav-item {{ Route::is('room-types.*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10V7a2 2 0 012-2h3a2 2 0 012 2v3m0 0V7a2 2 0 012-2h3a2 2 0 012 2v3M3 10v7m18-7v7M3 17h18"/>
                        </svg>
                        Kelola Tipe Kamar
                    </a>
                    <a href="{{ route('bookings.index') }}" class="nav-item {{ Route::is('bookings.*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 11h8M8 15h8"/>
                        </svg>
                        Kelola Pesanan Kamar
                    </a>

                    <div class="nav-label">Manajemen Restoran</div>
                    <a href="{{ route('restaurant-menus.index') }}" class="nav-item {{ Route::is('restaurant-menus.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-utensils"></i>
                        Kelola Menu
                    </a>
                    <a href="{{ route('restaurant-orders.index') }}" class="nav-item {{ Route::is('restaurant-orders.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-receipt"></i>
                        Kelola Pesanan Menu
                    </a>

                    <div class="nav-label">Manajemen User</div>
                      <a href="{{ route('users.index') }}" 
                        class="nav-item {{ Route::is('users.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i>
                        Kelola User
                    </a>
                </div>
            @endif

            <div class="sidebar-bottom">
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item w-full text-left">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="topbar-left">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-right">
                    <span class="date-pill">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ now()->format('d M Y') }}
                    </span>
                </div>
            </div>

            <!-- Content -->
            @yield('content')
        </div>
    </div>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --color-primary: #8199a5;
            --color-primary-dark: #6b7f8f;
            --color-primary-light: #a1adb8;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F4F6FB;
            color: #1A1D23;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .mobile-menu-toggle,
        .sidebar-overlay {
            display: none;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #fff;
            display: flex;
            flex-direction: column;
            padding: 28px 18px;
            border-right: 1px solid #EEF0F6;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 17px;
            color: var(--color-primary);
            margin-bottom: 36px;
            padding-left: 6px;
        }

        .sidebar-logo .logo-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .sidebar-logo .logo-icon svg { width: 18px; height: 18px; color: white; }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            color: black;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 8px;
            padding-left: 10px;
        }

         .nav-sublabel {
            font-size: 15px;
            font-weight: 800;
            color: #A0A8C0;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 8px;
            padding-left: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #6B7291;
            cursor: pointer;
            transition: background .15s, color .15s;
            text-decoration: none;
            margin-bottom: 2px;
            border: none;
            background: none;
        }

        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .nav-item:hover { background: #F4F6FB; color: #1A1D23; }
        .nav-item.active { background: rgba(129, 153, 165, 0.1); color: var(--color-primary); font-weight: 600; }
        .nav-item.active svg { stroke: var(--color-primary); }

        .nav-section { margin-bottom: 24px; }

        .sidebar-bottom {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .support-card {
            background: #F4F6FB;
            border-radius: 14px;
            padding: 16px 14px 14px;
            text-align: center;
            margin-top: 16px;
        }

        .support-avatar {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-primary) 100%);
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }

        .support-card p {
            font-size: 12px;
            color: #6B7291;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .support-card .btn-support {
            display: block;
            background: var(--color-primary);
            color: #fff;
            border-radius: 8px;
            padding: 8px 0;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s;
        }

        .support-card .btn-support:hover { background: var(--color-primary-dark); }

        .main-content {
            margin-left: 220px;
            flex: 1;
            padding: 28px 32px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .topbar-left h1 { font-size: 22px; font-weight: 700; color: #1A1D23; }

        .date-pill {
            display: flex; align-items: center; gap: 6px;
            background: #fff;
            border-radius: 8px;
            padding: 8px 14px;
            border: 1px solid #EEF0F6;
            font-size: 13px;
            color: #6B7291;
        }

        @media (max-width: 991px) {
            body.sidebar-open {
                overflow: hidden;
            }

            .mobile-menu-toggle {
                position: fixed;
                top: 18px;
                left: 16px;
                z-index: 130;
                width: 46px;
                height: 46px;
                border: 1px solid #EEF0F6;
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 5px;
                cursor: pointer;
            }

            .mobile-menu-toggle span {
                width: 18px;
                height: 2px;
                background: #1A1D23;
                border-radius: 999px;
                transition: transform .2s ease, opacity .2s ease;
            }

            body.sidebar-open .mobile-menu-toggle span:nth-child(1) {
                transform: translateY(7px) rotate(45deg);
            }

            body.sidebar-open .mobile-menu-toggle span:nth-child(2) {
                opacity: 0;
            }

            body.sidebar-open .mobile-menu-toggle span:nth-child(3) {
                transform: translateY(-7px) rotate(-45deg);
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                border: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 105;
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
                width: min(280px, 84vw);
                box-shadow: 16px 0 40px rgba(15, 23, 42, 0.16);
                overflow-y: auto;
                z-index: 120;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 84px 18px 24px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 20px;
            }

            .topbar-left h1 {
                font-size: 20px;
                line-height: 1.2;
            }

            .topbar-right {
                width: 100%;
            }

            .date-pill {
                width: fit-content;
                max-width: 100%;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const body = document.body;
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebarOverlay = document.querySelector('.sidebar-overlay');

            if (!menuToggle || !sidebarOverlay) return;

            const closeSidebar = () => {
                body.classList.remove('sidebar-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            };

            const toggleSidebar = () => {
                const isOpen = body.classList.toggle('sidebar-open');
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            };

            menuToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function () {
                if (window.innerWidth > 991) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
