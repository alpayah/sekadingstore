@extends('layouts.admin')

@section('isi')
<h3>Edit Produk</h3>
<hr>

<form action="/admin/produk/update/{{ $produk->id }}" method="POST" enctype="multipart/form-data" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}">
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select">
            @foreach($kategori as $k)
                @if($k->id == $produk->kategori_id)
                    <option value="{{ $k->id }}" selected>{{ $k->nama_kategori }}</option>
                @else
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-select">
            @foreach($supplier as $s)
                @if($s->id == $produk->supplier_id)
                    <option value="{{ $s->id }}" selected>{{ $s->nama_supplier }}</option>
                @else
                    <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}">
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $produk->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label>Gambar</label><br>
        @if($produk->gambar != null)
            <img src="{{ asset('gambar/' . $produk->gambar) }}" style="width:150px;" class="mb-2"><br>
        @endif
        <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewGambar(this)">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
        <img id="preview" src="" style="display:none; width:150px;" class="mt-2">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/admin/produk" class="btn btn-secondary">Kembali</a>
</form>
@endsection
