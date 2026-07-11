@extends('layout.customer')

@section('title', 'Detail Pesanan - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Pesanan</h2>
    <a href="{{ route('customer.transactions.index') }}" class="btn btn-outline-success">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="card mb-3">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">{{ $transaction->code }}</h5>
    </div>
    <div class="card-body">
        <table class="table table-sm mb-0">
            <tr>
                <th width="120">Status</th>
                <td>
                    @if ($transaction->status === 'pending')
                        <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                    @elseif ($transaction->status === 'confirmed')
                        <span class="badge bg-success">Dikonfirmasi</span>
                    @else
                        <span class="badge bg-danger">Dibatalkan</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @if ($transaction->notes)
            <tr>
                <th>Catatan</th>
                <td class="text-danger">{{ $transaction->notes }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h5 class="mb-0">Produk</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" width="40">No</th>
                    <th>Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->orders as $i => $order)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $order->product->name ?? '-' }}</td>
                        <td class="text-center">{{ $order->qty }}</td>
                        <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-success">
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th class="text-end fs-5">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    @if ($transaction->status === 'pending')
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
</div>

@endsection