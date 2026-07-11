@extends('layout.customer')

@section('title', 'Pesanan Saya - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pesanan Saya</h2>
    <a href="{{ route('customer.products') }}" class="btn btn-success">
        <i class="bi bi-cart-plus"></i> Belanja Lagi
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

<div class="card">
    <div class="card-body">
        @if ($transactions->count())
            <div class="accordion" id="transactionAccordion">
                @foreach ($transactions as $transaction)
                    <div class="accordion-item mb-2 border rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#trx{{ $transaction->id }}">
                                <div class="d-flex justify-content-between w-100 me-3">
                                    <div>
                                        <strong>{{ $transaction->code }}</strong>
                                        <small class="text-muted ms-2">{{ $transaction->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <div>
                                        @if ($transaction->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif ($transaction->status === 'confirmed')
                                            <span class="badge bg-success">Dikonfirmasi</span>
                                            @if ($transaction->payment)
                                                @if ($transaction->payment->status === 'pending')
                                                    <span class="badge bg-info ms-1">Menunggu Verifikasi</span>
                                                @elseif ($transaction->payment->status === 'verified')
                                                    <span class="badge bg-primary ms-1">Lunas</span>
                                                @else
                                                    <span class="badge bg-danger ms-1">Pembayaran Ditolak</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary ms-1">Belum Bayar</span>
                                            @endif
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                        <span class="fw-bold text-success ms-3">
                                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="trx{{ $transaction->id }}" class="accordion-collapse collapse"
                            data-bs-parent="#transactionAccordion">
                            <div class="accordion-body p-0">
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produk</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-end">Harga</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transaction->orders as $order)
                                            <tr>
                                                <td>{{ $order->product->name ?? '-' }}</td>
                                                <td class="text-center">{{ $order->qty }}</td>
                                                <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                                <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-success">
                                        <tr>
                                            <th colspan="3" class="text-end">Total</th>
                                            <th class="text-end">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="p-3 d-flex justify-content-end gap-2">
                                    @if ($transaction->status === 'pending' && $transaction->orders->first()->payment)
                                        <span class="text-muted">Menunggu konfirmasi admin</span>
                                    @elseif ($transaction->status === 'confirmed' && !$transaction->payment)
                                        <a href="{{ route('customer.transactions.pay', $transaction) }}" class="btn btn-success">
                                            <i class="bi bi-credit-card"></i> Bayar Sekarang
                                        </a>
                                    @elseif ($transaction->status === 'confirmed' && $transaction->payment && $transaction->payment->status === 'rejected')
                                        <a href="{{ route('customer.transactions.pay', $transaction) }}" class="btn btn-warning">
                                            <i class="bi bi-arrow-repeat"></i> Bayar Ulang
                                        </a>
                                    @elseif ($transaction->status === 'confirmed' && $transaction->payment && $transaction->payment->status === 'verified')
                                        <a href="{{ route('customer.transactions.receipt', $transaction) }}" target="_blank" class="btn btn-outline-info">
                                            <i class="bi bi-printer"></i> Cetak Kwitansi
                                        </a>
                                    @endif

                                    @if ($transaction->status === 'cancelled' && $transaction->notes)
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#notesModal{{ $transaction->id }}">
                                            <i class="bi bi-info-circle"></i> Alasan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($transaction->status === 'cancelled' && $transaction->notes)
                        <div class="modal fade" id="notesModal{{ $transaction->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Alasan Pembatalan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="mb-0">{{ $transaction->notes }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                <p class="mb-0">Belum ada pesanan.</p>
                <a href="{{ route('customer.products') }}" class="btn btn-success mt-2">
                    <i class="bi bi-cart-plus"></i> Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</div>

@endsection