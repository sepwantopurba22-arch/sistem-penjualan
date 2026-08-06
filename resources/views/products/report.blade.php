@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Keseluruhan Produk</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.report') }}" class="btn btn-outline-primary">
            <i class="bi bi-calendar3"></i> Laporan Per Hari
        </a>
        <div class="dropdown">
            <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download"></i> Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.products.report.all.pdf') }}">
                    <i class="bi bi-file-earmark-pdf text-danger"></i> Export PDF
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.products.report.all.excel') }}">
                    <i class="bi bi-file-earmark-excel text-success"></i> Export Excel
                </a></li>
            </ul>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <h6 class="card-title">Total Produk</h6>
                <p class="card-text fs-3 fw-bold mb-0">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-info h-100">
            <div class="card-body">
                <h6 class="card-title">Total Stok</h6>
                <p class="card-text fs-3 fw-bold mb-0">{{ $totalStock }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <h6 class="card-title">Total Terjual</h6>
                <p class="card-text fs-3 fw-bold mb-0">{{ $totalSold }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6 class="card-title">Total Pendapatan</h6>
                <p class="card-text fs-3 fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-success">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-cash text-success"></i> Tunai</h6>
                <p class="card-text fs-5 fw-bold mb-0">Rp {{ number_format($totalCash, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-primary">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-bank text-primary"></i> Transfer</h6>
                <p class="card-text fs-5 fw-bold mb-0">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-info">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-qr-code text-info"></i> QRIS</h6>
                <p class="card-text fs-5 fw-bold mb-0">Rp {{ number_format($totalQris, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-warning">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-credit-card text-warning"></i> EDC</h6>
                <p class="card-text fs-5 fw-bold mb-0">Rp {{ number_format($totalEdc, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Data Produk</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="40">No</th>
                        <th>Nama Produk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Terjual</th>
                        <th class="text-end">Tunai</th>
                        <th class="text-end">Transfer</th>
                        <th class="text-end">QRIS</th>
                        <th class="text-end">EDC</th>
                        <th class="text-end">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-center">{{ $product->unit }}</td>
                            <td class="text-end">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $product->stock }}</td>
                            <td class="text-center">
                                @if ($product->total_sold > 0)
                                    <span class="badge bg-success">{{ $product->total_sold }}</span>
                                @else
                                    <span class="badge bg-secondary">0</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($product->cash_total > 0)
                                    Rp {{ number_format($product->cash_total, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($product->transfer_total > 0)
                                    Rp {{ number_format($product->transfer_total, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($product->qris_total > 0)
                                    Rp {{ number_format($product->qris_total, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($product->edc_total > 0)
                                    Rp {{ number_format($product->edc_total, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Ringkasan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="220">Total Produk</th>
                        <td>: <strong>{{ $totalProducts }}</strong> produk</td>
                    </tr>
                    <tr>
                        <th>Total Stok Tersedia</th>
                        <td>: <strong>{{ $totalStock }}</strong> unit</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="220">Total Terjual (Keseluruhan)</th>
                        <td>: <strong>{{ $totalSold }}</strong> unit</td>
                    </tr>
                    <tr>
                        <th>Total Pendapatan (Keseluruhan)</th>
                        <td>: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="220"><i class="bi bi-cash text-success"></i> Tunai</th>
                        <td>: <strong>Rp {{ number_format($totalCash, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-bank text-primary"></i> Transfer</th>
                        <td>: <strong>Rp {{ number_format($totalTransfer, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="220"><i class="bi bi-qr-code text-info"></i> QRIS</th>
                        <td>: <strong>Rp {{ number_format($totalQris, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-credit-card text-warning"></i> EDC</th>
                        <td>: <strong>Rp {{ number_format($totalEdc, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
