<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Barcode (untuk scan PDT)</label>
            <input type="text" name="barcode" class="form-control"
                value="{{ $product->barcode }}" placeholder="Kosongkan jika tidak pakai barcode">
        </div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control"
                value="{{ $product->name }}">
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <input type="text" name="unit" class="form-control"
                value="{{ $product->unit }}">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="purchase_price" class="form-control"
                value="{{ $product->purchase_price }}">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="selling_price" class="form-control"
                value="{{ $product->selling_price }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control"
                value="{{ $product->stock }}">
        </div>

        <div class="mb-3">
            <label>Distributor</label>
            <select name="distributor_id" class="form-select" required>
                <option value="">-- Pilih Distributor --</option>
                @foreach($distributors as $distributor)
                    <option value="{{ $distributor->id }}"
                        {{ $product->distributor_id == $distributor->id ? 'selected' : '' }}>
                        {{ $distributor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">
            Update
        </button>

    </form>

</div>

</body>
</html>