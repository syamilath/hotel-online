@extends('layouts.admin-panel')

@section('page-title', 'Laporan Keuangan')

@push('styles')
<style>
    /* ============================================================
       POSISI & LAYOUT (DIPERBAIKI)
     
     
       ============================================================ */
    
    /* Memastikan Header dan Tombol Sejajar Horizontal */


   
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 1.75rem; 
        flex-wrap: wrap; 
        gap: 1rem;
    }

    /* Mengatur Kelompok Tombol agar Berbaris ke Samping */
    .header-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
    }

    /* Memastikan Form Filter Sejajar Horizontal (Tidak Bertumpuk) */
    .filter-form { 
        display: flex; 
        align-items: center; 
        gap: 1.5rem; 
        flex-wrap: wrap; 
        margin-bottom: 2rem; 
        background: #fff;
        padding: 10px;
        border-radius: 8px;
    }
    .filter-group { display: flex; align-items: center; gap: 0.5rem; }

    /* Mengatur Summary Box agar Membentuk Baris (Grid) yang Rapi */
    .summary-boxes { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
        gap: 1.25rem; 
        margin-bottom: 1.5rem; 
    }

    @media print {
        @page {
       margin: 10mm;
       margin-top: -30mm;
        }
        html,
        body {
            width: 100% !important;
            height: 100% !important;
            
        }
        .no-print {
            display: none !important;
        }
        body * {
            visibility: hidden !important;
        }
        .print-only,
        .print-only * {
            visibility: visible !important;
        }
        .print-only {
            display: block !important;
            position: relative !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #000 !important;
        }
        .print-only table,
        .print-only th,
        .print-only td,
        .print-only div,
        .print-only span,
        .print-only p,
        .print-only h1,
        .print-only h2,
        .print-only h3,
        .print-only h4 {
            box-shadow: none !important;
            background: transparent !important;
        }
        .print-only img {
            box-shadow: none !important;
            background: transparent !important;
            max-width: 100% !important;
            height: auto !important;
        }
    }

    /* ============================================================
       DESIGN ORIGINAL (TIDAK DIUBAH)
       ============================================================ */
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .btn-print {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.6rem 1.2rem;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        text-decoration: none;
    }
    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: .85rem 1rem; text-align: left; border-bottom: 1px solid #f1f3f5; }
    .badge { padding: .25rem .65rem; border-radius: 12px; font-size: .75rem; font-weight: 600; display: inline-block; }
    .status-pending { background: #fde68a; color: #92400e; }
    .status-paid { background: #bbf7d0; color: #065f46; }

    .summary-box { background: #fff; border: 1px solid #eef0f6; border-radius: 16px; padding: 1.25rem; box-shadow: 0 1px 8px rgba(0,0,0,.04); }
    .summary-box h4 { font-size: 0.82rem; color: #94a3b8; margin: 0; }
    .summary-box p { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin: 0.3rem 0; }
    .card-badge { display: inline-flex; padding: 0.28rem 0.7rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .badge-green { background: #dcfce7; color: #16a34a; }
    .badge-blue { background: #dbeafe; color: #1d4ed8; }
    .badge { padding: .25rem .6rem; border-radius: 12px; font-size: .75rem; font-weight: 600; }
    .badge-primary { background: #dbeafe; color: #1d4ed8; }
    .badge-info { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fde68a; color: #92400e; }
    .status-confirmed { background: #bbf7d0; color: #065f46; }
    .status-ordered { background: #bfdbfe; color: #1e3a8a; }
    .status-paid { background: #bbf7d0; color: #065f46; }
    .status-checked_in { background: #dbeafe; color: #1e40af; }   /* Biru Muda */
    .status-checked_out { background: #e2e8f0; color: #475569; }  /* Abu-abu */
    .status-cancelled { background: #fee2e2; color: #991b1b; }    /* Merah Muda */


    @media print { .no-print { display: none !important; } .print-only { display: block !important; } }
    .print-only { display: none; }
</style>
@endpush

@section('content')

    <!-- KOP SURAT & LAPORAN PRINT ONLY -->
    <div class="print-only">
        <!-- 1. Kop Surat -->
        <div style="display: flex; align-items: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="width: 100px;">
                <img src="{{ asset('img/logo3.png') }}" style="width: 100%; height: auto;">
            </div>
            <div style="flex-grow: 1; text-align: center; transform: translateX(-50px);">
                <h1 style="margin: 0; font-size: 20pt; font-weight: bold; text-transform: uppercase;">PT Essence Hotel</h1>
                <h2 style="margin: 0; font-size: 14pt; font-weight: bold;">Jakarta Selatan - Indonesia</h2>
                <p style="margin: 5px 0 0; font-size: 10pt; font-style: italic;">Jl. Sudirman No. 88, Jakarta Pusat 10220 | Telp: (021) 1234567</p>
            </div>
        </div>
        <div style="border-bottom: 1px solid #000; margin-bottom: 20px;"></div>

        <!-- 2. Judul Laporan -->
        <div style="text-align: center; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 16pt; text-decoration: underline; font-weight: bold; text-transform: uppercase;">
                LAPORAN TRANSAKSI KEUANGAN
            </h3>
            <p style="margin: 5px 0; font-size: 11pt;">
                Periode: {{ request('date_from') ? \Carbon\Carbon::parse(request('date_from'))->format('d M Y') : 'Semua' }}
                s/d
                {{ request('date_to') ? \Carbon\Carbon::parse(request('date_to'))->format('d M Y') : 'Semua' }}
            </p>
        </div>

        <!-- 3. Tabel Ringkasan (Summary) Untuk Arsip -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11pt;">
            <tr style="background: #f1f5f9; font-weight: bold;">
                <td colspan="2" style="border: 1px solid #000; padding: 8px; text-align: center;">RINGKASAN EKSEKUTIF</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 8px; width: 60%;">Total Pemasukan (Revenue)</td>
                <td style="border: 1px solid #000; padding: 8px; text-align: right; font-weight: bold;">Rp {{ number_format($summary['display_total_revenue'], 0, ',', '.') }}</td>
            </tr>
            @if($summary['print_type'] === 'booking')
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Total Transaksi Kamar</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['display_total_transactions'] }} Pesanan</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Tipe Kamar Terbanyak</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['popular_room_type']['name'] ?? '-' }} ({{ $summary['popular_room_type']['count'] ?? 0 }} pesanan)</td>
                </tr>
            @elseif($summary['print_type'] === 'restaurant')
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Total Transaksi Restoran</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['display_total_transactions'] }} Pesanan</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Menu Terlaris</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['popular_menu']['name'] ?? '-' }} ({{ $summary['popular_menu']['order_count'] ?? 0 }} transaksi)</td>
                </tr>
            @else
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Total Transaksi Kamar</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['total_booking'] }} Pesanan</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Total Transaksi Restoran</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['total_restaurant'] }} Pesanan</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Menu Terlaris</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['popular_menu']['name'] ?? '-' }} ({{ $summary['popular_menu']['order_count'] ?? 0 }} transaksi)</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Tipe Kamar Terbanyak</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: right;">{{ $summary['popular_room_type']['name'] ?? '-' }} ({{ $summary['popular_room_type']['count'] ?? 0 }} pesanan)</td>
                </tr>
            @endif
        </table>

        <!-- 4. Tabel Detail Transaksi -->
        <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="background: #eee;">
                    <th style="border: 1px solid #000; padding: 6px;">No</th>
                    <th style="border: 1px solid #000; padding: 6px;">Tipe</th>
                    <th style="border: 1px solid #000; padding: 6px;">Pelanggan</th>
                    <th style="border: 1px solid #000; padding: 6px;">Item</th>
                    <th style="border: 1px solid #000; padding: 6px;">Metode</th>
                    <th style="border: 1px solid #000; padding: 6px;">Total</th>
                    <th style="border: 1px solid #000; padding: 6px;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($displayTransactions as $tx)
                <tr>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $loop->iteration }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $tx->source == 'booking' ? 'Kamar' : 'Resto' }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $tx->customer_name }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $tx->item }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $tx->payment_method }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">{{ number_format($tx->amount, 0, ',', '.') }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $tx->date->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- 5. Tanda Tangan -->
        <div style="margin-top: 40px; display: flex; justify-content: flex-end;">
            <div style="text-align: center; width: 200px;">
                <p style="margin-bottom: 60px;">Dicetak pada: {{ now()->format('d M Y') }}<br>Manager Keuangan,</p>
                <p><b>( ____________________ )</b></p>
            </div>
        </div>
    </div>

    <!-- HEADER & TOMBOL AKSI -->
    <div class="page-header no-print">
       <div class="no-print"> {{-- Tambahkan class no-print di sini --}}
    <h2 style="font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; margin: 0;">
        Laporan Keuangan
    </h2>
    <p style="margin: 5px 0 0; color: #64748b; font-size: 14px;">
        Mode: <strong>{{ request('print_type') == 'booking' ? 'Kamar' : (request('print_type') == 'restaurant' ? 'Restoran' : 'Semua') }}</strong>
    </p>
