<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk Harian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #666; }
        .info { margin-bottom: 15px; background: #f5f5f5; padding: 10px; border-radius: 5px; }
        .summary { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .summary-box { background: #f0f0f0; padding: 8px 15px; border-radius: 5px; text-align: center; flex: 1; margin: 0 5px; }
        .summary-box:first-child { margin-left: 0; }
        .summary-box:last-child { margin-right: 0; }
        .summary-box .label { font-size: 10px; color: #666; }
        .summary-box .value { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; font-size: 11px; }
        td { font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; border-top: 1px solid #ddd; padding-top: 10px; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 10px; color: white; }
        .badge-cash { background: #198754; }
        .badge-transfer { background: #0d6efd; }
        .badge-qris { background: #0dcaf0; }
        .badge-edc { background: #ffc107; color: #000; }
        .badge-pending { background: #6c757d; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PRODUK HARIAN</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="label">Total Terjual</div>
            <div class="value">{{ $totalSold }} unit</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    @if ($groupedOrders->count())
        @foreach ($groupedOrders as $date => $dayOrders)
            <h3 style="font-size: 14px; margin: 15px 0 8px;">
                {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
                <span style="color: #666;">({{ $dayOrders->count() }} transaksi)</span>
            </h3>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="30">No</th>
                        <th width="50">Waktu</th>
                        <th>Produk</th>
                        <th>Pelanggan</th>
                        <th class="text-center" width="40">Qty</th>
                        <th class="text-right" width="90">Harga</th>
                        <th class="text-right" width="100">Total</th>
                        <th width="80">Metode Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dayOrders as $order)
                        @php
                            $paymentMethod = '-';
                            if ($order->payment) {
                                $paymentMethod = $order->payment->payment_method;
                            } elseif ($order->transaction && $order->transaction->payment) {
                                $paymentMethod = $order->transaction->payment->payment_method;
                            }
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->created_at->format('H:i') }}</td>
                            <td>{{ $order->product_name ?? ($order->product->name ?? '-') }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td class="text-center">{{ $order->qty }}</td>
                            <td class="text-right">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="text-right"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td>
                                @if ($paymentMethod === 'cash')
                                    <span class="badge badge-cash">Tunai</span>
                                @elseif ($paymentMethod === 'transfer')
                                    <span class="badge badge-transfer">Transfer</span>
                                @elseif ($paymentMethod === 'qris')
                                    <span class="badge badge-qris">QRIS</span>
                                @elseif ($paymentMethod === 'edc')
                                    <span class="badge badge-edc">EDC</span>
                                @else
                                    <span class="badge badge-pending">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background-color: #d4edda;">
                        <th colspan="4" class="text-right">Total</th>
                        <th class="text-center">{{ $dayOrders->sum('qty') }}</th>
                        <th></th>
                        <th class="text-right">Rp {{ number_format($dayOrders->sum('total'), 0, ',', '.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        @endforeach
    @else
        <p style="text-align: center; color: #999; padding: 30px;">Tidak ada transaksi pada periode ini.</p>
    @endif

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | Sistem Penjualan
    </div>
</body>
</html>
