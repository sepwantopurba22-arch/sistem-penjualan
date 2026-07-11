@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Konfirmasi Pesanan</h2>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
        <i class="bi bi-cart-plus"></i> Pesan Produk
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
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Item</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center" width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="{{ $transaction->status === 'pending' ? 'table-warning' : '' }}">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('admin.transactions.show', $transaction) }}" class="fw-bold text-decoration-none">
                                    {{ $transaction->code }}
                                </a>
                            </td>
                            <td>{{ $transaction->user->name ?? '-' }}</td>
                            <td class="text-center">{{ $transaction->orders->count() }} item</td>
                            <td class="text-end fw-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($transaction->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif ($transaction->status === 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                    @if ($transaction->payment)
                                        <br>
                                        @if ($transaction->payment->status === 'pending')
                                            <span class="badge bg-info mt-1">Bayar Menunggu</span>
                                        @elseif ($transaction->payment->status === 'verified')
                                            <span class="badge bg-primary mt-1">Lunas</span>
                                        @else
                                            <span class="badge bg-danger mt-1">Bayar Ditolak</span>
                                        @endif
                                    @endif
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                    @if ($transaction->notes)
                                        <br>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#notesModal{{ $transaction->id }}">
                                            <small><i class="bi bi-info-circle"></i> Alasan</small>
                                        </button>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                @if ($transaction->status === 'pending')
                                    <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Konfirmasi semua pesanan dalam transaksi ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal{{ $transaction->id }}">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                @else
                                    <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                @endif
                            </td>
                        </tr>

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

                        @if ($transaction->status === 'cancelled' && $transaction->notes)
                            <div class="modal fade" id="notesModal{{ $transaction->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Alasan Penolakan</h5>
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

                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection