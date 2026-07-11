<h2>Tambah Member</h2>

<form action="{{ route('admin.members.store') }}" method="POST">
    @csrf

    <p>
        Nama Member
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