@extends('layout.customer')

@section('title', 'Produk - Toko Kita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Produk Tersedia</h2>
    <a href="{{ route('customer.cart.index') }}" class="btn btn-success position-relative" id="cartLink">
        <i class="bi bi-cart"></i> Keranjang
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge" style="{{ count(session('cart', [])) == 0 ? 'display:none' : '' }}">
            {{ array_sum(array_column(session('cart', []), 'qty')) }}
        </span>
    </a>
</div>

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
                        <div class="d-flex gap-2 justify-content-center align-items-center">
                            <div class="input-group input-group-sm" style="width:130px">
                                <input type="number" class="form-control text-center qty-input"
                                    value="1" min="1" max="{{ $product->stock }}"
                                    data-product-id="{{ $product->id }}"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <button type="button" class="btn btn-success add-to-cart-btn"
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                        </div>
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

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var productId = this.dataset.productId;
            var productName = this.dataset.productName;
            var qtyInput = document.querySelector('.qty-input[data-product-id="' + productId + '"]');
            var qty = qtyInput ? parseInt(qtyInput.value) : 1;
            var originalHtml = this.innerHTML;

            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            this.disabled = true;

            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('qty', qty);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("customer.cart.add") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                btn.innerHTML = originalHtml;
                btn.disabled = false;

                if (data.success) {
                    btn.innerHTML = '<i class="bi bi-check-lg"></i>';
                    setTimeout(function() { btn.innerHTML = originalHtml; }, 1000);

                    var badge = document.getElementById('cartBadge');
                    badge.textContent = data.total_items;
                    badge.style.display = '';

                    showToast(productName + ' ditambahkan ke keranjang', 'success');
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .catch(function() {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                showToast('Terjadi kesalahan, coba lagi.', 'danger');
            });
        });
    });

    function showToast(message, type) {
        var container = document.getElementById('toastContainer');
        var toastId = 'toast' + Date.now();
        var bgClass = type === 'success' ? 'bg-success' : 'bg-danger';

        var toastHtml = '<div id="' + toastId + '" class="toast align-items-center text-white ' + bgClass + ' border-0" role="alert">' +
            '<div class="d-flex">' +
            '<div class="toast-body">' + message + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
            '</div></div>';

        container.insertAdjacentHTML('beforeend', toastHtml);
        var toastEl = document.getElementById(toastId);
        var toast = new bootstrap.Toast(toastEl, { delay: 2000 });
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', function() { toastEl.remove(); });
    }
</script>
@endpush