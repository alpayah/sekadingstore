@extends('layouts.toko')

@section('isi')
<h3>Daftar Produk</h3>
<hr>

<form action="/" method="GET" class="mb-3">
    <input type="text" name="cari" placeholder="Cari produk" value="{{ request('cari') }}">
    <select name="kategori">
        <option value="">Semua Kategori</option>
        @foreach($kategori as $k)
            @if(request('kategori') == $k->id)
                <option value="{{ $k->id }}" selected>{{ $k->nama_kategori }}</option>
            @else
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endif
        @endforeach
    </select>
    <button type="submit">Cari</button>
</form>

<div class="row">
    @foreach($produk as $p)
    <?php $kat = \App\Models\Kategori::find($p->kategori_id); ?>
    <div class="col-md-3 mb-3">
        <div class="card">
            @if($p->gambar != null)
                <img src="{{ asset('gambar/' . $p->gambar) }}" class="gambar-produk">
            @else
                <div class="tanpa-gambar">Tidak ada gambar</div>
            @endif
            <div class="card-body">
                <h5>{{ $p->nama_produk }}</h5>
                <p class="mb-1">Kategori: {{ $kat->nama_kategori }}</p>
                <p class="mb-1">Harga: Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                <p>Stok: {{ $p->stok }}</p>
                <a href="/produk/{{ $p->id }}" class="btn btn-primary btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if(count($produk) == 0)
    <p>Produk tidak ditemukan.</p>
@endif
@endsection
