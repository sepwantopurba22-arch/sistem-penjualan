<h2>Tambah Distributor</h2>

<form action="{{ route('admin.distributors.store') }}" method="POST">
    @csrf

    <p>
        Nama Distributor
        <input type="text" name="name">
    </p>

    <p>
        Telepon
        <input type="text" name="phone">
    </p>

    <p>
        Alamat
        <textarea name="address"></textarea>
    </p>

    <button type="submit">
        Simpan
    </button>

<a href="{{ route('admin.distributors.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

</form>