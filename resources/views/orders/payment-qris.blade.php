@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pembayaran QRIS</h2>
    <a href="{{ route('admin.orders.history') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ $errors->first('error') }}</div>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="row">
                    {{-- LEFT: Order Details --}}
                    <div class="col-md-6">
                        <h5 class="mb-3">Detail Pesanan</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="120">Produk</th>
                                <td>{{ $order->product->name ?? 'Produk dihapus' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>{{ $order->qty }} {{ $order->product->unit ?? '' }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($order->status === 'confirmed')
                                        <span class="badge bg-success">Dikonfirmasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="bg-light rounded p-3 mb-3">
                            <small class="text-muted d-block">Total Pembayaran</small>
                            <span class="fw-bold text-primary" style="font-size: 1.75rem;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- RIGHT: QRIS --}}
                    <div class="col-md-6 text-center border-start">
                        <h5 class="mb-3">Scan QRIS</h5>

                        <div class="mb-3">
                            <img src="{{ asset('qris.svg') }}"
                                alt="QRIS"
                                class="img-fluid"
                                style="max-width: 220px; max-height: 220px; object-fit: contain;">
                        </div>

                        <p class="fw-bold mb-1">{{ config('app.qris_merchant_name', 'Koperasi') }}</p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-info-circle"></i>
                            Scan kode QR di atas menggunakan aplikasi perbankan Anda
                        </p>

                        <div class="bg-light rounded p-3 text-start small">
                            <p class="fw-bold mb-2"><i class="bi bi-list-ol"></i> Langkah Pembayaran:</p>
                            <ol class="mb-0 ps-3">
                                <li>Buka aplikasi perbankan / e-wallet Anda</li>
                                <li>Pilih menu Scan / QRIS</li>
                                <li>Scan kode QR di samping</li>
                                <li>Periksa nominal dan konfirmasi pembayaran</li>
                                <li>Klik tombol <strong>"Sudah Dibayar"</strong> di bawah</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Confirm Button --}}
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <p class="mb-0 text-muted small">
                        <i class="bi bi-shield-check"></i>
                        Pastikan pembayaran sudah masuk sebelum mengkonfirmasi
                    </p>
                    <div>
                        <a href="{{ route('admin.orders.history') }}" class="btn btn-secondary me-2">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <form action="{{ route('admin.orders.processQris', $order) }}" method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Pastikan pelanggan sudah melakukan pembayaran. Lanjutkan?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Sudah Dibayar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
