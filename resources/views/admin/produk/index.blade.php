@extends('layouts.admin')

@section('isi')
<h3>Data Produk</h3>
<hr>

<a href="/admin/produk/tambah" class="btn btn-primary mb-3">Tambah Produk</a>

<form action="/admin/produk" method="GET" class="mb-3">
    <input type="text" name="cari" placeholder="Cari nama produk" value="{{ request('cari') }}">
    <select name="kategori">
        <option value="">Semua Kategori</option>
        @foreach($kategori as $k)
            @if(request('kategori') == $k->id)
                <option value="{{ $k->id }}" selected>{{ $k->nama_kategori }}</option>
            @else
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endif
        @endforeach
    </select>
    <button type="submit">Cari</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Supplier</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($produk as $p)
    <?php
        // ambil nama kategori dan supplier
        $kat = \App\Models\Kategori::find($p->kategori_id);
        $sup = \App\Models\Supplier::find($p->supplier_id);
    ?>
    <tr>
        <td>{{ $no++ }}</td>
        <td>
            @if($p->gambar != null)
                <img src="{{ asset('gambar/' . $p->gambar) }}" class="gambar-kecil">
            @else
                -
            @endif
        </td>
        <td>{{ $p->nama_produk }}</td>
        <td>{{ $kat->nama_kategori }}</td>
        <td>{{ $sup->nama_supplier }}</td>
        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
        <td>{{ $p->stok }}</td>
        <td>
            <a href="/admin/produk/edit/{{ $p->id }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="/admin/produk/hapus/{{ $p->id }}" method="POST" style="display:inline;" onsubmit="return konfirmasiHapus()">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    @if(count($produk) == 0)
    <tr>
        <td colspan="8">Data tidak ditemukan</td>
    </tr>
    @endif
</table>
@endsection
