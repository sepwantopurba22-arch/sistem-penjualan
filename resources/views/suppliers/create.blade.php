<h2>Tambah Supplier</h2>

<form action="{{ route('admin.suppliers.store') }}" method="POST">
    @csrf

    <p>
        Nama Supplier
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

</form>