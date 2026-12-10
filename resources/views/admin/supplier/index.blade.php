@extends('layouts.admin')

@section('isi')
<h3>Data Supplier</h3>
<hr>

<a href="/admin/supplier/tambah" class="btn btn-primary mb-3">Tambah Supplier</a>

<form action="/admin/supplier" method="GET" class="mb-3">
    <input type="text" name="cari" placeholder="Cari supplier" value="{{ request('cari') }}">
    <button type="submit">Cari</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Supplier</th>
        <th>Telepon</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($supplier as $s)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $s->nama_supplier }}</td>
        <td>{{ $s->telepon }}</td>
        <td>{{ $s->alamat }}</td>
        <td>
            <a href="/admin/supplier/edit/{{ $s->id }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="/admin/supplier/hapus/{{ $s->id }}" method="POST" style="display:inline;" onsubmit="return konfirmasiHapus()">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    @if(count($supplier) == 0)
    <tr>
        <td colspan="5">Data tidak ditemukan</td>
    </tr>
    @endif
</table>
@endsection
