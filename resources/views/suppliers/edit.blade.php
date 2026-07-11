<!DOCTYPE html>
<html>
<head>
    <title>Edit Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Supplier</h2>

    <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Supplier</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $supplier->name }}">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ $supplier->phone }}">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="address"
                      class="form-control"
                      rows="3">{{ $supplier->address }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('admin.suppliers.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>