<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Tambah Produk</h2>

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Barcode (untuk scan PDT)</label>
            <input type="text" name="barcode" class="form-control" placeholder="Kosongkan jika tidak pakai barcode">
        </div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <input type="text" name="unit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="purchase_price" class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="selling_price" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control">
        </div>

        <div class="mb-3">
            <label>Distributor</label>
            <select name="distributor_id" class="form-select" required>
                <option value="">-- Pilih Distributor --</option>
                @foreach($distributors as $distributor)
                    <option value="{{ $distributor->id }}">{{ $distributor->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>