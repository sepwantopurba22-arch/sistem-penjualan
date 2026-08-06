<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keseluruhan Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #666; }
        .summary { display: flex; justify-content: space-between; margin-bottom: 15px; flex-wrap: wrap; }
        .summary-box { background: #f0f0f0; padding: 8px 12px; border-radius: 5px; text-align: center; flex: 1; margin: 3px; min-width: 120px; }
        .summary-box .label { font-size: 10px; color: #666; }
        .summary-box .value { font-size: 14px; font-weight: bold; }
        .summary-box.primary { background: #cce5ff; }
        .summary-box.success { background: #d4edda; }
        .summary-box.warning { background: #fff3cd; }
        .summary-box.info { background: #d1ecf1; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 10px; }
        th, td { border: 1px solid #ddd; padding: 5px 6px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; font-size: 10px; }
        td { font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KESELURUHAN PRODUK</h2>
        <p>Semua Data Penjualan (Produk yang Sudah Dibayar)</p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="label">Total Produk</div>
            <div class="value">{{ $totalProducts }}</div>
        </div>
        <div class="summary-box primary">
            <div class="label">Total Stok</div>
            <div class="value">{{ $totalStock }}</div>
        </div>
        <div class="summary-box warning">
            <div class="label">Total Terjual</div>
            <div class="value">{{ $totalSold }}</div>
        </div>
        <div class="summary-box success">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="summary">
        <div class="summary-box success">
            <div class="label">Tunai</div>
            <div class="value">Rp {{ number_format($totalCash, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box primary">
            <div class="label">Transfer</div>
            <div class="value">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box info">
            <div class="label">QRIS</div>
            <div class="value">Rp {{ number_format($totalQris, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box warning">
            <div class="label">EDC</div>
            <div class="value">Rp {{ number_format($totalEdc, 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="25">No</th>
                <th>Nama Produk</th>
                <th class="text-center" width="45">Satuan</th>
                <th class="text-right" width="70">H. Beli</th>
                <th class="text-right" width="70">H. Jual</th>
                <th class="text-center" width="35">Stok</th>
                <th class="text-center" width="40">Jual</th>
                <th class="text-right" width="75">Tunai</th>
                <th class="text-right" width="75">Transfer</th>
                <th class="text-right" width="75">QRIS</th>
                <th class="text-right" width="75">EDC</th>
                <th class="text-right" width="85">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td class="text-center">{{ $product->unit }}</td>
                    <td class="text-right">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $product->stock }}</td>
                    <td class="text-center">{{ $product->total_sold }}</td>
                    <td class="text-right">{{ $product->cash_total > 0 ? 'Rp '.number_format($product->cash_total, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $product->transfer_total > 0 ? 'Rp '.number_format($product->transfer_total, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $product->qris_total > 0 ? 'Rp '.number_format($product->qris_total, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $product->edc_total > 0 ? 'Rp '.number_format($product->edc_total, 0, ',', '.') : '-' }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | Sistem Penjualan
    </div>
</body>
</html>
