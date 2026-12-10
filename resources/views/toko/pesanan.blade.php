@extends('layouts.toko')

@section('isi')
<h3>Pesanan Saya</h3>
<hr>

@if(count($pesanan) == 0)
    <p>Anda belum pernah memesan.</p>
@endif

@foreach($pesanan as $p)
<?php $detail = \App\Models\DetailPenjualan::where('penjualan_id', $p->id)->get(); ?>
<div class="card mb-3">
    <div class="card-header">
        {{ $p->kode_penjualan }} - {{ date('d-m-Y H:i', strtotime($p->created_at)) }}
    </div>
    <div class="card-body">
        <table class="table table-sm">
            @foreach($detail as $d)
            <?php $produk = \App\Models\Produk::find($d->produk_id); ?>
            <tr>
                <td>
                    @if($produk != null)
                        {{ $produk->nama_produk }}
                    @else
                        (produk sudah dihapus)
                    @endif
                </td>
                <td>{{ $d->jumlah }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <th colspan="2">Total</th>
                <th>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</th>
            </tr>
        </table>
        <small>Dikirim ke: {{ $p->alamat_kirim }}</small>
    </div>
</div>
@endforeach
@endsection
