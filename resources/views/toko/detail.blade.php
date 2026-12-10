@extends('layouts.toko')

@section('isi')
<a href="/" class="btn btn-secondary btn-sm mb-3">Kembali</a>

<div class="row">
    <div class="col-md-4">
        @if($produk->gambar != null)
            <img src="{{ asset('gambar/' . $produk->gambar) }}" class="img-fluid">
        @else
            <div class="tanpa-gambar">Tidak ada gambar</div>
        @endif
    </div>
    <div class="col-md-8">
        <h3>{{ $produk->nama_produk }}</h3>
        <p>Kategori: {{ $kategori->nama_kategori }}</p>
        <p>Harga: Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
        <p>Stok: {{ $produk->stok }}</p>
        <p>{{ $produk->deskripsi }}</p>

        @if($produk->stok > 0)
            <form action="/keranjang/tambah" method="POST">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                Jumlah: <input type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" style="width: 80px;">
                <button type="submit" class="btn btn-primary btn-sm">Tambah ke Keranjang</button>
            </form>
        @else
            <p class="text-danger">Stok habis</p>
        @endif
    </div>
</div>
@endsection
