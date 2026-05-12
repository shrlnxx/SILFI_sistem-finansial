<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Pembayaran #{{ $payment->id }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 11px;
            /* Slightly smaller base font */
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.2;
        }

        .receipt-wrapper {
            max-width: 400px;
            margin: 30px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .receipt-header {
            padding: 15px 15px 10px;
            text-align: center;
            border-bottom: 2px solid #f1f5f9;
        }

        .logo {
            width: 50px;
            height: auto;
            margin-bottom: 10px;
        }

        .receipt-header h2 {
            font-size: 13px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .receipt-header p {
            font-size: 10px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .nota-title {
            display: inline-block;
            padding: 4px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .receipt-body {
            padding: 15px 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 4px;
            margin-bottom: 12px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            padding: 2px 0;
        }

        .receipt-row .label {
            color: #94a3b8;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .receipt-row .value {
            font-weight: 700;
            color: #334155;
            text-align: right;
        }

        .divider {
            border: none;
            border-top: 1px dashed #e2e8f0;
            margin: 10px 0;
        }

        .section-title {
            font-weight: 800;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f1f5f9;
        }

        .item-list {
            margin-bottom: 12px;
        }

        .item-row {
            padding: 4px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f8fafc;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 11px;
            margin-bottom: 0px;
        }

        .item-nominal {
            font-weight: 800;
            color: #475569;
            font-size: 11px;
        }

        .total-container {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            margin-top: 5px;
        }

        .total-label {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .total-amount {
            font-size: 22px;
            font-weight: 900;
            color: #10b981;
            letter-spacing: -0.5px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .badge-cash {
            background: #ecfdf5;
            color: #059669;
        }

        .badge-transfer {
            background: #eff6ff;
            color: #2563eb;
        }

        .receipt-footer {
            padding: 24px;
            background: #f8fafc;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .footer-text {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .footer-brand {
            font-size: 10px;
            font-weight: 800;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .no-print {
            margin: 20px auto;
            max-width: 400px;
            display: flex;
            gap: 12px;
            padding: 0 10px;
        }

        .btn {
            flex: 1;
            height: 48px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-print {
            background: #1e293b;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-print:hover {
            background: #0f172a;
            transform: translateY(-1px);
        }

        .btn-back {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-back:hover {
            background: #f8fafc;
            color: #475569;
        }

        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .receipt-wrapper {
                box-shadow: none !important;
                margin: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">
            <svg style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Nota
        </button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-back">
            <svg style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="receipt-wrapper">
        <div class="receipt-header">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo">
            <h2>PPS SHIROTHUL FUQOHA' SEPANJANG</h2>
            <p>Sistem Informasi Layanan Finansial dan Infaq</p>
            <div class="nota-title">NOTA PEMBAYARAN</div>
        </div>

        <div class="receipt-body">
            <div class="info-grid">
                <div class="receipt-row">
                    <span class="label">ID Transaksi</span>
                    <span class="value">#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">Waktu</span>
                    <span class="value">{{ \Carbon\Carbon::parse($payment->tanggal)->format('d/m/Y') }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">Petugas</span>
                    <span class="value">{{ $payment->user->name ?? '-' }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">Metode</span>
                    <span class="value">
                        <span class="badge {{ $payment->metode_bayar === 'CASH' ? 'badge-cash' : 'badge-transfer' }}">
                            {{ $payment->metode_bayar }}
                        </span>
                    </span>
                </div>
            </div>

            <div class="section-title">Data Santri</div>

            <div class="info-grid" style="margin-bottom: 10px;">
                <div class="receipt-row">
                    <span class="label">Nama</span>
                    <span class="value">{{ $payment->santri->nama }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">NIS</span>
                    <span class="value">{{ $payment->santri->nis }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">Kamar</span>
                    <span class="value">{{ $payment->santri->kamar ?? '-' }}</span>
                </div>
                <div class="receipt-row">
                    <span class="label">Kategori</span>
                    <span class="value">{{ $payment->santri->kategori_piutang ?? '-' }}</span>
                </div>
            </div>

            <div class="divider"></div>

            <div class="section-title">Rincian Pembayaran</div>

            <div class="item-list">
                @foreach($payment->items as $item)
                    <div class="item-row">
                        <div class="item-info">
                            <div class="item-name">{{ $item->nama_item }}</div>
                        </div>
                        <div class="item-nominal">Rp{{ number_format($item->nominal, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="total-container">
                <div class="total-label">Total Pembayaran</div>
                <div class="total-amount">Rp{{ number_format($payment->nominal, 0, ',', '.') }}</div>
            </div>

            @if($payment->keterangan)
                <div
                    style="margin-top: 20px; padding: 12px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px;">
                    <span
                        style="font-size: 10px; font-weight: 800; color: #b45309; text-transform: uppercase; display: block; margin-bottom: 4px;">Catatan:</span>
                    <p style="font-size: 11px; color: #92400e; font-weight: 600;">{{ $payment->keterangan }}</p>
                </div>
            @endif
        </div>

        <div class="receipt-footer">
            <p class="footer-text">Terima Kasih Telah Melakukan Pembayaran. Simpan Nota Ini Sebagai Bukti Pembayaran
                Yang Sah!</p>
        </div>
    </div>

</body>

</html>