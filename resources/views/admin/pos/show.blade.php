@extends('layout.app')

@section('content')

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="card border-success mb-4">
    <div class="card-header bg-success text-white text-center py-3">
        <h3 class="mb-0"><i class="bi bi-check-circle"></i> Transaksi Berhasil!</h3>
    </div>
    <div class="card-body text-center">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <table class="table table-sm table-borderless text-start">
                    <tr>
                        <th width="120">Kode Transaksi</th>
                        <td><strong>{{ $transaction->code }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kasir</th>
                        <td>
                            <span class="badge bg-dark">{{ $transaction->user->user_code ?? '' }}</span>
                            {{ $transaction->user->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td class="fw-bold fs-5 text-success">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Metode</th>
                        <td>
                            @if($transaction->payment && $transaction->payment->payment_method == 'edc')
                                <span class="badge bg-primary">EDC</span>
                            @elseif($transaction->payment && $transaction->payment->payment_method == 'qris')
                                <span class="badge bg-success">QRIS</span>
                            @else
                                <span class="badge bg-secondary">Tunai</span>
                            @endif
                        </td>
                    </tr>
                    @if($transaction->payment && $transaction->payment->payment_method == 'edc')
                    <tr>
                        <th>Approval</th>
                        <td><span class="badge bg-success">{{ $transaction->payment->approval_code }}</span></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2 justify-content-center">
            <a href="{{ route('admin.pos.receipt', $transaction->id) }}" target="_blank" class="btn btn-outline-info btn-lg">
                <i class="bi bi-printer"></i> Cetak Struk
            </a>
            <a href="{{ route('admin.pos.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-cart-plus"></i> Transaksi Baru
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Detail Pesanan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->orders as $order)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $order->product_name ?? '-' }}</td>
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
</div>

@if($transaction->payment && $transaction->payment->payment_method == 'edc')
<div class="card mt-3">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Informasi Pembayaran EDC</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><th>Jenis Kartu</th><td>{{ $transaction->payment->jenis_kartu }}</td></tr>
                    <tr><th>Nomor Kartu</th><td>{{ $transaction->payment->nomor_kartu }}</td></tr>
                    <tr><th>Nama Pemilik</th><td>{{ $transaction->payment->nama_pemilik_kartu }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><th>Bank</th><td>{{ $transaction->payment->bank_edc }}</td></tr>
                    <tr><th>Merchant ID</th><td>{{ $transaction->payment->merchant_id }}</td></tr>
                    <tr><th>Approval Code</th><td><strong class="text-success">{{ $transaction->payment->approval_code }}</strong></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

@endsection
