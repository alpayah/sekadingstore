@extends('layouts.admin')

@section('isi')
<h3>Tambah Kategori</h3>
<hr>

<form action="/admin/kategori/simpan" method="POST" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/kategori" class="btn btn-secondary">Kembali</a>
</form>
@endsection
