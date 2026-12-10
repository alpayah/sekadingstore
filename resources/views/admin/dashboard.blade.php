@extends('layouts.admin')

@section('isi')
<h3>Dashboard</h3>
<p>Selamat datang, {{ session('nama') }}</p>
<hr>

<table class="table table-bordered" style="max-width: 500px;">
    <tr>
        <th>Jumlah Produk</th>
        <td>{{ $jumlahProduk }}</td>
    </tr>
    <tr>
        <th>Jumlah Kategori</th>
        <td>{{ $jumlahKategori }}</td>
    </tr>
    <tr>
        <th>Jumlah Supplier</th>
        <td>{{ $jumlahSupplier }}</td>
    </tr>
    <tr>
        <th>Jumlah Penjualan</th>
        <td>{{ $jumlahPenjualan }}</td>
    </tr>
    <tr>
        <th>Total Pendapatan</th>
        <td>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
    </tr>
</table>
@endsection
