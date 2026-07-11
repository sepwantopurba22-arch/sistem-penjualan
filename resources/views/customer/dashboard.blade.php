@extends('layout.customer')

@section('title', 'Dashboard - Toko Kita')

@section('content')

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=28a745&color=fff&size=64' }}"
                        class="rounded-circle border border-2 border-white"
                        width="64" height="64" style="object-fit: cover;">
                    <div>
                        <h6 class="card-title mb-1">Selamat Datang</h6>
                        <p class="card-text mb-0 fs-5">{{ auth()->user()->name }}</p>
                        @if (auth()->user()->store_name)
                            <small class="opacity-75"><i class="bi bi-shop"></i> {{ auth()->user()->store_name }}</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $pendingOrders = auth()->user()->orders()->where('status', 'pending')->count();
        $totalOrders = auth()->user()->orders()->count();
    @endphp

    <div class="col-md-4 mb-3">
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

    <div class="col-md-4 mb-3">
        <div class="card text-bg-info h-100">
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
</div>

<div class="row mt-2">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-box-seam fs-1 text-success"></i>
                <h5 class="mt-2">Lihat Produk</h5>
                <p class="text-muted">Pilih dan pesan produk yang tersedia</p>
                <a href="{{ route('customer.products') }}" class="btn btn-success">
                    <i class="bi bi-cart-plus"></i> Mulai Belanja
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-clock-history fs-1 text-primary"></i>
                <h5 class="mt-2">Riwayat Pesanan</h5>
                <p class="text-muted">Cek status pesanan kamu</p>
                <a href="{{ route('customer.transactions.index') }}" class="btn btn-primary">
                    <i class="bi bi-list-check"></i> Lihat Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

@php
    $recentOrders = auth()->user()->orders()->with('product')->latest()->take(5)->get();
@endphp

@if ($recentOrders->count())
    <div class="card mt-2">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pesanan Terbaru</h5>
            <a href="{{ route('customer.transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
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
                                <td>{{ $order->product->name ?? '-' }}</td>
                                <td class="text-center">{{ $order->qty }}</td>
                                <td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($order->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($order->status === 'confirmed')
                                        <span class="badge bg-success">Dikonfirmasi</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                        @if ($order->notes)
                                            <br>
                                            <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#dashNotesModal{{ $order->id }}">
                                                <small><i class="bi bi-info-circle"></i> Alasan</small>
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>

                            @if ($order->status === 'cancelled' && $order->notes)
                                <div class="modal fade" id="dashNotesModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Alasan Penolakan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-1">Pesanan: <strong>{{ $order->product->name ?? '-' }}</strong></p>
                                                <hr>
                                                <p class="mb-0">{{ $order->notes }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

@endsection
