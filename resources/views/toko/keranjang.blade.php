@extends('layouts.toko')

@section('isi')
<h3>Keranjang Belanja</h3>
<hr>

@if(count($keranjang) == 0)
    <p>Keranjang masih kosong. <a href="/">Belanja sekarang</a></p>
@else
<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($keranjang as $k)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $k['nama_produk'] }}</td>
        <td>Rp {{ number_format($k['harga'], 0, ',', '.') }}</td>
        <td>
            <form action="/keranjang/update" method="POST">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $k['id'] }}">
                <input type="number" name="jumlah" value="{{ $k['jumlah'] }}" min="1" style="width: 70px;">
                <button type="submit" class="btn btn-sm btn-secondary">Ubah</button>
            </form>
        </td>
        <td>Rp {{ number_format($k['harga'] * $k['jumlah'], 0, ',', '.') }}</td>
        <td>
            <form action="/keranjang/hapus/{{ $k['id'] }}" method="POST" onsubmit="return konfirmasiHapus()">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    <tr>
        <th colspan="4">Total</th>
        <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
    </tr>
</table>

<a href="/" class="btn btn-secondary">Lanjut Belanja</a>
<a href="/checkout" class="btn btn-primary">Checkout</a>
@endif
@endsection
