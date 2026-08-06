@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Riwayat Pesanan</h2>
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
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Pembayaran</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->product_name ?? 'Produk dihapus' }}</td>
                            <td class="text-center">{{ $order->qty }}</td>
                            <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($order->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif ($order->status === 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                                @if ($order->status === 'cancelled' && $order->notes)
                                    <br>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 mt-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#notesModal{{ $order->id }}">
                                        <small><i class="bi bi-info-circle"></i> Alasan</small>
                                    </button>
                                @endif
                            </td>
                            <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                @if ($order->payment && $order->payment->status === 'verified')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle-fill"></i> Lunas
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        {{ $order->payment->payment_method === 'qris' ? 'QRIS' : ($order->payment->payment_method === 'transfer' ? 'Transfer' : 'Tunai') }}
                                    </small>
                                @elseif ($order->status === 'confirmed')
                                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($order->status === 'pending')
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal{{ $order->id }}">
                                        <i class="bi bi-x-circle"></i> Batalkan
                                    </button>
                                @elseif ($order->status === 'confirmed' && (!$order->payment || $order->payment->status !== 'verified'))
                                    <a href="{{ route('admin.orders.payment', $order) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-credit-card"></i> Bayar
                                    </a>
                                @elseif ($order->payment && $order->payment->status === 'verified')
                                    <a href="{{ route('admin.payments.receipt', $order->payment) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        target="_blank">
                                        <i class="bi bi-receipt"></i> Kwitansi
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>

                        @if ($order->status === 'pending')
                            <div class="modal fade" id="cancelModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Batalkan Pesanan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2">Pesanan: <strong>{{ $order->product_name ?? '-' }}</strong></p>
                                                <div class="mb-3">
                                                    <label for="notes{{ $order->id }}" class="form-label">Alasan pembatalan <span class="text-danger">*</span></label>
                                                    <textarea name="notes" id="notes{{ $order->id }}" rows="3"
                                                        class="form-control" required
                                                        placeholder="Contoh: Stok sedang kosong..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($order->status === 'cancelled' && $order->notes)
                            <div class="modal fade" id="notesModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Alasan Penolakan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1">Pesanan: <strong>{{ $order->product_name ?? '-' }}</strong></p>
                                            <hr>
                                            <p class="mb-0">{{ $order->notes }}</p>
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
                            <td colspan="9" class="text-center text-muted py-4">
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
