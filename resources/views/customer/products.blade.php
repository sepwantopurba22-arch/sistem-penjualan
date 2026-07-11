@extends('layout.customer')

@section('title', 'Produk - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Produk Tersedia</h2>
    <a href="{{ route('customer.cart.index') }}" class="btn btn-success position-relative">
        <i class="bi bi-cart"></i> Keranjang
        @if (count(session('cart', [])) > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ array_sum(array_column(session('cart', []), 'qty')) }}
            </span>
        @endif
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
                <div class="card-header bg-success text-white text-center py-3">
                    <h5 class="mb-0">{{ $product->name }}</h5>
                </div>
                <div class="card-body d-flex flex-column text-center">
                    <h3 class="text-success fw-bold mb-2">
                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                    </h3>
                    <p class="text-muted mb-1">Satuan: {{ $product->unit }}</p>
                    <p class="mb-3">
                        <small class="text-muted">Stok: <strong>{{ $product->stock }}</strong></small>
                    </p>
                    <div class="mt-auto">
                        <form action="{{ route('customer.cart.add') }}" method="POST" class="d-flex gap-2 justify-content-center">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group input-group-sm" style="width:130px">
                                <input type="number" name="qty" class="form-control text-center"
                                    value="1" min="1" max="{{ $product->stock }}"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <button type="submit" class="btn btn-success"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                        </form>
                        @if ($product->stock < 1)
                            <small class="text-danger">Stok Habis</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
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