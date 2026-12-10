@extends('layouts.admin')

@section('isi')
<h3>Edit Supplier</h3>
<hr>

<form action="/admin/supplier/update/{{ $supplier->id }}" method="POST" style="max-width: 500px;">
    @csrf
    <div class="mb-3">
        <label>Nama Supplier</label>
        <input type="text" name="nama_supplier" class="form-control" value="{{ $supplier->nama_supplier }}">
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telepon" class="form-control" value="{{ $supplier->telepon }}">
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control">{{ $supplier->alamat }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/admin/supplier" class="btn btn-secondary">Kembali</a>
</form>
@endsection
