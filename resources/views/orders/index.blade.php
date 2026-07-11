@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Produk Tersedia</h2>
    <a href="{{ route('admin.orders.history') }}" class="btn btn-outline-primary">
        <i class="bi bi-clock-history"></i> Riwayat Pesanan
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
        <div>{{ $errors->first('qty') ?? $errors->first('error') }}</div>
    </div>
@endif

<div class="row">
    @forelse ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">
                        Satuan: {{ $product->unit }}
                    </h6>
                    <div class="mb-2">
                        <span class="badge bg-success fs-6">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="card-text mb-1">
                        <small class="text-muted">
                            Stok: <strong>{{ $product->stock }}</strong>
                        </small>
                    </p>
                    <div class="mt-auto">
                        <button class="btn btn-primary w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#orderModal{{ $product->id }}"
                            {{ $product->stock < 1 ? 'disabled' : '' }}>
                            <i class="bi bi-cart-plus"></i>
                            {{ $product->stock < 1 ? 'Stok Habis' : 'Pesan' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="orderModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">Pesan {{ $product->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Harga Satuan</label>
                                <input type="text" class="form-control"
                                    value="Rp {{ number_format($product->selling_price, 0, ',', '.') }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="qty{{ $product->id }}" class="form-label">Jumlah</label>
                                <input type="number"
                                    class="form-control"
                                    id="qty{{ $product->id }}"
                                    name="qty"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    required>
                                <small class="text-muted">Stok tersedia: {{ $product->stock }}</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Total</label>
                                <input type="text" class="form-control fw-bold text-primary"
                                    id="total{{ $product->id }}"
                                    value="Rp {{ number_format($product->selling_price, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Konfirmasi Pesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('qty{{ $product->id }}')?.addEventListener('input', function() {
                const price = {{ $product->selling_price }};
                const qty = parseInt(this.value) || 0;
                const total = price * qty;
                document.getElementById('total{{ $product->id }}').value =
                    'Rp ' + total.toLocaleString('id-ID');
            });
        </script>
    @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">
                <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                <h5>Belum ada produk tersedia</h5>
            </div>
        </div>
    @endforelse
</div>

@endsection
