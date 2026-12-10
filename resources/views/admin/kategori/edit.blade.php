@extends('layouts.admin')

@section('isi')
<h3>Edit Kategori</h3>
<hr>

<form action="/admin/kategori/update/{{ $kategori->id }}" method="POST" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="{{ $kategori->nama_kategori }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/admin/kategori" class="btn btn-secondary">Kembali</a>
</form>
@endsection
