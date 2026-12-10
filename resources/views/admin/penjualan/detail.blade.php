@extends('layouts.admin')

@section('isi')
<h3>Detail Penjualan</h3>
<hr>

<table class="table table-bordered" style="max-width: 600px;">
    <tr><th>Kode</th><td>{{ $penjualan->kode_penjualan }}</td></tr>
    <tr><th>Tanggal</th><td>{{ date('d-m-Y H:i', strtotime($penjualan->created_at)) }}</td></tr>
    <tr><th>Pembeli</th><td>{{ $pembeli->name }} ({{ $pembeli->email }})</td></tr>
    <tr><th>Alamat Kirim</th><td>{{ $penjualan->alamat_kirim }}</td></tr>
</table>

<h5>Barang yang Dibeli</h5>
<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($detail as $d)
    <?php $produk = \App\Models\Produk::find($d->produk_id); ?>
    <tr>
        <td>{{ $no++ }}</td>
        <td>
            @if($produk != null)
                {{ $produk->nama_produk }}
            @else
                (produk sudah dihapus)
            @endif
        </td>
        <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
    </tr>
    @endforeach
    <tr>
        <th colspan="4">Total</th>
        <th>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</th>
    </tr>
</table>

<a href="/admin/penjualan" class="btn btn-secondary">Kembali</a>
@endsection
