<div class="d-flex">
    Tambah Data
</div>

<form action="{{ route('alat.store')}}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_alat">Nama Alat</label>
        <input type="text" class="form-control" name="nama_alat" id="nama_alat" required>
    </div>
    <div class="form-group mt-3">
        <label for="deskripsi">Deskripsi</label>
        <input type="text" class="form-control" name="deskripsi" id="deskripsi" required>
    </div>
    <div class="form-group mt-3">
        <label for="kondisi">Kondisi</label>
        <select name="kondisi" id="kondisi" class="form-control" required>
            <option value="baik">Baik</option>
            <option value="rusak">Rusak</option>
        </select>
    </div>
    <div class="form-group mt-3">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="dipinjam">Dipinjam</option>
            <option value="tersedia">Tersedia</option>
        </select>
    </div>
   <div class="form-group">
        <label for="id_kategori">Kategori</label>
        <select name="id_kategori" class="form-control" required>
            <option value="">Pilih Kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
   <div>

    <button type="submit" class="btn btn-success mt-3">Simpan</button>
    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
</form>