@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-bag"></i> Pesanan Manual</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.history') }}" class="btn btn-outline-primary">
            <i class="bi bi-clock-history"></i> Riwayat Pesanan
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

<form id="orderForm" action="{{ route('admin.orders.store') }}" method="POST">
    @csrf

    <div class="row">
        {{-- KIRI: Daftar Produk --}}
        <div class="col-md-7 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> Pilih Produk</h5>
                    <input type="text" id="searchProduk" class="form-control form-control-sm w-auto" placeholder="Cari produk..." style="min-width: 200px;">
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="row g-2" id="productList">
                        @foreach($products as $product)
                        <div class="col-md-4 col-6 product-card"
                            data-id="{{ $product->id }}"
                            data-nama="{{ $product->name }}"
                            data-harga="{{ $product->selling_price }}"
                            data-stok="{{ $product->stock }}"
                            data-unit="{{ $product->unit }}"
                            data-barcode="{{ $product->barcode ?? '' }}">
                            <div class="card border h-100" style="cursor: pointer;">
                                <div class="card-body p-2 text-center">
                                    @if($product->barcode)
                                        <small class="text-muted d-block" style="font-size:10px;">{{ $product->barcode }}</small>
                                    @endif
                                    <div class="fw-bold small">{{ $product->name }}</div>
                                    <div class="text-primary fw-bold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                                    <small class="text-muted">Stok: {{ $product->stock }} {{ $product->unit }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: Keranjang --}}
        <div class="col-md-5 mb-3">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-cart3"></i> Keranjang</h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary" id="itemCount">0 item</span>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()" title="Kosongkan keranjang">
                            <i class="bi bi-cart-x"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2" style="max-height: 350px; overflow-y: auto;" id="cartItems">
                    <p class="text-muted text-center mb-0" id="emptyCart">Belum ada item dalam keranjang</p>
                </div>
            </div>

            <div class="card bg-light mb-3">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5 fw-bold">Total:</span>
                        <span class="fs-4 fw-bold text-primary" id="totalDisplay">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <label class="form-label fw-bold">Catatan (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Tambahkan catatan pesanan..."></textarea>
                </div>
            </div>

            <button type="submit" id="btnSubmit" class="btn btn-success btn-lg w-100" disabled>
                <i class="bi bi-check-circle"></i> Buat Pesanan
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    let cart = [];
    let totalHarga = 0;

    // ===== KLIK PRODUK =====
    document.querySelectorAll('.product-card').forEach(function(card) {
        card.addEventListener('click', function() {
            const id = parseInt(this.dataset.id);
            const nama = this.dataset.nama;
            const harga = parseInt(this.dataset.harga);
            const stok = parseInt(this.dataset.stok);
            const unit = this.dataset.unit;
            const barcode = this.dataset.barcode;

            const existing = cart.find(function(item) { return item.product_id === id; });
            if (existing) {
                if (existing.qty >= stok) {
                    alert('Stok ' + nama + ' tidak mencukupi! Stok tersedia: ' + stok + ' ' + unit);
                    return;
                }
                existing.qty++;
            } else {
                cart.push({ product_id: id, nama: nama, harga: harga, qty: 1, stok: stok, unit: unit, barcode: barcode });
            }
            renderCart();
        });
    });

    // ===== RENDER CART =====
    function renderCart() {
        const container = document.getElementById('cartItems');
        let html = '';
        totalHarga = 0;

        cart.forEach(function(item, index) {
            const subtotal = item.harga * item.qty;
            totalHarga += subtotal;
            html += '<div class="d-flex justify-content-between align-items-center border-bottom py-2">' +
                '<div class="flex-grow-1 me-2">' +
                (item.barcode ? '<small class="text-muted" style="font-size:10px;">' + item.barcode + '</small><br>' : '') +
                '<div class="fw-medium small">' + item.nama + '</div>' +
                '<small class="text-muted">Rp ' + formatRupiah(item.harga) + ' x ' + item.qty + ' ' + item.unit + '</small>' +
                '</div>' +
                '<div class="text-end" style="min-width: 130px;">' +
                '<div class="fw-bold small">Rp ' + formatRupiah(subtotal) + '</div>' +
                '<div class="d-flex gap-1 justify-content-end mt-1">' +
                '<button type="button" onclick="ubahQty(' + index + ', -1)" class="btn btn-sm btn-outline-danger py-0 px-1">&minus;</button>' +
                '<span class="fw-bold px-1">' + item.qty + '</span>' +
                '<button type="button" onclick="ubahQty(' + index + ', 1)" class="btn btn-sm btn-outline-success py-0 px-1"' + (item.qty >= item.stok ? ' disabled' : '') + '>+</button>' +
                '<button type="button" onclick="hapusItem(' + index + ')" class="btn btn-sm btn-outline-secondary py-0 px-1" title="Hapus item">&times;</button>' +
                '</div>' +
                '</div>' +
                '</div>';
        });

        container.innerHTML = cart.length === 0
            ? '<p class="text-muted text-center mb-0" id="emptyCart">Belum ada item dalam keranjang</p>'
            : html;

        const itemCount = cart.reduce(function(sum, item) { return sum + item.qty; }, 0);
        document.getElementById('itemCount').textContent = itemCount + ' item';
        document.getElementById('totalDisplay').textContent = 'Rp ' + formatRupiah(totalHarga);
        document.getElementById('btnSubmit').disabled = cart.length === 0;
    }

    function ubahQty(index, delta) {
        const item = cart[index];
        const baru = item.qty + delta;
        if (baru < 1) {
            hapusItem(index);
            return;
        }
        if (baru > item.stok) {
            alert('Stok ' + item.nama + ' tidak mencukupi! Maksimal: ' + item.stok + ' ' + item.unit);
            return;
        }
        item.qty = baru;
        renderCart();
    }

    function hapusItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        if (!confirm('Kosongkan semua item dari keranjang?')) return;
        cart = [];
        renderCart();
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // ===== SUBMIT FORM =====
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal satu produk!');
            return;
        }

        cart.forEach(function(item, i) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + i + '][product_id]';
            input.value = item.product_id;
            this.appendChild(input);

            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + i + '][qty]';
            input.value = item.qty;
            this.appendChild(input);
        });
    });

    // ===== SEARCH PRODUK =====
    document.getElementById('searchProduk').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(function(card) {
            const nama = card.dataset.nama.toLowerCase();
            const barcode = card.dataset.barcode.toLowerCase();
            card.style.display = (nama.includes(keyword) || barcode.includes(keyword)) ? '' : 'none';
        });
    });
</script>
@endpush

<style>
    .product-card .card:hover {
        border-color: #0d6efd !important;
        background-color: #f0f7ff;
        cursor: pointer;
    }
</style>
