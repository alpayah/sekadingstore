<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Penjualan;

class AdminController extends Controller
{
    public function dashboard()
    {
        // cek apakah yang buka halaman ini admin
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $jumlahProduk = count(Produk::all());
        $jumlahKategori = count(Kategori::all());
        $jumlahSupplier = count(Supplier::all());
        $jumlahPenjualan = count(Penjualan::all());

        // hitung total pendapatan
        $semuaPenjualan = Penjualan::all();
        $totalPendapatan = 0;
        foreach ($semuaPenjualan as $p) {
            $totalPendapatan = $totalPendapatan + $p->total_harga;
        }

        return view('admin.dashboard', [
            'jumlahProduk' => $jumlahProduk,
            'jumlahKategori' => $jumlahKategori,
            'jumlahSupplier' => $jumlahSupplier,
            'jumlahPenjualan' => $jumlahPenjualan,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }
}
