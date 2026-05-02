@extends('layouts.admin-panel')

@section('page-title', 'Dashboard Admin')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Bricolage+Grotesque:wght@700;800&display=swap" rel="stylesheet">
<style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg:        #F4F6FA;
        --surface:   #FFFFFF;
        --border:    #E9EBF3;
        --text-dark: #111827;
        --text-mid:  #6B7280;
        --text-soft: #9CA3AF;
        --accent:    #4F6EF7;
        --green:     #22C55E;
        --amber:     #F59E0B;
        --red:       #EF4444;
        --blue:      #3B82F6;
        --purple:    #A855F7;
        --radius:    14px;
        --shadow:    0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
        --shadow-md: 0 4px 12px rgba(0,0,0,.08);
    }

    .db {
        font-family: 'Figtree', sans-serif;
        background: var(--bg);
        min-height: 100vh;
        color: var(--text-dark);
        padding: 0;
    }

    /* ── Page Header ── */
    .db-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }
    .db-header-title {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
    }
    .db-header-sub {
        font-size: 13px;
        color: var(--text-soft);
        margin-top: 3px;
    }
    .db-header-actions {
        display: flex;
        gap: 8px;
        align-items: end;
        margin-bottom: 10px;
    }
    .btn-primary {
        background: var(--text-dark);
        color: #fff;
        border: none;
        padding: 9px 18px;
        border-radius: 10px;
        font-family: 'Figtree', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background .2s, transform .15s;
    }
    .btn-primary:hover { background: #374151; transform: translateY(-1px); }
    .btn-ghost {
        background: var(--surface);
        color: var(--text-mid);
        border: 1px solid var(--border);
        padding: 9px 14px;
        border-radius: 10px;
        font-family: 'Figtree', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;F
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background .2s;
    }
    .btn-ghost:hover { background: #F9FAFB; }

    /* ── Grids ── */
    .g4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 14px; }
    .g3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 14px; }
    .g2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .g-main { display: grid; grid-template-columns: 1fr 380px; gap: 14px; margin-bottom: 14px; }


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

    /* ── Card ── */
    .card {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        padding: 20px;
    }
    .card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .card-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
    }
    .card-hint {
        font-size: 11px;
        color: var(--text-soft);
    }

    /* ── Stat Card ── */
    .stat-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 14px;
    }
    .stat-label {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-soft);
        letter-spacing: .02em;
        text-transform: uppercase;
    }
    .stat-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon svg { width: 18px; height: 18px; }
    .stat-num {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 34px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
        letter-spacing: -1px;
        margin-bottom: 10px;
    }
    .stat-num.md { font-size: 24px; }
    .stat-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .tag {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 7px;
        border-radius: 6px;
    }
    .tag svg { width: 9px; height: 9px; }
    .tag-green  { color: #15803D; background: #DCFCE7; }
    .tag-red    { color: #B91C1C; background: #FEE2E2; }
    .tag-amber  { color: #B45309; background: #FEF3C7; }
    .tag-blue   { color: #1D4ED8; background: #DBEAFE; }
    .tag-purple { color: #7E22CE; background: #F3E8FF; }
    .tag-gray   { color: #4B5563; background: #F3F4F6; }
    .stat-since { font-size: 11px; color: var(--text-soft); }

    /* ── Invoice Cards (like reference) ── */
    .invoice-pair {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }
    .invoice-card {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .invoice-info-label { font-size: 12px; color: var(--text-soft); margin-bottom: 4px; }
    .invoice-info-val {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -.5px;
        line-height: 1.1;
    }
    .invoice-info-sub { font-size: 11px; color: var(--text-soft); margin-top: 3px; }
    .ring-outer {
        position: relative;
        width: 60px; height: 60px;
        flex-shrink: 0;
    }
    .ring-outer canvas { position: absolute; top: 0; left: 0; }
    .ring-pct {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%,-50%);
        font-size: 10px;
        font-weight: 700;
        color: var(--text-dark);
    }
    .ring-badge {
        position: absolute;
        top: -2px; right: -4px;
        background: #DCFCE7;
        color: #15803D;
        font-size: 9px;
        font-weight: 700;
        padding: 2px 5px;
        border-radius: 20px;
        white-space: nowrap;
    }
    .ring-badge.amber { background: #FEF3C7; color: #B45309; }

    /* ── Charts ── */
    .chart-wrap { position: relative; width: 100%; }
    .line-chart-card {
        margin-bottom: 14px;
    }
    .line-chart-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 18px;
    }
    .line-chart-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }
    .line-chart-sub {
        font-size: 12px;
        color: var(--text-soft);
        margin-top: 4px;
    }
    .line-chart-total {
        text-align: right;
        flex-shrink: 0;
    }
    .line-chart-total span {
        display: block;
        font-size: 11px;
        color: var(--text-soft);
        margin-bottom: 3px;
    }
    .line-chart-total strong {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 22px;
        line-height: 1;
        color: var(--text-dark);
    }

    /* ── Table ── */
    .dt { width: 100%; border-collapse: collapse; font-size: 12.5px; }
    .dt th {
        text-align: left;
        color: var(--text-soft);
        font-weight: 500;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: 0 0 10px;
        border-bottom: 1px solid var(--border);
    }
    .dt td {
        padding: 11px 0;
        border-bottom: 1px solid #F3F4F8;
        color: #374151;
        vertical-align: middle;
    }
    .dt tr:last-child td { border-bottom: none; }
    .dt td:last-child, .dt th:last-child { text-align: right; }

    .avatar {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }
    .avatar.g { background: linear-gradient(135deg, #11998e, #38ef7d); }
    .avatar.o { background: linear-gradient(135deg, #f7971e, #ffd200); }
    .avatar.r { background: linear-gradient(135deg, #eb3349, #f45c43); }
    .avatar.b { background: linear-gradient(135deg, #4facfe, #00f2fe); }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }
    .pill::before {
        content: '';
        width: 5px; height: 5px;
        border-radius: 50%;
        background: currentColor;
        opacity: .7;
    }
    .pill-green   { color: #15803D; background: #DCFCE7; }
    .pill-blue    { color: #1D4ED8; background: #DBEAFE; }
    .pill-red     { color: #B91C1C; background: #FEE2E2; }
    .pill-amber   { color: #B45309; background: #FEF3C7; }
    .pill-gray    { color: #4B5563; background: #F3F4F6; }

    /* ── Progress Bar ── */
    .prog-row { display: flex; flex-direction: column; gap: 10px; }
    .prog-item {}
    .prog-label { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
    .prog-label span:first-child { color: var(--text-mid); font-weight: 500; }
    .prog-label span:last-child  { color: var(--text-dark); font-weight: 600; }
    .prog-track { height: 6px; background: var(--bg); border-radius: 99px; overflow: hidden; }
    .prog-fill  { height: 100%; border-radius: 99px; transition: width 1s ease; }

    /* ── Mini trend sparkline ── */
    .sparkline-wrap { height: 36px; margin-top: 8px; }

    /* ── Divider ── */
    .divider { height: 1px; background: var(--border); margin: 12px 0; }
    .dt-wrap { width: 100%; overflow-x: auto; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .g4 { grid-template-columns: repeat(2, 1fr); }
        .g-main { grid-template-columns: 1fr; }
    }
    @media (max-width: 700px) {
        .db-header {
            flex-direction: column;
            gap: 14px;
            align-items: stretch;
        }
        .db-header-title {
            font-size: 22px;
        }
        .db-header-actions {
            width: 100%;
            
        }

      
        
        .btn-ghost,
        .btn-primary {
            width: 100%;
            justify-content: center;
            
        }
        .g4, .g3, .g2, .invoice-pair { grid-template-columns: 1fr; }
        .card,
        .invoice-card {
            padding: 16px;
        }
        .invoice-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }
        .invoice-info-val,
        .stat-num {
            word-break: break-word;
        }
        .dt {
            min-width: 640px;
        }
        .line-chart-head {
            flex-direction: column;
        }
        .line-chart-total {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="db">


    {{-- ── Header ── --}}
    <div class="welcome-card">
        <h2>Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
        <p>Anda login sebagai Owner. Pantau performa dan laporan keuangan hotel Anda.</p>
        <div class="welcome-date">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ now()->format('d M Y') }}
        </div>
    </div>

     <div class="db-header-actions">
            <form method="GET" style="display:inline-flex;gap:8px;align-items:center;">
                <label style=" font-size: 0.9rem; color: #475569;">Bulan:
                    <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" style="padding: 0.4rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem;">
                </label>
                <button style="background: #475569" class="btn-primary" type="submit">Filter</button>
            </form>
        </div>

    {{-- ── Row 1: 4 Stat Cards ── --}}
    <div class="g4">

        {{-- Orders --}}
        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Total Pesanan</span>
                <div class="stat-icon" style="background:#F0F4FF;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#4F6EF7" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <path d="M9 9h6M9 12h6M9 15h4"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $totalOrders }}</div>
            <div class="stat-footer">
                <span class="tag tag-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
                    {{ $totalCompleted }} selesai
                </span>
                <span class="stat-since">{{ $totalPending }} pending</span>
            </div>
        </div>

        {{-- Approved / Completed --}}
        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Selesai</span>
                <div class="stat-icon" style="background:#F0FDF4;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $totalCompleted }}</div>
            <div class="stat-footer">
                <span class="tag tag-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
                    {{ $bookingCompleted }} booking
                </span>
                <span class="stat-since">{{ $restaurantCompleted }} resto</span>
            </div>
        </div>

        {{-- Room Status --}}
        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Total Kamar</span>
                <div class="stat-icon" style="background:#FFF7ED;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2">
                        <rect x="3" y="10" width="18" height="11" rx="2"/>
                        <path d="M3 10V7a2 2 0 012-2h14a2 2 0 012 2v3"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ number_format($totalRooms) }}</div>
            <div class="stat-footer">
                <span class="tag tag-blue">{{ $availableRooms }} tersedia</span>
                <span class="stat-since">{{ $occupiedRooms }} terisi</span>
            </div>
        </div>

        {{-- Revenue --}}
        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Revenue</span>
                <div class="stat-icon" style="background:#F5F3FF;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#A855F7" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num md">Rp {{ number_format($totalRevenue/1000, 0, ',', '.') }}K</div>
            <div class="stat-footer">
                @if($totalRevenue > 0)
                    <span class="tag tag-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
                        Rp {{ number_format($totalRevenue/1000, 0, ',', '.') }}K {{ $selectedMonthLabel }}
                    </span>
                @else
                    <span class="tag tag-gray">Belum ada revenue {{ $selectedMonthLabel }}</span>
                @endif
            </div>
        </div>

    </div>

    {{-- ── Row 2: Month total + Occupancy ── --}}
    <div class="g4" style="margin-top:0;">

        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Bulan Terpilih</span>
                <div class="stat-icon" style="background:#EFF6FF;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $selectedMonthOrders }}</div>
            <div class="stat-footer">
                <span class="tag tag-amber">Pesanan {{ $selectedMonthLabel }}</span>
            </div>
        </div>

        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Okupansi</span>
                <div class="stat-icon" style="background:#FFF0F3;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#F43F5E" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $occupancyRate }}%</div>
            <div class="stat-footer">
                @if($occupancyRate >= 70)
                    <span class="tag tag-red">Tinggi</span>
                @elseif($occupancyRate >= 40)
                    <span class="tag tag-amber">Sedang</span>
                @else
                    <span class="tag tag-green">Rendah</span>
                @endif
                <span class="stat-since">{{ $maintenanceRooms }} maintenance</span>
            </div>
        </div>

        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Menu Restoran</span>
                <div class="stat-icon" style="background:#F0FDF4;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2">
                        <path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                        <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $totalMenus }}</div>
            <div class="stat-footer">
                <span class="tag tag-green">{{ $activeMenus }} aktif</span>
            </div>
        </div>

        <div class="card">
            <div class="stat-head">
                <span class="stat-label">Tipe Kamar</span>
                <div class="stat-icon" style="background:#F5F3FF;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#A855F7" stroke-width="2">
                        <circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.41 1.41M6.34 17.66l-1.41 1.41M2 12h2M20 12h2M17.66 17.66l1.41 1.41M4.93 4.93l1.41 1.41M12 2v2M12 20v2"/>
                    </svg>
                </div>
            </div>
            <div class="stat-num">{{ $roomTypes }}</div>
            <div class="stat-footer">
                <span class="tag tag-purple">Kategori</span>
            </div>
        </div>

    </div>

    {{-- ── Row 3: Invoice-style Summary Cards ── --}}
    <div class="invoice-pair">
        {{-- Total Revenue (Restaurant + Booking) --}}
        <div class="invoice-card">
            <div>
                <div class="invoice-info-label">Total Revenue</div>
                <div class="invoice-info-val">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="invoice-info-sub">{{ $selectedMonthLabel }}</div>
            </div>
            <div class="ring-outer">
                <canvas id="ringPaid" width="60" height="60"></canvas>
                <div class="ring-pct" id="ringPaidPct">—</div>
                <div class="ring-badge" id="ringPaidBadge">+0%</div>
            </div>
        </div>

        {{-- Funds Received / Total Orders --}}
        <div class="invoice-card">
            <div>
                <div class="invoice-info-label">Total Pesanan Diterima</div>
                <div class="invoice-info-val">{{ number_format($totalCompleted) }}</div>
                <div class="invoice-info-sub">Pesanan selesai</div>
            </div>
            <div class="ring-outer">
                <canvas id="ringReceived" width="60" height="60"></canvas>
                <div class="ring-pct" id="ringReceivedPct">—</div>
                <div class="ring-badge amber" id="ringReceivedBadge">+0%</div>
            </div>
        </div>
    </div>

    {{-- ── Row 4: Bar Chart + Doughnut ── --}}
    <div class="g-main">

        {{-- Bar Chart: Room Status by month-like view --}}
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">Statistik Pesanan</div>
                    <div class="card-hint" style="margin-top:2px;">Distribusi status pesanan & kamar</div>
                </div>
            </div>
            <div class="chart-wrap" style="height:180px;">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        {{-- Right column: Doughnut + Progress --}}
        <div style="display:flex;flex-direction:column;gap:14px;">

            {{-- Doughnut --}}
            <div class="card">
                <div class="card-head">
                    <div class="card-title">Aktivitas Keseluruhan</div>
                </div>
                <div style="display:flex;align-items:center;gap:18px;">
                    <div style="position:relative;width:100px;height:100px;flex-shrink:0;">
                        <canvas id="donutChart"></canvas>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                            <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:18px;font-weight:800;color:var(--text-dark);">{{ $totalOrders }}</div>
                            <div style="font-size:9px;color:var(--text-soft);margin-top:1px;">total</div>
                        </div>
                    </div>
                    <div style="flex:1;">
                        <div class="prog-row">
                            <div class="prog-item">
                                <div class="prog-label">
                                    <span>Selesai</span>
                                    <span>{{ $totalCompleted }}</span>
                                </div>
                                <div class="prog-track">
                                    <div class="prog-fill" style="width:{{ $totalOrders > 0 ? round($totalCompleted/$totalOrders*100) : 0 }}%;background:#22C55E;"></div>
                                </div>
                            </div>
                            <div class="prog-item">
                                <div class="prog-label">
                                    <span>Pending</span>
                                    <span>{{ $totalPending }}</span>
                                </div>
                                <div class="prog-track">
                                    <div class="prog-fill" style="width:{{ $totalOrders > 0 ? round($totalPending/$totalOrders*100) : 0 }}%;background:#F59E0B;"></div>
                                </div>
                            </div>
                            <div class="prog-item">
                                <div class="prog-label">
                                    <span>Kamar Terisi</span>
                                    <span>{{ $occupancyRate }}%</span>
                                </div>
                                <div class="prog-track">
                                    <div class="prog-fill" style="width:{{ $occupancyRate }}%;background:#4F6EF7;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Room breakdown --}}
            <div class="card">
                <div class="card-head">
                    <div class="card-title">Status Kamar</div>
                    <span class="tag tag-gray">{{ $totalRooms }} total</span>
                </div>
                <div class="prog-row">
                    <div class="prog-item">
                        <div class="prog-label">
                            <span>Tersedia</span>
                            <span style="color:#22C55E;">{{ $availableRooms }}</span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill" style="width:{{ $totalRooms > 0 ? round($availableRooms/$totalRooms*100) : 0 }}%;background:#22C55E;"></div>
                        </div>
                    </div>
                    <div class="prog-item">
                        <div class="prog-label">
                            <span>Terisi</span>
                            <span style="color:#3B82F6;">{{ $occupiedRooms }}</span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill" style="width:{{ $totalRooms > 0 ? round($occupiedRooms/$totalRooms*100) : 0 }}%;background:#3B82F6;"></div>
                        </div>
                    </div>
                    <div class="prog-item">
                        <div class="prog-label">
                            <span>Maintenance</span>
                            <span style="color:#EF4444;">{{ $maintenanceRooms }}</span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill" style="width:{{ $totalRooms > 0 ? round($maintenanceRooms/$totalRooms*100) : 0 }}%;background:#EF4444;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Row 5: Recent Bookings Table ── --}}
    <div class="card line-chart-card">
        <div class="line-chart-head">
            <div>
                <div class="line-chart-title">Keuntungan Per Bulan</div>
                <div class="line-chart-sub">Transaksi selesai dan pembayaran completed pada tahun {{ $selectedYear }}</div>
            </div>
            <div class="line-chart-total">
                <span>Total tahun {{ $selectedYear }}</span>
                <strong>Rp {{ number_format(array_sum($monthlyProfitData), 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="chart-wrap" style="height:260px;">
            <canvas id="profitLineChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div class="card-title">Pesanan Terbaru {{ $selectedMonthLabel }}</div>
            <div style="display:flex;gap:8px;align-items:center;">
                <a href="{{ route('reports.transactions') }}" style="font-size:12px;color:var(--accent);text-decoration:none;font-weight:500;">Lihat Semua →</a>
            </div>
        </div>
        <div class="dt-wrap">
        <table class="dt">
            <thead>
                <tr>
                    <th style="text-align:left;">Tamu</th>
                    <th>Kamar</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $i => $booking)
                @php
                    $avatarColors = ['', 'g', 'o', 'r', 'b'];
                    $ac = $avatarColors[$i % 5];
                    $initial = strtoupper(substr($booking->guest->name ?? '?', 0, 1));
                @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="avatar {{ $ac }}">{{ $initial }}</div>
                            <div>
                                <div style="font-weight:600;color:var(--text-dark);font-size:13px;">{{ $booking->guest->name ?? '—' }}</div>
                                <div style="font-size:11px;color:var(--text-soft);">{{ $booking->guest->email ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="text-align:left;">
                        <span style="font-size:12.5px;color:var(--text-mid);">{{ $booking->room->type->name ?? '—' }} #{{ $booking->room->room_number ?? '—' }}</span>
                    </td>
                    <td style="text-align:left;">
                        <span style="font-size:12px;color:var(--text-mid);">{{ $booking->check_in->format('d M') }} - {{ $booking->check_out->format('d M') }}</span>
                    </td>
                    <td style="text-align:left;">
                        @if($booking->status === 'pending')
                            <span class="pill pill-amber">Pending</span>
                        @elseif($booking->status === 'confirmed')
                            <span class="pill pill-green">Confirmed</span>
                        @elseif($booking->status === 'checked_in')
                            <span class="pill pill-blue">Check-in</span>
                        @elseif($booking->status === 'checked_out')
                            <span class="pill pill-gray">Check-out</span>
                        @else
                            <span class="pill pill-red">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight:600;font-size:13px;">Rp {{ number_format($booking->total_price ?? 0) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:28px 0;color:var(--text-soft);">Belum ada data pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Defaults ──
    Chart.defaults.font.family = 'Figtree';
    Chart.defaults.color = '#9CA3AF';

    // ── Bar Chart ──
    new Chart(document.getElementById('barChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Booking Kamar', 'Pesanan Resto', 'Selesai', 'Pending', 'Maintenance'],
            datasets: [{
                data: [{{ $totalBookings }}, {{ $restaurantOrders }}, {{ $totalCompleted }}, {{ $totalPending }}, {{ $maintenanceRooms }}],
                backgroundColor: ['#4F6EF7', '#A855F7', '#22C55E', '#F59E0B', '#EF4444'],
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 36
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    padding: 10,
                    titleFont: { size: 12 },
                    bodyFont: { size: 12 },
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' item'
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#9CA3AF' },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F3F4F8', lineWidth: 1 },
                    ticks: { font: { size: 11 }, color: '#9CA3AF', stepSize: 1 },
                    border: { display: false }
                }
            }
        }
    });

    // ── Doughnut Chart ──
    new Chart(document.getElementById('donutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Selesai', 'Pending', 'Lainnya'],
            datasets: [{
                data: [{{ $totalCompleted }}, {{ $totalPending }}, {{ max(0, $totalOrders - $totalCompleted - $totalPending) }}],
                backgroundColor: ['#22C55E', '#F59E0B', '#E5E7EB'],
                borderWidth: 0,
                cutout: '72%',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed }
                }
            }
        }
    });

    // ── Ring: Paid (revenue completion) ──
    // Monthly profit line chart
    const profitLineCanvas = document.getElementById('profitLineChart');
    if (profitLineCanvas) {
        const profitContext = profitLineCanvas.getContext('2d');
        const profitGradient = profitContext.createLinearGradient(0, 0, 0, 260);
        profitGradient.addColorStop(0, 'rgba(79, 110, 247, 0.22)');
        profitGradient.addColorStop(1, 'rgba(79, 110, 247, 0.02)');

        new Chart(profitContext, {
            type: 'line',
            data: {
                labels: @json($monthlyProfitLabels),
                datasets: [{
                    data: @json($monthlyProfitData),
                    borderColor: '#4F6EF7',
                    backgroundColor: profitGradient,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#4F6EF7',
                    pointBorderWidth: 2,
                    fill: true,
                    tension: 0.38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 10,
                        titleFont: { size: 12 },
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: ctx => ' Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#9CA3AF' },
                        border: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F3F4F8', lineWidth: 1 },
                        ticks: {
                            font: { size: 11 },
                            color: '#9CA3AF',
                            callback: value => 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact',
                                maximumFractionDigits: 1
                            }).format(value)
                        },
                        border: { display: false }
                    }
                }
            }
        });
    }

    function drawRing(canvasId, pct, color, badgeId, pctId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const cx = 30, cy = 30, r = 22, lw = 5;
        const start = -Math.PI / 2;
        const end = start + (pct / 100) * 2 * Math.PI;

        ctx.clearRect(0, 0, 60, 60);
        ctx.beginPath();
        ctx.arc(cx, cy, r, 0, 2 * Math.PI);
        ctx.strokeStyle = '#F3F4F6';
        ctx.lineWidth = lw;
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(cx, cy, r, start, end);
        ctx.strokeStyle = color;
        ctx.lineWidth = lw;
        ctx.lineCap = 'round';
        ctx.stroke();

        document.getElementById(pctId).textContent = pct + '%';
        document.getElementById(badgeId).textContent = '+' + pct + '%';
    }

    const totalPossibleRevenue = {{ max(1, $totalRooms * 500000) }};
    const revPct = Math.min(100, Math.round({{ $totalRevenue }} / totalPossibleRevenue * 100));
    const orderPct = {{ $totalOrders > 0 ? round($totalCompleted / $totalOrders * 100) : 0 }};

    drawRing('ringPaid', revPct, '#22C55E', 'ringPaidBadge', 'ringPaidPct');
    drawRing('ringReceived', orderPct, '#4F6EF7', 'ringReceivedBadge', 'ringReceivedPct');
});
</script>
@endpush
