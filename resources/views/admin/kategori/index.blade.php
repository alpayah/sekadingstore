@extends('layouts.admin')

@section('isi')
<h3>Data Kategori</h3>
<hr>

<a href="/admin/kategori/tambah" class="btn btn-primary mb-3">Tambah Kategori</a>

<form action="/admin/kategori" method="GET" class="mb-3">
    <input type="text" name="cari" placeholder="Cari kategori" value="{{ request('cari') }}">
    <button type="submit">Cari</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Jumlah Produk</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($kategori as $k)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $k->nama_kategori }}</td>
        <td>{{ count(\App\Models\Produk::where('kategori_id', $k->id)->get()) }}</td>
        <td>
            <a href="/admin/kategori/edit/{{ $k->id }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="/admin/kategori/hapus/{{ $k->id }}" method="POST" style="display:inline;" onsubmit="return konfirmasiHapus()">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    @if(count($kategori) == 0)
    <tr>
        <td colspan="4">Data tidak ditemukan</td>
    </tr>
    @endif
</table>
@endsection
