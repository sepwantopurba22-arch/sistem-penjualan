<!DOCTYPE html>
<html>
<head>
    <title>Data Distributor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Distributor</h2>

<a href="{{ route('admin.distributors.create') }}">
    Tambah Distributor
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

    @foreach($distributors as $distributor)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $distributor->name }}</td>
        <td>{{ $distributor->phone }}</td>
        <td>{{ $distributor->address }}</td>
        <td>{{ $distributor->creator->name ?? '-' }}</td>
        <td>

            <a href="{{ route('admin.distributors.edit',$distributor->id) }}">
                Edit
            </a>

            <form action="{{ route('admin.distributors.destroy',$distributor->id) }}"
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