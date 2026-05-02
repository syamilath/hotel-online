<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pemesanan Hotel</title>
    <style>
        @page { size: A4; margin: 1.5cm; }

        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            color: #111827;
            font-size: 11pt;
            margin: 0;
            background: #fff;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #000;
            padding-bottom: 5px;
            margin-bottom: 2px;
        }

        .logo-area {
            width: 92px;
            flex: 0 0 92px;
        }

        .logo-mark {
            width: 72px;
            height: 72px;
            border: 2px solid #253b45;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: #253b45;
        }

        .instansi-area {
            flex: 1;
            text-align: center;
            transform: translateX(-46px);
        }

        .instansi-area h1,
        .instansi-area h2,
        .instansi-area p {
            margin: 0;
            line-height: 1.25;
        }

        .instansi-area h1 { font-size: 18pt; font-weight: 700; }
        .instansi-area h2 { font-size: 13pt; font-weight: 700; }
        .instansi-area p { font-size: 10pt; font-style: italic; margin-top: 2px; }

        .kop-surat-border-bottom {
            border-bottom: 1px solid #000;
            margin-bottom: 18px;
        }

        .report-title {
            text-align: center;
            margin: 10px 0 16px;
            text-decoration: underline;
            font-size: 13pt;
            font-weight: 700;
        }

        .sub-info {
            font-size: 10pt;
            color: #374151;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .print-summary-table {
            margin-bottom: 18px;
        }

        .print-summary-table td {
            padding: 9px 11px;
            border: 1px solid #000;
            font-size: 10.5pt;
        }

        .print-summary-table td:first-child {
            font-weight: 700;
            width: 58%;
        }

        .print-summary-table td:last-child {
            text-align: right;
            font-weight: 700;
        }

        .section-head td {
            background: #e8eef7;
            text-align: center;
            font-weight: 700;
            font-size: 11pt;
            padding: 10px;
        }

        .detail-table td {
            padding: 9px 11px;
            border: 1px solid #000;
            font-size: 10.5pt;
        }

        .detail-table td:first-child {
            width: 34%;
            font-weight: 700;
            background: #fafafa;
        }

        .footer-note {
            margin-top: 16px;
            font-size: 10pt;
            color: #374151;
            line-height: 1.6;
        }

        .print-date {
            margin-top: 14px;
            font-size: 10pt;
        }
    </style>
</head>
<body>
    @php
        $datePrinted = now()->format('d M Y');
    @endphp

    <div class="kop-surat">
        <div class="logo-area">
            <div class="logo-mark">HK</div>
        </div>
        <div class="instansi-area">
            <h1>Hotel Kita</h1>
            <h2>Jakarta Selatan - Indonesia</h2>
            <p>Jl. Sudirman No. 88, Jakarta Pusat 10220</p>
        </div>
    </div>
    <div class="kop-surat-border-bottom"></div>

    <div class="report-title">BUKTI PEMESANAN HOTEL</div>
    <div class="sub-info">
        Nomor Booking: <strong>#{{ $booking->id }}</strong> |
        Nama Tamu: <strong>{{ $booking->guest->name ?? '-' }}</strong> |
        Status: <strong>{{ ucfirst($booking->status) }}</strong>
    </div>

    <table class="print-summary-table">
        <tr class="section-head">
            <td colspan="2">RINGKASAN PEMESANAN</td>
        </tr>
        <tr>
            <td>Kode Booking</td>
            <td>#{{ $booking->id }}</td>
        </tr>
        <tr>
            <td>Nama Tamu</td>
            <td>{{ $booking->guest->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Pesan</td>
            <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td>Total Pembayaran</td>
            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="detail-table">
        <tr class="section-head">
            <td colspan="2">DETAIL BOOKING</td>
        </tr>
        <tr>
            <td>Kamar</td>
            <td>{{ $booking->room->room_number }} - {{ $booking->room->type->name ?? 'Standard' }}</td>
        </tr>
        <tr>
            <td>Check-in</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td>Check-out</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td>Jumlah Malam</td>
            <td>{{ $booking->nights }} malam</td>
        </tr>
        <tr>
            <td>Breakfast</td>
            <td>{{ $booking->include_breakfast ? 'Included (+Rp 80.000)' : 'Not included' }}</td>
        </tr>
        <tr>
            <td>Status Pembayaran</td>
            <td>{{ $booking->payment?->payment_status ? ucfirst($booking->payment->payment_status) : 'N/A' }}</td>
        </tr>
    </table>

    <div class="footer-note">
        Tunjukkan bukti ini saat check-in. Jika diperlukan, staf hotel dapat mencocokkan data booking dari nomor di atas.
    </div>
    <div class="print-date">Tanggal Cetak: {{ $datePrinted }}</div>
</body>
</html>
