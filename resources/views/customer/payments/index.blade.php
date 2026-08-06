@extends('layout.customer')

@section('title', 'Pembayaran - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pembayaran Saya</h2>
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

@if ($canPay->count())
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-cart-check"></i> Pesanan Siap Dibayar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($canPay as $order)
                            <tr>
                                <td>{{ $order->product_name ?? '-' }}</td>
                                <td class="text-center">{{ $order->qty }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $order->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('customer.payments.create', $order) }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-credit-card"></i> Bayar Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Pembayaran</h5>
    </div>
    <div class="card-body">
        @if ($payments->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th class="text-center" width="50">No</th>
                            <th>Rincian Produk</th>
                            <th class="text-end">Total Pesanan</th>
                            <th class="text-end">Jumlah Bayar</th>
                            <th class="text-center">Metode</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                if ($payment->order) {
                                    $items = collect([$payment->order]);
                                    $orderTotal = $payment->order->total;
                                    $receiptRoute = route('customer.payments.receipt', $payment);
                                } elseif ($payment->transaction) {
                                    $items = $payment->transaction->orders;
                                    $orderTotal = $payment->transaction->total;
                                    $receiptRoute = route('customer.transactions.receipt', $payment->transaction);
                                } else {
                                    $items = collect();
                                    $orderTotal = 0;
                                    $receiptRoute = '#';
                                }
                            @endphp
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    @foreach ($items as $item)
                                        <div class="{{ !$loop->last ? 'mb-1 pb-1 border-bottom' : '' }}">
                                            <strong>{{ $item->product_name ?? $item->product->name ?? '-' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }} = <span class="fw-bold">Rp {{ number_format($item->total, 0, ',', '.') }}</span></small>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="text-end fw-bold align-middle">Rp {{ number_format($orderTotal, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold align-middle">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="text-center align-middle">
                                    @if ($payment->payment_method === 'transfer')
                                        <span class="badge bg-info">Transfer</span>
                                    @else
                                        <span class="badge bg-secondary">Tunai</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    @if ($payment->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @elseif ($payment->status === 'verified')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    <br>
                                    <a href="{{ $receiptRoute }}" target="_blank" class="btn btn-sm btn-outline-info mt-1">
                                        <i class="bi bi-printer"></i> Cetak Kwitansi
                                    </a>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                        @if ($payment->notes)
                                            <br>
                                            <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#notesModal{{ $payment->id }}">
                                                <small><i class="bi bi-info-circle"></i> Alasan</small>
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center align-middle">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center align-middle">
                                    @if ($payment->proof)
                                        <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>

                            @if ($payment->status === 'rejected' && $payment->notes)
                                <div class="modal fade" id="notesModal{{ $payment->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Alasan Penolakan Pembayaran</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-0">{{ $payment->notes }}</p>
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
        @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                <p class="mb-0">Belum ada pembayaran.</p>
            </div>
        @endif
    </div>
</div>

@endsection