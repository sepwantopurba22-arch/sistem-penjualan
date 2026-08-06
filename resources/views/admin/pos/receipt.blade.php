<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaction->code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
        }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px dashed #000; padding: 4px 0; }
        td { padding: 3px 0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .total-row { font-size: 14px; }
        .payment-info { margin-top: 8px; }
        .approval-box { text-align: center; margin: 8px 0; padding: 8px; border: 1px dashed #000; }
        .approval-box .code { font-size: 18px; font-weight: bold; letter-spacing: 2px; }
        .footer { text-align: center; margin-top: 15px; font-size: 10px; }
        .no-print { text-align: center; margin-top: 20px; }
        @media print {
            body { margin: 0; padding: 0; width: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>SISTEM PENJUALAN</h2>
        <p>Jl. Contoh No. 123, Kota Contoh</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>

    <table>
        <tr><td>No. Transaksi</td><td class="text-right">{{ $transaction->code }}</td></tr>
        <tr><td>Tanggal</td><td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td class="text-right">{{ $transaction->user->user_code ?? '' }} {{ $transaction->user->name }}</td></tr>
    </table>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->orders as $order)
            <tr>
                <td>{{ $order->product_name ?? '-' }}</td>
                <td class="text-center">{{ $order->qty }}</td>
                <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <table class="total-row">
        <tr class="fw-bold">
            <td>Total</td>
            <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="text-right">Rp {{ number_format($transaction->payment->amount ?? $transaction->total, 0, ',', '.') }}</td>
        </tr>
        @php $change = ($transaction->payment->amount ?? $transaction->total) - $transaction->total; @endphp
        @if($change > 0)
        <tr>
            <td>Kembalian</td>
            <td class="text-right">Rp {{ number_format($change, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="payment-info">
        <table>
            <tr>
                <td>Metode</td>
                <td class="text-right">
                    @if($transaction->payment->payment_method == 'edc')
                        EDC
                    @elseif($transaction->payment->payment_method == 'qris')
                        QRIS
                    @elseif($transaction->payment->payment_method == 'cash')
                        Tunai
                    @else
                        Transfer
                    @endif
                </td>
            </tr>
            @if($transaction->payment && $transaction->payment->payment_method == 'edc')
            <tr><td>Kartu</td><td class="text-right">{{ $transaction->payment->jenis_kartu }}</td></tr>
            <tr><td>Nomor</td><td class="text-right">{{ $transaction->payment->nomor_kartu }}</td></tr>
            <tr><td>Pemilik</td><td class="text-right">{{ $transaction->payment->nama_pemilik_kartu }}</td></tr>
            <tr><td>Bank</td><td class="text-right">{{ $transaction->payment->bank_edc }}</td></tr>
        </table>
        <div class="approval-box">
            <div>APPROVED</div>
            <div class="code">{{ $transaction->payment->approval_code }}</div>
            <div>Merchant: {{ $transaction->payment->merchant_id }}</div>
        </div>
        @elseif($transaction->payment && $transaction->payment->payment_method == 'qris')
        </table>
        <div class="approval-box">
            <div>QRIS PAYMENT</div>
            <div class="code">{{ $transaction->code }}</div>
            @if($transaction->payment->paid_at)
            <div>Dibayar: {{ $transaction->payment->paid_at->format('d/m/Y H:i') }}</div>
            @endif
        </div>
        @else
        </table>
        @endif
    </div>

    <div class="divider"></div>

    <div class="footer">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            🖨 Cetak Struk
        </button>
        <br><br>
        <a href="{{ route('admin.pos.show', $transaction->id) }}" class="btn btn-outline-secondary">Kembali ke Detail</a>
    </div>

    <script>window.onload = function() { window.print(); }</script>

</body>
</html>
