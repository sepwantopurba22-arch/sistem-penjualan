@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Konfirmasi Pesanan</h2>
    <div>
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center" width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->user->name ?? 'Pengguna dihapus' }}</td>
                            <td>{{ $order->product->name ?? 'Produk dihapus' }}</td>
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
                                    @if ($order->notes)
                                        <br><small class="text-muted" title="{{ $order->notes }}">Lihat alasan</small>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                @if ($order->status === 'pending')
                                    <form action="{{ route('admin.orders.confirm', $order) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Konfirmasi pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal{{ $order->id }}">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                @elseif ($order->status === 'confirmed')
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Sudah dikonfirmasi</span>
                                @else
                                    @if ($order->notes)
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#notesModal{{ $order->id }}">
                                            <i class="bi bi-info-circle"></i> Alasan
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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
                                                <h5 class="modal-title">Tolak Pesanan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2">Pesanan: <strong>{{ $order->product->name ?? '-' }}</strong> oleh <strong>{{ $order->user->name ?? '-' }}</strong></p>
                                                <div class="mb-3">
                                                    <label for="notes{{ $order->id }}" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="notes" id="notes{{ $order->id }}" rows="3"
                                                        class="form-control" required
                                                        placeholder="Contoh: Stok sedang kosong, barang sedang tidak tersedia..."></textarea>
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

                        @if ($order->status === 'cancelled' && $order->notes)
                            <div class="modal fade" id="notesModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Alasan Penolakan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1">Pesanan: <strong>{{ $order->product->name ?? '-' }}</strong> oleh <strong>{{ $order->user->name ?? '-' }}</strong></p>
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