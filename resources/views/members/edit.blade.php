<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Member</h2>

    <form action="{{ route('admin.members.update', $member->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Member</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $member->name }}">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ $member->phone }}">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="address"
                      class="form-control"
                      rows="3">{{ $member->address }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('admin.members.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>