</div>
        <div class="header-actions">
            <a href="{{ route('reports.transactions', array_merge(request()->query(), ['print_type' => 'all'])) }}" class="btn-print" style="background:#475569;">Semua</a>
            <a href="{{ route('reports.transactions', array_merge(request()->query(), ['print_type' => 'booking'])) }}" class="btn-print" style="background:#2563eb;">Kamar</a>
            <a href="{{ route('reports.transactions', array_merge(request()->query(), ['print_type' => 'restaurant'])) }}" class="btn-print" style="background:#16a34a;">Restoran</a>
            <button onclick="window.print()" class="btn-print" style="background:#1e293b;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                Cetak Laporan
            </button>
        </div>
    </div>

    <!-- FORM FILTER (SEJAJAR HORIZONTAL) -->
    <form class="filter-form no-print" method="GET" action="{{ route('reports.transactions') }}">
        <div class="filter-group">
            <label style="font-size: 0.9rem; color: #475569; font-weight: 600;">Dari:</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" style="padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div class="filter-group">
            <label style="font-size: 0.9rem; color: #475569; font-weight: 600;">Sampai:</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" style="padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <button type="submit" style="background: #475569; color: #fff; padding: 0.6rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Filter</button>
    </form>

    <!-- RINGKASAN (GRID RAPI) -->
    <div class="summary-boxes no-print">
        <div class="summary-box">
            <h4>Total Transaksi</h4>
            <p>{{ $summary['display_total_transactions'] }}</p>
            <span class="card-badge badge-blue">● Aktif</span>
        </div>
        <div class="summary-box">
            <h4>Revenue</h4>
            <p>Rp {{ number_format($summary['display_total_revenue']/1000, 0, ',', '.') }}K</p>
            <span class="card-badge badge-green">↑ Total</span>
        </div>
        @if($summary['print_type'] !== 'booking')
            <div class="summary-box">
                <h4>Restoran Terlaris</h4>
                <p style="font-size: 1.2rem;">{{ Str::limit($summary['popular_menu']['name'] ?? '-', 15) }}</p>
                <span class="card-badge badge-green">{{ $summary['popular_menu']['order_count'] ?? 0 }} transaksi</span>
            </div>
        @endif
        @if($summary['print_type'] !== 'restaurant')
            <div class="summary-box">
                <h4>Kamar Terlaris</h4>
                <p style="font-size: 1.2rem;">{{ $summary['popular_room_type']['name'] ?? '-' }}</p>
                <span class="card-badge badge-blue">{{ $summary['popular_room_type']['count'] ?? 0 }} pesanan</span>
            </div>
        @endif
    </div>

    <!-- TABEL DATA -->
    <div class="table-card no-print">
        <table>
            <thead style="background: #f8f9fc;">
                <tr>
                    <th>No.</th>
                    <th>Tipe</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Status</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($displayTransactions as $tx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge {{ $tx->source == 'booking' ? 'badge-blue' : 'badge-green' }}">
                        {{ $tx->source == 'booking' ? 'Kamar' : 'Resto' }}
                    </span></td>
                    <td>{{ $tx->customer_name }}</td>
                    <td>{{ Str::limit($tx->item, 20) }}</td>
                    <td><span class="badge status-{{ $tx->status }}">{{ ucfirst($tx->status) }}</span></td>
                    <td>Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
                    <td>{{ $tx->date->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection