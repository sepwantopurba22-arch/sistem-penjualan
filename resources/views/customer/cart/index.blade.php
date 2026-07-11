@extends('layout.customer')

@section('title', 'Keranjang - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Keranjang Belanja</h2>
    <a href="{{ route('customer.products') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tambah Produk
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

@if (empty($cart))
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
            <h5>Keranjang belanja kosong</h5>
            <p class="mb-3">Belum ada produk yang ditambahkan.</p>
            <a href="{{ route('customer.products') }}" class="btn btn-success">
                <i class="bi bi-box-seam"></i> Mulai Belanja
            </a>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center" width="140">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center" width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $id => $item)
                            @php $product = $products->get($id); @endphp
                            @if ($product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-center">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('customer.cart.update') }}" method="POST" class="d-flex gap-1 justify-content-center">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $id }}">
                                            <input type="number" name="qty" value="{{ $item['qty'] }}"
                                                class="form-control form-control-sm text-center" style="width:70px"
                                                min="0" max="{{ $product->stock }}">
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                        <small class="text-muted">Stok: {{ $product->stock }}</small>
                                    </td>
                                    <td class="text-end fw-bold">
                                        Rp {{ number_format($product->selling_price * $item['qty'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('customer.cart.remove', $id) }}" method="POST"
                                            onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <span class="fs-5">Total Belanja:</span>
                <span class="fs-4 fw-bold text-success ms-2">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <form action="{{ route('customer.cart.checkout') }}" method="POST"
                onsubmit="return confirm('Konfirmasi pesanan? Stok akan langsung berkurang.')">
                @csrf
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-check-lg"></i> Checkout
                </button>
            </form>
        </div>
    </div>
@endif

@endsection