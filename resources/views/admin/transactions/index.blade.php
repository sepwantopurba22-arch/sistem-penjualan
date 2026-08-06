@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-receipt-cutoff"></i> Laporan Transaksi</h2>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Cetak
        </button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
            <i class="bi bi-cart-plus"></i> Pesan Produk
        </a>
    </div>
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

{{-- ===== SUMMARY CARDS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-primary h-100">
            <div class="card-body text-center">
                <i class="bi bi-receipt fs-2 text-primary"></i>
                <h3 class="fw-bold text-primary mb-0">{{ $summary['total'] }}</h3>
                <small class="text-muted">Total Transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success h-100">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack fs-2 text-success"></i>
                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</h3>
                <small class="text-muted">Total Pendapatan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning h-100">
            <div class="card-body text-center">
                <i class="bi bi-clock-history fs-2 text-warning"></i>
                <h3 class="fw-bold text-warning mb-0">{{ $summary['pending'] }}</h3>
                <small class="text-muted">Menunggu Konfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info h-100">
            <div class="card-body text-center">
                <i class="bi bi-check-circle fs-2 text-info"></i>
                <h3 class="fw-bold text-info mb-0">{{ $summary['confirmed'] }}</h3>
                <small class="text-muted">Dikonfirmasi</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-success h-100 bg-success bg-opacity-10">
            <div class="card-body text-center">
                <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                <h4 class="fw-bold text-success mb-0">{{ $summary['paid'] }}</h4>
                <small class="text-muted">Sudah Lunas</small>
                <div class="small text-success mt-1">Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger h-100 bg-danger bg-opacity-10">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-danger"></i>
                <h4 class="fw-bold text-danger mb-0">{{ $summary['unpaid'] }}</h4>
                <small class="text-muted">Belum Bayar</small>
                <div class="small text-danger mt-1">Rp {{ number_format($summary['total_unpaid'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-secondary h-100 bg-secondary bg-opacity-10">
            <div class="card-body text-center">
                <i class="bi bi-x-circle-fill fs-3 text-secondary"></i>
                <h4 class="fw-bold text-secondary mb-0">{{ $summary['cancelled'] }}</h4>
                <small class="text-muted">Dibatalkan</small>
            </div>
        </div>
    </div>
</div>

{{-- ===== FILTER ===== --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.transactions.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Metode Bayar</label>
                    <select name="payment_method" class="form-select">
                        <option value="">Semua Metode</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="edc" {{ request('payment_method') === 'edc' ? 'selected' : '' }}>EDC</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ===== TABLE ===== --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Transaksi</h5>
        <span class="badge bg-primary fs-6">{{ $transactions->count() }} transaksi</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th class="text-center">Item</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Pembayaran</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center" width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="{{ $transaction->status === 'pending' ? 'table-warning' : ($transaction->status === 'cancelled' ? 'table-light' : '') }}">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('admin.transactions.show', $transaction) }}" class="fw-bold text-decoration-none">
                                    {{ $transaction->code }}
                                </a>
                            </td>
                            <td>
                                @if($transaction->user)
                                    {{ $transaction->user->name }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark">{{ $transaction->orders->count() }} item</span>
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($transaction->status === 'pending')
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Menunggu</span>
                                @elseif ($transaction->status === 'confirmed')
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Dikonfirmasi</span>
                                @else
                                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($transaction->payment)
                                    @if ($transaction->payment->status === 'verified')
                                        <span class="badge bg-success">Lunas</span>
                                        <br><small class="text-muted">{{ ucfirst($transaction->payment->payment_method) }}</small>
                                    @elseif ($transaction->payment->status === 'pending')
                                        <span class="badge bg-info">Menunggu</span>
                                        <br><small class="text-muted">{{ ucfirst($transaction->payment->payment_method) }}</small>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>

                                @if ($transaction->status === 'pending')
                                    <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Konfirmasi semua pesanan dalam transaksi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal{{ $transaction->id }}">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                @endif

                                @if ($transaction->payment && $transaction->payment->status === 'verified')
                                    <a href="{{ route('admin.payments.receipt', $transaction->payment) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>

                        {{-- Modal Tolak --}}
                        @if ($transaction->status === 'pending')
                            <div class="modal fade" id="cancelModal{{ $transaction->id }}" tabindex="-1">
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
                                                <p class="mb-2">Transaksi: <strong>{{ $transaction->code }}</strong> oleh <strong>{{ $transaction->user->name ?? '-' }}</strong></p>
                                                <div class="mb-3">
                                                    <label for="notes{{ $transaction->id }}" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="notes" id="notes{{ $transaction->id }}" rows="3"
                                                        class="form-control" required
                                                        placeholder="Contoh: Stok sedang kosong..."></textarea>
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

                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada transaksi ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($transactions->count() > 0)
                <tfoot class="table-success">
                    <tr>
                        <th colspan="4" class="text-end">Total Pendapatan (Non-Batal)</th>
                        <th class="text-end fs-5">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</th>
                        <th colspan="4"></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection

<style>
@media print {
    .btn, .card-header form, .modal, .no-print { display: none !important; }
    .card { border: 1px solid #dee2e6 !important; break-inside: avoid; }
}
</style>
