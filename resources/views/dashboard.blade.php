@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-item-center rounded p-3"
    style="background-color: rgb(130, 79, 224);">
  <img src="{{ asset('images/logo.jpg') }}" alt="LOGO" 
             width="80" height="80" class="me-3">
    <h2 class="mb-0 text-white">Sistem Penjualan</h2>
</div>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

@php
    use App\Models\Order;
    use App\Models\Payment;
    use App\Models\Product;
    use App\Models\Transaction;
    $totalOrders = Order::count();
    $pendingOrders = Order::where('status', 'pending')->count();
    $pendingTransactions = Transaction::where('status', 'pending')->count();
    $pendingPayments = Payment::where('status', 'pending')->count();
    $recentOrders = Order::with('product', 'user')->latest()->take(5)->get();
    $totalProducts = Product::count();
    $totalStock = Product::sum('stock');
@endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=fff&color=0d6efd&size=64' }}"
                            class="rounded-circle border border-2 border-white"
                            width="64" height="64" style="object-fit: cover;">
                        <div>
                            <h6 class="card-title mb-1">Selamat Datang</h6>
                            <p class="card-text mb-0 fs-5">{{ auth()->user()->name }}</p>
                            <small class="opacity-75">
                            @if (auth()->user()->isSuperAdmin())
                                Super Admin
                            @elseif (auth()->user()->isAdminPenjualan())
                                Admin Penjualan
                            @elseif (auth()->user()->isAdminProduk())
                                Admin Produk
                            @endif
                        </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdminPenjualan())
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.pos.create') }}" class="text-decoration-none">
            <div class="card text-bg-primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title mb-1">POS Kasir</h6>
                            <p class="card-text mb-0 fs-6"><i class="bi bi-cart"></i> Transaksi Baru</p>
                        </div>
                        <i class="bi bi-cart fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1">Pesanan Menunggu</h6>
                        <p class="card-text mb-0 fs-1 fw-bold">{{ $pendingOrders }}</p>
                    </div>
                    <i class="bi bi-clock-history fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1">Total Pesanan</h6>
                        <p class="card-text mb-0 fs-1 fw-bold">{{ $totalOrders }}</p>
                    </div>
                    <i class="bi bi-cart-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1">Pembayaran</h6>
                        <p class="card-text mb-0 fs-6">Menunggu: <strong>{{ $pendingPayments }}</strong></p>
                    </div>
                    <i class="bi bi-credit-card fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdminProduk())
    <div class="col-md-4 mb-3">
        <div class="card text-bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1">Total Produk</h6>
                        <p class="card-text mb-0 fs-1 fw-bold">{{ $totalProducts }}</p>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-bg-secondary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1">Total Stok</h6>
                        <p class="card-text mb-0 fs-1 fw-bold">{{ $totalStock }}</p>
                    </div>
                    <i class="bi bi-archive fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@if (auth()->user()->isSuperAdmin() || auth()->user()->isAdminPenjualan())
    @if ($pendingTransactions > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-warning d-flex align-items-center mb-0" role="alert">
                    <i class="bi bi-clock-history me-2 fs-5"></i>
                    <div>
                        Terdapat <strong>{{ $pendingTransactions }}</strong> pesanan menunggu konfirmasi.
                        <a href="{{ route('admin.transactions.index') }}" class="alert-link">Konfirmasi sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($pendingPayments > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info d-flex align-items-center mb-0" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>
                        Terdapat <strong>{{ $pendingPayments }}</strong> pembayaran menunggu verifikasi.
                        <a href="{{ route('admin.payments.index') }}" class="alert-link">Verifikasi sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pesanan Terbaru</h5>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>
        <div class="card-body">
            @if ($recentOrders->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>{{ $order->product_name ?? '-' }}</td>
                                    <td class="text-center">{{ $order->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if ($order->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif ($order->status === 'confirmed')
                                            <span class="badge bg-success">Dikonfirmasi</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    <p class="mb-0">Belum ada pesanan.</p>
                </div>
            @endif
        </div>
    </div>
@endif

@if (auth()->user()->isSuperAdmin() || auth()->user()->isAdminProduk())
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ringkasan Produk</h5>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">
                Kelola Produk
            </a>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-6">
                    <p class="fs-2 fw-bold text-info mb-0">{{ $totalProducts }}</p>
                    <small class="text-muted">Total Produk</small>
                </div>
                <div class="col-6">
                    <p class="fs-2 fw-bold text-secondary mb-0">{{ $totalStock }}</p>
                    <small class="text-muted">Stok Tersedia</small>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
