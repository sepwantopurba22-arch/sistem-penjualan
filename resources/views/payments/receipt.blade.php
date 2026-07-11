<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi</title>
    <style>
        @page { size: 210mm 148mm; margin: 10mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px double #000;
        }
        .header h1 { font-size: 18px; text-transform: uppercase; letter-spacing: 3px; }
        .header p { font-size: 11px; color: #333; }
        .title {
            text-align: center; font-size: 14px; font-weight: bold;
            text-transform: uppercase; margin-bottom: 15px; text-decoration: underline;
        }
        .info-grid { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .info-grid .left, .info-grid .right { width: 48%; }
        .info-row { display: flex; margin-bottom: 2px; }
        .info-row .label { width: 100px; font-weight: bold; }
        .info-row .value { flex: 1; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.items th, table.items td { border: 1px solid #000; padding: 5px 8px; text-align: left; }
        table.items th { background: #eee; font-size: 11px; text-align: center; }
        table.items td.text-end { text-align: right; }
        table.items td.text-center { text-align: center; }
        .total-section { display: flex; justify-content: flex-end; margin-bottom: 20px; }
        .total-box { width: 250px; border: 1px solid #000; }
        .total-box .row { display: flex; border-bottom: 1px solid #000; }
        .total-box .row:last-child { border-bottom: none; }
        .total-box .row .label { width: 120px; padding: 5px 8px; font-weight: bold; border-right: 1px solid #000; }
        .total-box .row .value { flex: 1; padding: 5px 8px; text-align: right; font-weight: bold; }
        .footer { display: flex; justify-content: space-between; margin-top: 30px; font-size: 11px; }
        .footer .signature { text-align: center; width: 200px; }
        .footer .signature .space { height: 50px; }
        .no-print { display: none; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>
<body>

    @php
        $user = $payment->transaction ? $payment->transaction->user : $payment->order->user;
        $orders = $payment->transaction ? $payment->transaction->orders : collect([$payment->order]);
        $orderTotal = $payment->transaction ? $payment->transaction->total : $payment->order->total;
        $trxCode = $payment->transaction ? $payment->transaction->code : '#'.str_pad($payment->order->id, 4, '0', STR_PAD_LEFT);
    @endphp

    <div class="header">
        <h1>Sistem Penjualan</h1>
        <p>Jl. Contoh No. 123, Kota Contoh | Telp: 0812-3456-7890</p>
    </div>

    <div class="title">Kwitansi Pembayaran</div>

    <div class="info-grid">
        <div class="left">
            <div class="info-row">
                <span class="label">No. Kwitansi</span>
                <span class="value">: KW-{{ $payment->created_at->format('Ymd') }}-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="label">No. Pesanan</span>
                <span class="value">: {{ $trxCode }}</span>
            </div>
            <div class="info-row">
                <span class="label">Tanggal</span>
                <span class="value">: {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : $payment->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Pelanggan</span>
                <span class="value">: {{ $user->name ?? '-' }}</span>
            </div>
            @if ($user->store_name)
            <div class="info-row">
                <span class="label">Nama Toko</span>
                <span class="value">: {{ $user->store_name }}</span>
            </div>
            @endif
        </div>
        <div class="right">
            <div class="info-row">
                <span class="label">Metode</span>
                <span class="value">:
                    @if($payment->payment_method === 'transfer')
                        Transfer Bank
                    @elseif($payment->payment_method === 'edc')
                        EDC - {{ $payment->jenis_kartu ?? '' }}
                    @elseif($payment->payment_method === 'qris')
                        QRIS
                    @else
                        Tunai
                    @endif
                </span>
            </div>
            @if($payment->payment_method === 'edc')
            <div class="info-row">
                <span class="label">No. Kartu</span>
                <span class="value">: {{ $payment->nomor_kartu ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="label">Pemilik</span>
                <span class="value">: {{ $payment->nama_pemilik_kartu ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="label">Approval</span>
                <span class="value">: {{ $payment->approval_code ?? '-' }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="label">Diverifikasi</span>
                <span class="value">: {{ $payment->verifier->name ?? '-' }}</span>
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Nama Barang</th>
                <th width="70" class="text-center">Jumlah</th>
                <th width="120" class="text-end">Harga</th>
                <th width="130" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $i => $order)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $order->product->name ?? '-' }}</td>
                <td class="text-center">{{ $order->qty }}</td>
                <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-box">
            <div class="row">
                <div class="label">Total Pesanan</div>
                <div class="value">Rp {{ number_format($orderTotal, 0, ',', '.') }}</div>
            </div>
            <div class="row">
                <div class="label">Dibayar</div>
                <div class="value">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
            </div>
            @php $change = $payment->amount - $orderTotal; @endphp
            <div class="row">
                <div class="label">{{ $change >= 0 ? 'Kembali' : 'Kurang' }}</div>
                <div class="value">Rp {{ number_format(abs($change), 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Hormat Kami,</p>
            <div class="space"></div>
            <p>({{ $payment->verifier->name ?? 'Admin' }})</p>
        </div>
        <div class="signature">
            <p>Pelanggan,</p>
            <div class="space"></div>
            <p>({{ $user->name ?? '-' }})</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 14px; cursor: pointer;">
            🖨 Cetak Kwitansi
        </button>
    </div>

    <script>window.onload = function() { window.print(); }</script>

</body>
</html>