@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Transaksi: {{ $transaction->code }}</h2>
    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pesanan</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="120">Kode</th>
                        <td>{{ $transaction->code }}</td>
                    </tr>
                    <tr>
                        <th>Pelanggan</th>
                        <td>
                            @if($transaction->user)
                                {{ $transaction->user->name }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($transaction->status === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($transaction->status === 'confirmed')
                                <span class="badge bg-success">Dikonfirmasi</span>
                            @else
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>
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
    </div>

    @if ($transaction->payment)
    <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pembayaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="120">Status</th>
                        <td>
                            @if ($transaction->payment->status === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                            @elseif ($transaction->payment->status === 'verified')
                                <span class="badge bg-success">Terverifikasi</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td class="fw-bold">Rp {{ number_format($transaction->payment->amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Metode</th>
                        <td>
                            @if($transaction->payment->payment_method === 'transfer')
                                Transfer
                            @elseif($transaction->payment->payment_method === 'edc')
                                EDC - {{ $transaction->payment->jenis_kartu ?? '' }}
                            @elseif($transaction->payment->payment_method === 'qris')
                                QRIS
                            @else
                                Tunai
                            @endif
                        </td>
                    </tr>
                    @if($transaction->payment->payment_method === 'edc')
                    <tr>
                        <th>No. Kartu</th>
                        <td>{{ $transaction->payment->nomor_kartu ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Pemilik</th>
                        <td>{{ $transaction->payment->nama_pemilik_kartu ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Bank</th>
                        <td>{{ $transaction->payment->bank_edc ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Approval</th>
                        <td><strong class="text-success">{{ $transaction->payment->approval_code ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <th>Merchant ID</th>
                        <td>{{ $transaction->payment->merchant_id ?? '-' }}</td>
                    </tr>
                    @endif
                    @if ($transaction->payment->proof)
                    <tr>
                        <th>Bukti</th>
                        <td><a href="{{ asset('storage/' . $transaction->payment->proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a></td>
                    </tr>
                    @endif
                    @if ($transaction->payment->verified_at)
                    <tr>
                        <th>Diverifikasi</th>
                        <td>{{ $transaction->payment->verifier->name ?? '-' }} ({{ $transaction->payment->verified_at->format('d/m/Y H:i') }})</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Daftar Produk</h5>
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
                    @foreach ($transaction->orders as $order)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->product_name ?? '-' }}</td>
                            <td class="text-center">{{ $order->qty }}</td>
                            <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-primary">
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end fs-5">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    @if ($transaction->status === 'pending')
        <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Konfirmasi semua pesanan?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Setujui Pesanan
            </button>
        </form>
        <button type="button" class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#cancelModal">
            <i class="bi bi-x-circle"></i> Tolak Pesanan
        </button>

        <div class="modal fade" id="cancelModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.transactions.cancel', $transaction) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h5 class="modal-title">Tolak Pesanan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                                <textarea name="notes" rows="3" class="form-control" required
                                    placeholder="Alasan penolakan..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if ($transaction->payment && $transaction->payment->status === 'verified')
        <a href="{{ route('admin.payments.receipt', $transaction->payment) }}" target="_blank" class="btn btn-outline-info">
            <i class="bi bi-printer"></i> Cetak Kwitansi
        </a>
    @endif
</div>

@endsection