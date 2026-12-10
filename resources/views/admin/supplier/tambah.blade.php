@extends('layouts.admin')

@section('isi')
<h3>Tambah Supplier</h3>
<hr>

<form action="/admin/supplier/simpan" method="POST" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Supplier</label>
        <input type="text" name="nama_supplier" class="form-control" value="{{ old('nama_supplier') }}">
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/supplier" class="btn btn-secondary">Kembali</a>
</form>
@endsection
