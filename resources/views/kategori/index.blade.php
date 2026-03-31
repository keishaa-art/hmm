<div class="d-flex justify-content-between">
    <h4>Data Kategori</h4>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        Tambah Data
    </a>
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

<table class="mt-3 table">
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kategori as $no => $k)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>
                <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')

                    <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning">Edit</a>
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>   





   
   
   
   <!-- <div class="d-flex">
        <h4>Data</h4>
    </div>
    <div class="d-flex">
        <a href="{{ route('kategori.create') }}" class="ml-auto">
            <button class="btn btn-primary">Tambah Data</button>
        </a>
    </div>

    <table class="mt-3 table">
        <thead>
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Nama Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $no => $kategori)
            <tr>
                <td> {{ $no + 1 }} </td>
                <td> {{$kategori->nama_kategori}} </td>
                <td>
                    <form action="{{ route('kategori.destroy', $kategori->id) }}" method="post" onsubmit="return confirm('Apakah anda ingin menghapus data ini?')">
                    <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
 -->
