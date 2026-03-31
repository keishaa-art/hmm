<div class="d-flex">
    <h4>Tambah Data</h4>
</div>

<form action="{{ route('kategori.store') }}"method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_kategori">Nama Kategori</label>
        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success mt-3">Simpan</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
</form>