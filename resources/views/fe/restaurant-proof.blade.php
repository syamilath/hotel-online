{{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pemesanan Restoran</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f3f4f6; color: #111827; }
        .page { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.25rem; }
        .page-header h2 { margin: 0; font-size: 18px; font-weight: 700; }
        .page-header p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 8px; padding: 0.6rem 1.1rem;
            background: #475569; color: #fff; border: none; border-radius: 10px; font-size: 0.9rem;
            font-weight: 600; cursor: pointer;
        }
        .card {
            background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.05);
            overflow: hidden; border: 1px solid #e5e7eb;
        }
        .card-body { padding: 24px; }
        .summary-boxes { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 1rem; }
        .summary-box {
            background: #fff; border: 1px solid #eef0f6; border-radius: 16px; padding: 1.1rem 1.2rem;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
        }
        .summary-box h4 { font-size: 0.8rem; color: #94a3b8; font-weight: 600; margin: 0 0 .25rem; }
        .summary-box p { font-size: 1.35rem; font-weight: 800; color: #1e293b; margin: 0; line-height: 1.1; }
        .order-item {
            display: flex; justify-content: space-between; gap: 14px; padding: 12px 0; border-bottom: 1px solid #eef2f7;
        }
        .item-name { font-size: 14px; font-weight: 700; }
        .item-meta { color: #64748b; font-size: 13px; margin-top: 4px; }
        .item-total { font-size: 14px; font-weight: 800; white-space: nowrap; }
        .info-grid { display: grid; gap: 12px; grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 1rem; }
        .info-item { padding: 12px 14px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fafafa; }
        .info-item .label { font-size: 12px; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: .06em; }
        .info-item .value { font-size: 14px; font-weight: 700; color: #111827; }
        .note {
            margin-top: 14px; padding: 14px 16px; border-left: 4px solid #253b45; background: #eef4f7;
            border-radius: 10px; color: #334155; line-height: 1.6;
        }
        .print-only { display: none; }

        @media print {
            @page { size: A4; margin: 1.5cm; }
            html, body { margin: 0; padding: 0; background: #fff; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            .page { max-width: none; padding: 0; }
            .card { border: none; box-shadow: none; border-radius: 0; }
            .print-summary-table, .print-detail-table { width: 100%; border-collapse: collapse; }
            .print-summary-table td, .print-detail-table td { border: 1px solid #000; padding: 9px 11px; font-size: 11pt; vertical-align: top; }
            .print-summary-table .section-head td, .print-detail-table .section-head td {
                background: #e8eef7 !important; font-weight: 700; text-align: center;
            }
            .kop-surat { display: flex; align-items: center; border-bottom: 3px solid #000; padding-bottom: 5px; margin-bottom: 2px; }
            .kop-surat-border-bottom { border-bottom: 1px solid #000; margin-bottom: 18px; }
            .logo-area { width: 96px; }
            .logo-area img { width: 78px; height: auto; }
            .instansi-area { flex: 1; text-align: center; transform: translateX(-46px); }
            .instansi-area h1, .instansi-area h2, .instansi-area p { margin: 0; line-height: 1.25; }
            .instansi-area h1 { font-size: 18pt; font-weight: 700; }
            .instansi-area h2 { font-size: 13pt; font-weight: 700; }
            .instansi-area p { font-size: 10pt; font-style: italic; margin-top: 2px; }
            .report-title { text-align: center; margin: 10px 0 16px; text-decoration: underline; font-size: 13pt; font-weight: 700; }
            .print-subtitle { font-size: 10pt; margin-bottom: 12px; }
            .print-note { margin-top: 14px; font-size: 10pt; color: #374151; line-height: 1.6; }
        }

        @media (max-width: 720px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .info-grid { grid-template-columns: 1fr; }
            .order-item { flex-direction: column; }
            .item-total { white-space: normal; }
        }
    </style>
</head>
<body>
    <div class="page no-print">
        <div class="page-header">
            <div>
                <h2>Bukti Pemesanan Restoran</h2>
                <p>Halaman ini bisa langsung dicetak dari browser.</p>
            </div>
            <button class="btn-print" type="button" onclick="window.print()">Cetak Bukti</button>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="summary-boxes">
                    <div class="summary-box">
                        <h4>Kode Order</h4>
                        <p>#{{ $order->id }}</p>
                    </div>
                    <div class="summary-box">
                        <h4>Nama Pemesan</h4>
                        <p style="font-size: 1.1rem;">{{ $order->user->name ?? '-' }}</p>
                    </div>
                    <div class="summary-box">
                        <h4>Status</h4>
                        <p style="font-size: 1.1rem;">{{ ucfirst($order->status) }}</p>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="label">Tanggal Order</div>
                        <div class="value">{{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Total</div>
                        <div class="value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Status Pembayaran</div>
                        <div class="value">{{ $order->payment?->payment_status ? ucfirst($order->payment->payment_status) : 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Tipe Pesanan</div>
                        <div class="value">Restoran</div>
                    </div>
                </div>

                <div class="note">
                    Tunjukkan bukti ini saat mengambil pesanan. Jika perlu, staf restoran dapat mencocokkan data order dari nomor di atas.
                </div>
            </div>
        </div>
    </div>

    <div class="print-only">
        <div class="kop-surat">
            <div class="logo-area">
                <img src="{{ asset('img/logo3.png') }}" alt="Logo">
            </div>
            <div class="instansi-area">
                <h1>PT Essence Hotel</h1>
                <h2>Jakarta Selatan - Indonesia</h2>
                <p>Jl. Sudirman No. 88, Jakarta Pusat 10220</p>
            </div>
        </div>
        <div class="kop-surat-border-bottom"></div>
        <div class="report-title">BUKTI PEMESANAN RESTORAN</div>
        <div class="print-subtitle">
            Nomor Order: <strong>#{{ $order->id }}</strong> |
            Nama Pemesan: <strong>{{ $order->user->name ?? '-' }}</strong> |
            Status: <strong>{{ ucfirst($order->status) }}</strong>
        </div>

        <table class="print-summary-table">
            <tr class="section-head">
                <td colspan="2">RINGKASAN PESANAN</td>
            </tr>
            <tr><td>Kode Order</td><td>#{{ $order->id }}</td></tr>
            <tr><td>Nama Pemesan</td><td>{{ $order->user->name ?? '-' }}</td></tr>
            <tr><td>Tanggal Order</td><td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
            <tr><td>Total Pembayaran</td><td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td></tr>
        </table>

        <table class="print-detail-table">
            <tr class="section-head">
                <td colspan="2">DETAIL PESANAN</td>
            </tr>
            @foreach($order->details as $detail)
                <tr>
                    <td style="width: 35%; font-weight: 700;">{{ $detail->menu->name }}</td>
                    <td>
                        {{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}<br>
                        Subtotal: Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td>Status Pembayaran</td>
                <td>{{ $order->payment?->payment_status ? ucfirst($order->payment->payment_status) : 'N/A' }}</td>
            </tr>
        </table>

        <div class="print-note">
            Tunjukkan bukti ini saat mengambil pesanan. Jika diperlukan, staf restoran dapat mencocokkan data order dari nomor di atas.
        </div>
    </div>
</body>
</html> --}}
