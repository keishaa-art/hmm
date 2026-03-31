<h4>Edit Data Peminjaman</h4>

<form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Peminjam</label>
        <input type="text" name="nama_peminjam" class="form-control" value="{{ $peminjaman->nama_peminjam }}" required>
    </div>

    <div class="form-group mt-3">
        <label>Alat</label>
        <select name="id_alat" class="form-control" required>
            @foreach ($alat as $a)
                <option value="{{ $a->id }}" {{ $peminjaman->id_alat == $a->id ? 'selected' : '' }}>
                    {{ $a->nama_alat }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" class="form-control" value="{{ $peminjaman->tgl_pinjam }}" required>
    </div>

    <div class="form-group mt-3">
        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" class="form-control" value="{{ $peminjaman->tgl_kembali }}" required>
    </div>

    <div class="form-group mt-3">
        <label>Kondisi</label>
        <select name="kondisi" class="form-control" required>
            <option value="baik" {{ $peminjaman->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
            <option value="rusak" {{ $peminjaman->kondisi == 'rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="belum kembali" {{ $peminjaman->status == 'belum kembali' ? 'selected' : '' }}>Belum Kembali</option>
            <option value="selesai" {{ $peminjaman->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
    </div>

    <button class="btn btn-success mt-3">Update</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
     @if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
</form>