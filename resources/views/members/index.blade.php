<!DOCTYPE html>
<html>
<head>
    <title>Data Member(Pelanggan)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Member</h2>

<a href="{{ route('admin.members.create') }}">
    Tambah Member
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

    @foreach($members as $member)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $member->name }}</td>
        <td>{{ $member->phone }}</td>
        <td>{{ $member->address }}</td>
        <td>{{ $member->creator->name ?? '-' }}</td>
        <td>

            <a href="{{ route('admin.members.edit',$member->id) }}">
                Edit
            </a>

            <form action="{{ route('admin.members.destroy',$member->id) }}"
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