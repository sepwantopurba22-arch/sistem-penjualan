@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Verifikasi Pembayaran</h2>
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
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th class="text-end">Total Pesanan</th>
                        <th class="text-end">Jumlah Bayar</th>
                        <th class="text-center">Metode</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Bukti</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center" width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                    @php
                        if ($payment->transaction) {
                            $customerUser = $payment->transaction->user;
                            $customerName = $customerUser->name ?? '-';
                            $productName = $payment->transaction->orders->pluck('product.name')->filter()->implode(', ');
                            $orderTotal = $payment->transaction->total;
                        } else {
                            $customerUser = $payment->order->user;
                            $customerName = $customerUser->name ?? '-';
                            $productName = $payment->order->product->name ?? '-';
                            $orderTotal = $payment->order->total;
                        }
                    @endphp
                        <tr class="{{ $payment->status === 'pending' ? 'table-warning' : '' }}">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                {{ $customerName }}
                            </td>
                            <td>{{ $productName }}</td>
                            <td class="text-end">Rp {{ number_format($orderTotal, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($payment->payment_method === 'transfer')
                                    <span class="badge bg-info">Transfer</span>
                                @elseif ($payment->payment_method === 'edc')
                                    <span class="badge bg-primary">EDC</span>
                                @elseif ($payment->payment_method === 'qris')
                                    <span class="badge bg-success">QRIS</span>
                                @else
                                    <span class="badge bg-secondary">Tunai</span>
                                @endif
                                @if ($payment->payment_method === 'edc' && $payment->approval_code)
                                    <br><small class="text-muted">Approval: {{ $payment->approval_code }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif ($payment->status === 'verified')
                                    <span class="badge bg-success">Terverifikasi</span>
                                    <br><small class="text-muted">{{ $payment->verifier->name ?? '-' }}</small>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                    <br><small class="text-muted">{{ $payment->verifier->name ?? '-' }}</small>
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
                            <td class="text-center">
                                @if ($payment->proof)
                                    <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                @if ($payment->status === 'pending')
                                    <form action="{{ route('admin.payments.verify', $payment) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Verifikasi pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Verifikasi
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $payment->id }}">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                @elseif ($payment->status === 'verified')
                                    <a href="{{ route('admin.payments.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-printer"></i> Cetak Kwitansi
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>

                        @if ($payment->status === 'pending')
                            <div class="modal fade" id="rejectModal{{ $payment->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Pembayaran</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2">Pembayaran oleh <strong>{{ $customerName }}</strong></p>
                                                <div class="mb-3">
                                                    <label for="notes{{ $payment->id }}" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="notes" id="notes{{ $payment->id }}" rows="3"
                                                        class="form-control" required
                                                        placeholder="Contoh: Bukti tidak jelas, jumlah tidak sesuai..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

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

                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection