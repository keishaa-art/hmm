<div class="d-flex">
    Edit Data
</div>

<form action="{{ route('alat.update', $alat->id)}}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="nama_alat">Nama Alat</label>
        <input type="text" class="form-control" name="nama_alat" value="{{ $alat->nama_alat }}" required>
    </div>
    <div class="form-group mt-3">
        <label for="deskripsi">Deskripsi</label>
        <input type="text" class="form-control" name="deskripsi" value="{{ $alat->deskripsi }}" required>
    </div>
    <div class="form-group mt-3">
        <label for="kondisi">Kondisi</label>
        <select name="kondisi" id="kondisi" class="form-control" required>
           <option value="baik" {{ $alat->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
           <option value="rusak" {{ $alat->kondisi == 'rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
    </div>
    <div class="form-group mt-3">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="dipinjam" {{ $alat->status == 'dipinjam' ? 'selected' : ''}}>Dipinjam</option>
            <option value="tersedia" {{ $alat->status == 'tersedia' ? 'selected' : ''}}>Tersedia</option>
        </select>
    </div>
   <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" class="form-control" required>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" {{ $alat->id_kategori == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

    <button type="submit" class="btn btn-success mt-3">Simpan</button>
    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
</form>