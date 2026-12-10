<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        // fitur search
        if ($request->cari != '') {
            $kategori = Kategori::where('nama_kategori', 'like', '%' . $request->cari . '%')->get();
        } else {
            $kategori = Kategori::all();
        }

        return view('admin.kategori.index', ['kategori' => $kategori]);
    }

    public function tambah()
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        return view('admin.kategori.tambah');
    }

    public function simpan(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_kategori' => 'required',
        ]);

        $kategori = new Kategori();
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->save();

        return redirect('/admin/kategori')->with('sukses', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $kategori = Kategori::find($id);
        if ($kategori == null) {
            return redirect('/admin/kategori')->with('error', 'Data kategori tidak ditemukan');
        }

        return view('admin.kategori.edit', ['kategori' => $kategori]);
    }

    public function update(Request $request, $id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_kategori' => 'required',
        ]);

        $kategori = Kategori::find($id);
        if ($kategori == null) {
            return redirect('/admin/kategori')->with('error', 'Data kategori tidak ditemukan');
        }

        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->save();

        return redirect('/admin/kategori')->with('sukses', 'Kategori berhasil diubah');
    }

    public function hapus($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $kategori = Kategori::find($id);
        if ($kategori == null) {
            return redirect('/admin/kategori')->with('error', 'Data kategori tidak ditemukan');
        }

        // kategori tidak boleh dihapus kalau masih dipakai produk
        $produk = Produk::where('kategori_id', $id)->get();
        if (count($produk) > 0) {
            return redirect('/admin/kategori')->with('error', 'Kategori tidak bisa dihapus karena masih dipakai produk');
        }

        $kategori->delete();

        return redirect('/admin/kategori')->with('sukses', 'Kategori berhasil dihapus');
    }
}
