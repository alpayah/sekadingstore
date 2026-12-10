<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        // search berdasarkan kode penjualan
        if ($request->cari != '') {
            $penjualan = Penjualan::where('kode_penjualan', 'like', '%' . $request->cari . '%')
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $penjualan = Penjualan::orderBy('id', 'desc')->get();
        }

        return view('admin.penjualan.index', ['penjualan' => $penjualan]);
    }

    public function detail($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $penjualan = Penjualan::find($id);
        if ($penjualan == null) {
            return redirect('/admin/penjualan')->with('error', 'Data penjualan tidak ditemukan');
        }

        $pembeli = User::find($penjualan->user_id);
        $detail = DetailPenjualan::where('penjualan_id', $id)->get();

        return view('admin.penjualan.detail', ['penjualan' => $penjualan, 'pembeli' => $pembeli, 'detail' => $detail]);
    }
}
