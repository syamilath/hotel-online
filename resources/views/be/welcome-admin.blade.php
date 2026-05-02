@extends('layouts.admin-panel')

@section('page-title', 'Selamat Datang Admin')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .welcome-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .welcome-card {
        background: linear-gradient(135deg, #8199a5 0%, #6b7f8f 100%);
        border-radius: 16px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 8px 24px rgba(129, 153, 165, 0.2);
    }

    .welcome-card h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .welcome-card p {
        font-size: 1rem;
        opacity: 0.95;
        margin-bottom: 1.5rem;
    }

    .welcome-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        opacity: 0.9;
        font-size: 0.9rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 1.75rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #f0f1f6;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .stat-card .icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-card .icon-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .stat-card .icon-green {
        background: #d1fae5;
        color: #065f46;
    }

    .stat-card .icon-purple {
        background: #f3e8ff;
        color: #6d28d9;
    }

    .stat-card .icon-orange {
        background: #fed7aa;
        color: #b45309;
    }

    .stat-card h3 {
        font-size: 0.85rem;
        color: #8a8fa8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1a1d2e;
        margin-bottom: 0.5rem;
    }

    .stat-change {
        font-size: 0.85rem;
        color: #6b7291;
    }

    .stat-change.positive {
        color: #065f46;
    }

    .features-section h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1d2e;
        margin-bottom: 1.5rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .feature-item {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        border: 1px solid #f0f1f6;
        transition: all 0.2s;
        cursor: pointer;
    }

    .feature-item:hover {
        border-color: #8199a5;
        box-shadow: 0 4px 16px rgba(129, 153, 165, 0.15);
    }

    .feature-item .icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.75rem;
    }

    .feature-item h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1a1d2e;
        margin-bottom: 0.5rem;
    }

    .feature-item p {
        font-size: 0.85rem;
        color: #8a8fa8;
        line-height: 1.4;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-primary-light {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-primary-light:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    @media (max-width: 768px) {
        .welcome-card {
            padding: 1.5rem;
        }

        .welcome-card h2 {
            font-size: 1.5rem;
        }

        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            padding: 1.25rem;
        }

        .stat-number {
            font-size: 1.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="welcome-container">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <h2>Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
        <p>Anda login sebagai Admin. Kelola seluruh sistem hotel dengan mudah dan efisien.</p>
        <div class="welcome-date">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ now()->format('d M Y') }}
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <!-- Total Kamar -->
        <div class="stat-card">
            <div class="icon icon-blue">
                <i class="fa-solid fa-door-open"></i>
            </div>
            <h3>Total Kamar</h3>
            <div class="stat-number">{{ \App\Models\Room::count() }}</div>
            <div class="stat-change">Semua kamar terdaftar</div>
        </div>
       

        <!-- Menu Restoran -->
        <div class="stat-card">
            <div class="icon icon-purple">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <h3>Menu Aktif</h3>
            <div class="stat-number">{{ \App\Models\RestaurantMenu::where('status', 'available')->count() }}</div>
            <div class="stat-change">Menu tersedia</div>
        </div>

        <!-- Total User -->
        <div class="stat-card">
            <div class="icon icon-orange">
                <i class="fa-solid fa-users"></i>
            </div>
            <h3>Total User</h3>
            <div class="stat-number">{{ \App\Models\User::count() }}</div>
            <div class="stat-change">Pengguna terdaftar</div>
        </div>
    </div>

    <!-- Quick Access Features -->
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                document.body.classList.toggle('sidebar-open');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() {
                document.body.classList.remove('sidebar-open');
            });
        }
    });
</script>
@endsection
