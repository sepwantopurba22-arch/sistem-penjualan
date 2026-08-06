@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Transaksi Per Hari</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.report.all') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keseluruhan
        </a>
        <div class="dropdown">
            <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download"></i> Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.products.report.daily.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                    <i class="bi bi-file-earmark-pdf text-danger"></i> Export PDF
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.products.report.daily.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                    <i class="bi bi-file-earmark-excel text-success"></i> Export Excel
                </a></li>
            </ul>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.report') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date"
                    class="form-control" value="{{ old('start_date', $startDate) }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date"
                    class="form-control" value="{{ old('end_date', $endDate) }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('admin.products.report') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info mb-4">
    <i class="bi bi-calendar-range me-2"></i>
    Menampilkan transaksi periode
    <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong>
    s/d
    <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <h6 class="card-title">Total Terjual</h6>
                <p class="card-text fs-3 fw-bold mb-0">{{ $totalSold }} unit</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6 class="card-title">Total Pendapatan</h6>
                <p class="card-text fs-3 fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

@if ($groupedOrders->count())
    @foreach ($groupedOrders as $date => $dayOrders)
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-calendar3 me-2"></i>
                    {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
                    <span class="badge bg-secondary ms-2">{{ $dayOrders->count() }} transaksi</span>
                </h5>
                <span class="fw-bold text-success">
                    Rp {{ number_format($dayOrders->sum('total'), 0, ',', '.') }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="40">No</th>
                                <th>Waktu</th>
                                <th>Produk</th>
                                <th>Pelanggan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Total</th>
                                <th>Metode Bayar</th>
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
                                    <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($paymentMethod === 'cash')
                                            <span class="badge bg-success"><i class="bi bi-cash"></i> Tunai</span>
                                        @elseif ($paymentMethod === 'transfer')
                                            <span class="badge bg-primary"><i class="bi bi-bank"></i> Transfer</span>
                                        @elseif ($paymentMethod === 'qris')
                                            <span class="badge bg-info"><i class="bi bi-qr-code"></i> QRIS</span>
                                        @elseif ($paymentMethod === 'edc')
                                            <span class="badge bg-warning text-dark"><i class="bi bi-credit-card"></i> EDC</span>
                                        @else
                                            <span class="badge bg-secondary">Belum Bayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th colspan="4" class="text-end">Total {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</th>
                                <th class="text-center">{{ $dayOrders->sum('qty') }}</th>
                                <th></th>
                                <th class="text-end">Rp {{ number_format($dayOrders->sum('total'), 0, ',', '.') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <p class="mb-0 fs-5">Tidak ada transaksi pada periode ini.</p>
        </div>
    </div>
@endif

@endsection
