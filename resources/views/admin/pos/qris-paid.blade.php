@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-qr-code text-primary"></i> Pembayaran QRIS</h2>
    <a href="{{ route('admin.pos.create') }}" class="btn btn-outline-primary">
        <i class="bi bi-cart-plus"></i> Transaksi Baru
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-success shadow">
            <div class="card-header bg-success text-white text-center py-3">
                <h3 class="mb-0"><i class="bi bi-check-circle"></i> Pembayaran Berhasil!</h3>
            </div>
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                </div>
                <h4 class="text-success mb-3">Pembayaran QRIS Telah Diterima</h4>

                <table class="table table-sm table-borderless text-start">
                    <tr>
                        <th width="130">Kode Transaksi</th>
                        <td><strong>{{ $transaction->code }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kasir</th>
                        <td><span class="badge bg-dark">{{ $transaction->user->user_code ?? '' }}</span> {{ $transaction->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Bayar</th>
                        <td>{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td class="fw-bold fs-5 text-success">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Metode</th>
                        <td><span class="badge bg-success fs-6">QRIS</span></td>
                    </tr>
                </table>

                <div class="mt-4 d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.pos.receipt', $transaction->id) }}" target="_blank" class="btn btn-outline-info btn-lg">
                        <i class="bi bi-printer"></i> Cetak Struk
                    </a>
                    <a href="{{ route('admin.pos.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Pesanan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="40">No</th>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->orders as $order)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $order->product_name ?? '-' }}</td>
                                <td class="text-center">{{ $order->qty }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end fs-5">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
