<div class="d-flex justify-content-between">
    <h4>Data Peminjaman</h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Tambah Data</a>
</div>

{{-- ✅ LOG --}}
@if(session('log'))
    <div class="alert alert-success mt-3">
        @foreach (session('log') as $l)
            <div>{{ $l }}</div>
        @endforeach
    </div>

    @php
        session()->forget('log');
    @endphp
@endif

<table class="table mt-3">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($peminjaman as $no => $p)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $p->nama_peminjam }}</td>
            <td>{{ $p->alat->nama_alat ?? '-' }}</td>
            <td>{{ $p->tgl_pinjam }}</td>
            <td>{{ $p->tgl_kembali }}</td>
            <td>{{ $p->kondisi }}</td>
            <td>{{ $p->status }}</td>
            <td>
                <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')

                    <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-warning">Edit</a>
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    <button onclick="window.print()" class="btn btn-success">
        Cetak Laporan
    </button>
</div>










<!-- <div class="d-flex">
    <h4>Data Peminjaman</h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Tambah Data</a>
</div>


<table class="table mt-3">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($peminjaman as $no => $p)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $p->nama_peminjam }}</td>
            <td>{{ $p->alat->nama_alat ?? '-' }}</td>
            <td>{{ $p->tgl_pinjam }}</td>
            <td>{{ $p->tgl_kembali }}</td>
            <td>{{ $p->kondisi }}</td>
            <td>{{ $p->status }}</td>
            <td>
                <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')

                    <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-warning">Edit</a>
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<button onclick="window.print()" class="btn btn-success mb-3">
    Cetak Laporan
</button> -->