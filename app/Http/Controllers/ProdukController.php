<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        // fitur search berdasarkan nama produk dan filter kategori
        if ($request->cari != '' && $request->kategori != '') {
            $produk = Produk::where('nama_produk', 'like', '%' . $request->cari . '%')
                ->where('kategori_id', $request->kategori)
                ->get();
        } else if ($request->cari != '') {
            $produk = Produk::where('nama_produk', 'like', '%' . $request->cari . '%')->get();
        } else if ($request->kategori != '') {
            $produk = Produk::where('kategori_id', $request->kategori)->get();
        } else {
            $produk = Produk::all();
        }

        $kategori = Kategori::all();

        return view('admin.produk.index', ['produk' => $produk, 'kategori' => $kategori]);
    }

    public function tambah()
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('admin.produk.tambah', ['kategori' => $kategori, 'supplier' => $supplier]);
    }

    public function simpan(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'supplier_id' => 'required|exists:supplier,id',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        // upload gambar ke folder public/gambar
        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = $file->hashName();
            $file->move(public_path('gambar'), $namaGambar);
        }

        $produk = new Produk();
        $produk->nama_produk = $request->nama_produk;
        $produk->kategori_id = $request->kategori_id;
        $produk->supplier_id = $request->supplier_id;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;
        $produk->gambar = $namaGambar;
        $produk->save();

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $produk = Produk::find($id);
        if ($produk == null) {
            return redirect('/admin/produk')->with('error', 'Data produk tidak ditemukan');
        }

        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('admin.produk.edit', ['produk' => $produk, 'kategori' => $kategori, 'supplier' => $supplier]);
    }

    public function update(Request $request, $id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'supplier_id' => 'required|exists:supplier,id',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $produk = Produk::find($id);
        if ($produk == null) {
            return redirect('/admin/produk')->with('error', 'Data produk tidak ditemukan');
        }

        $produk->nama_produk = $request->nama_produk;
        $produk->kategori_id = $request->kategori_id;
        $produk->supplier_id = $request->supplier_id;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;

        // kalau upload gambar baru, gambar lama dihapus lalu diganti
        if ($request->hasFile('gambar')) {
            if ($produk->gambar != null) {
                if (file_exists(public_path('gambar/' . $produk->gambar))) {
                    unlink(public_path('gambar/' . $produk->gambar));
                }
            }

            $file = $request->file('gambar');
            $namaGambar = $file->hashName();
            $file->move(public_path('gambar'), $namaGambar);
            $produk->gambar = $namaGambar;
        }

        $produk->save();

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil diubah');
    }

    public function hapus($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $produk = Produk::find($id);
        if ($produk == null) {
            return redirect('/admin/produk')->with('error', 'Data produk tidak ditemukan');
        }

        // hapus file gambarnya juga
        if ($produk->gambar != null) {
            if (file_exists(public_path('gambar/' . $produk->gambar))) {
                unlink(public_path('gambar/' . $produk->gambar));
            }
        }

        $produk->delete();

        return redirect('/admin/produk')->with('sukses', 'Produk berhasil dihapus');
    }
}
