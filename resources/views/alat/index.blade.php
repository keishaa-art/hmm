<div class="d-flex justify-content-between">
    <h4>Data Alat</h4>
    <a href="{{ route('alat.create') }}" class="btn btn-primary">
        Tambah Data
    </a>
</div>

{{-- 🔥 LOG (muncul 1x doang) --}}
@if(session('log'))
    <div class="alert alert-success mt-3">
        @foreach (session('log') as $l)
            <div>{{ $l }}</div>
        @endforeach
    </div>
@endif

<table class="mt-3 table">
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Alat</th>
            <th>Deskripsi</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($alat as $no => $a)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $a->nama_alat }}</td>
            <td>{{ $a->deskripsi }}</td>
            <td>{{ $a->kondisi }}</td>
            <td>{{ $a->status }}</td>
            <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
            <td>
                <form action="{{ route('alat.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')

                    <a href="{{ route('alat.edit', $a->id) }}" class="btn btn-warning">Edit</a>
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>