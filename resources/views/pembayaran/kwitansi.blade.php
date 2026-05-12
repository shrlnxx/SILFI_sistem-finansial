<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi Pembayaran #{{ $payment->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #1a1a1a; }
        .page { width: 148mm; min-height: 105mm; margin: 0 auto; padding: 15mm; border: 2px solid #4f46e5; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 12px; }
        .logo-area h1 { font-size: 20px; font-weight: 900; color: #4f46e5; }
        .logo-area p { font-size: 10px; color: #64748b; }
        .kwitansi-no { font-size: 11px; text-align: right; color: #64748b; }
        .title { text-align: center; font-size: 14px; font-weight: bold; letter-spacing: 2px; margin-bottom: 12px; text-transform: uppercase; }
        table.detail { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.detail td { padding: 4px 0; vertical-align: top; }
        table.detail td:first-child { width: 35%; color: #64748b; }
        table.detail td:nth-child(2) { width: 5%; text-align: center; color: #64748b; }
        .nominal-box { border: 2px solid #4f46e5; border-radius: 8px; padding: 10px; text-align: center; margin: 8px 0; }
        .nominal-box .amount { font-size: 20px; font-weight: 900; color: #4f46e5; }
        .footer { display: flex; justify-content: space-between; margin-top: 16px; }
        .sign-area { text-align: center; }
        .sign-area .name { margin-top: 40px; font-weight: bold; border-top: 1px solid #1a1a1a; padding-top: 4px; }
        .stamp { color: #4f46e5; font-size: 10px; }
        @media print { @page { size: A6 landscape; margin: 0; } body { print-color-adjust: exact; } }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div class="logo-area">
                <h1>SILFI</h1>
                <p>Sistem Keuangan Pesantren</p>
            </div>
            <div class="kwitansi-no">
                <p><strong>No:</strong> {{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p>{{ \Carbon\Carbon::parse($payment->tanggal)->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="title">Kwitansi Pembayaran</div>

        <table class="detail">
            <tr>
                <td>Telah diterima dari</td>
                <td>:</td>
                <td><strong>{{ $payment->santri?->nama }}</strong></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td>:</td>
                <td>{{ $payment->santri?->nis }}</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <td>{{ $payment->paymentType?->nama }}{{ $payment->bulan ? ' – ' . $payment->bulan : '' }}</td>
            </tr>
        </table>

        <div class="nominal-box">
            <div class="amount">Rp {{ number_format($payment->nominal, 0, ',', '.') }}</div>
        </div>

        @if($payment->keterangan)
        <p style="font-size:11px;color:#64748b;text-align:center">{{ $payment->keterangan }}</p>
        @endif

        <div class="footer">
            <div class="sign-area">
                <p style="font-size:11px;color:#64748b">Yang Membayar</p>
                <div class="name">{{ $payment->santri?->nama }}</div>
            </div>
            <div class="sign-area">
                <p style="font-size:11px;color:#64748b">Bendahara / Kasir</p>
                <div class="name">{{ $payment->user?->name }}</div>
            </div>
        </div>
    </div>
    <script>window.onload = () => window.print();</script>
</body>
</html>
