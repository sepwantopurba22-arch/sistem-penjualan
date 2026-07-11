@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Produk</h2>
    <button onclick="window.print()" class="btn btn-outline-success">
        <i class="bi bi-printer"></i> Cetak
    </button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.report') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date"
                    class="form-control" value="{{ old('start_date', $startDate ?? '') }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date"
                    class="form-control" value="{{ old('end_date', $endDate ?? '') }}">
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

@if ($startDate || $endDate)
    <div class="alert alert-info mb-4">
        <i class="bi bi-calendar-range me-2"></i>
        Menampilkan data penjualan periode
        <strong>{{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}</strong>
        s/d
        <strong>{{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}</strong>
    </div>
@endif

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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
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
                        <th class="text-center">Terjual{{ $startDate || $endDate ? '*' : '' }}</th>
                        <th class="text-end">Pendapatan{{ $startDate || $endDate ? '*' : '' }}</th>
                        <th class="text-center">Ditambahkan</th>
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
                            <td class="text-end">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $product->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada produk.</td>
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
                        <th width="220">Total Produk Ditambahkan</th>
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
                        <th width="220">Total Terjual{{ $startDate || $endDate ? ' (periode)' : '' }}</th>
                        <td>: <strong>{{ $totalSold }}</strong> unit</td>
                    </tr>
                    <tr>
                        <th>Total Pendapatan{{ $startDate || $endDate ? ' (periode)' : '' }}</th>
                        <td>: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
        @if ($startDate || $endDate)
            <div class="text-muted small mt-2">
                * Terjual dan pendapatan dihitung berdasarkan periode filter.
            </div>
        @endif
    </div>
</div>

@endsection
