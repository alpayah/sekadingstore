@extends('layouts.admin')

@section('isi')
<h3>Data Penjualan</h3>
<hr>

<form action="/admin/penjualan" method="GET" class="mb-3">
    <input type="text" name="cari" placeholder="Cari kode penjualan" value="{{ request('cari') }}">
    <button type="submit">Cari</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Tanggal</th>
        <th>Pembeli</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    @foreach($penjualan as $p)
    <?php $pembeli = \App\Models\User::find($p->user_id); ?>
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $p->kode_penjualan }}</td>
        <td>{{ date('d-m-Y H:i', strtotime($p->created_at)) }}</td>
        <td>{{ $pembeli->name }}</td>
        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
        <td><a href="/admin/penjualan/detail/{{ $p->id }}" class="btn btn-sm btn-info">Detail</a></td>
    </tr>
    @endforeach
    @if(count($penjualan) == 0)
    <tr>
        <td colspan="6">Belum ada penjualan</td>
    </tr>
    @endif
</table>
@endsection
