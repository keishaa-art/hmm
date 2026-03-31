<h4>Tambah Data Peminjaman</h4>

<form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Peminjam</label>
        <input type="text" name="nama_peminjam" class="form-control" required>
    </div>

    <div class="form-group mt-3">
        <label>Alat</label>
        <select name="id_alat" class="form-control" required>
            <option value="">Pilih Alat</option>
            @foreach ($alat as $a)
                <option value="{{ $a->id }}">{{ $a->nama_alat }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" class="form-control" required>
    </div>

    <div class="form-group mt-3">
        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" class="form-control" required>
    </div>

    <div class="form-group mt-3">
        <label>Kondisi</label>
        <select name="kondisi" class="form-control" required>
            <option value="baik">Baik</option>
            <option value="rusak">Rusak</option>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="belum kembali">Belum Kembali</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>

    <button class="btn btn-success mt-3">Simpan</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
   
</form>