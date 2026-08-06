<!DOCTYPE html>
<html>
<head>
    <title>Data Distributor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Distributor</h2>

<a href="{{ route('admin.distributors.create') }}"
    class="me-3">
    Tambah Distributor
</a>


<a href="{{ route('admin.dashboard') }}">
            Kembali
        </a>

<table class="table table-bordered table-hover" cellpadding="10">
    <thead class="table-primary">
        <tr>
            <th class="text-center" width="50">No</th>
            <th>Nama Distributor</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Produk</th>
            <th>Dibuat Oleh</th>
            <th class="text-center" width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach($distributors as $distributor)
    <tr>
        <td class="text-center">{{ $loop->iteration }}</td>
        <td>{{ $distributor->name }}</td>
        <td>{{ $distributor->phone }}</td>
        <td>{{ $distributor->address }}</td>
        <td>
            @if($distributor->products->count() > 0)
                <ul class="mb-0 ps-3">
                    @foreach($distributor->products as $product)
                        <li>{{ $product->name }} <span class="badge bg-secondary">{{ $product->stock }}</span></li>
                    @endforeach
                </ul>
            @else
                <span class="text-muted">-</span>
            @endif
        </td>
        <td>{{ $distributor->creator->name ?? '-' }}</td>
        <td class="text-center">

            <a href="{{ route('admin.distributors.edit',$distributor->id) }}" class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('admin.distributors.destroy',$distributor->id) }}"
                method="POST" class="d-inline"
                onsubmit="return confirm('Yakin ingin menghapus distributor ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">
                    Hapus
                </button>
            </form>

        </td>
    </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>