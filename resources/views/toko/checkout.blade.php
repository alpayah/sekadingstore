@extends('layouts.toko')

@section('isi')
<h3>Checkout</h3>
<hr>

<h5>Ringkasan Pesanan</h5>
<table class="table table-bordered" style="max-width: 600px;">
    <tr>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>
    @foreach($keranjang as $k)
    <tr>
        <td>{{ $k['nama_produk'] }}</td>
        <td>{{ $k['jumlah'] }}</td>
        <td>Rp {{ number_format($k['harga'] * $k['jumlah'], 0, ',', '.') }}</td>
    </tr>
    @endforeach
    <tr>
        <th colspan="2">Total</th>
        <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
    </tr>
</table>

<form action="/checkout" method="POST" style="max-width: 600px;">
    @csrf
    <div class="mb-3">
        <label>Nama Penerima</label>
        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
    </div>
    <div class="mb-3">
        <label>Alamat Pengiriman</label>
        <textarea name="alamat_kirim" class="form-control">{{ $user->alamat }}</textarea>
    </div>
    <p>Pembayaran: Bayar di tempat (COD)</p>
    <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin membuat pesanan?')">Buat Pesanan</button>
</form>
@endsection
