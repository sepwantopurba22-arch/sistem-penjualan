<!DOCTYPE html>
<html>
<head>
    <title>Data Supplier(Warung)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Supplier</h2>

<a href="{{ route('admin.suppliers.create') }}">
    Tambah Suplier
</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Telepon</th>
        <th>Alamat</th>
        <th>Dibuat Oleh</th>
        <th>Aksi</th>
    </tr>

    @foreach($suppliers as $supplier)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $supplier->name }}</td>
        <td>{{ $supplier->phone }}</td>
        <td>{{ $supplier->address }}</td>
        <td>{{ $supplier->creator->name ?? '-' }}</td>
        <td>

            <a href="{{ route('admin.suppliers.edit',$supplier->id) }}">
                Edit
            </a>

            <form action="{{ route('admin.suppliers.destroy',$supplier->id) }}"
                method="POST"
                style="display:inline">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Hapus
                </button>
            </form>

        </td>
    </tr>
    @endforeach

</table>
</body>
</html>