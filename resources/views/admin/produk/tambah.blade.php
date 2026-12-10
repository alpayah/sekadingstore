@extends('layouts.admin')

@section('isi')
<h3>Tambah Produk</h3>
<hr>

<form action="/admin/produk/simpan" method="POST" enctype="multipart/form-data" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}">
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select">
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-select">
            <option value="">-- Pilih Supplier --</option>
            @foreach($supplier as $s)
                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ old('stok') }}">
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
    </div>
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewGambar(this)">
        <img id="preview" src="" style="display:none; width:150px;" class="mt-2">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/produk" class="btn btn-secondary">Kembali</a>
</form>
@endsection
