<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Produk;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        // fitur search
        if ($request->cari != '') {
            $supplier = Supplier::where('nama_supplier', 'like', '%' . $request->cari . '%')->get();
        } else {
            $supplier = Supplier::all();
        }

        return view('admin.supplier.index', ['supplier' => $supplier]);
    }

    public function tambah()
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        return view('admin.supplier.tambah');
    }

    public function simpan(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_supplier' => 'required',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

        $supplier = new Supplier();
        $supplier->nama_supplier = $request->nama_supplier;
        $supplier->telepon = $request->telepon;
        $supplier->alamat = $request->alamat;
        $supplier->save();

        return redirect('/admin/supplier')->with('sukses', 'Supplier berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $supplier = Supplier::find($id);
        if ($supplier == null) {
            return redirect('/admin/supplier')->with('error', 'Data supplier tidak ditemukan');
        }

        return view('admin.supplier.edit', ['supplier' => $supplier]);
    }

    public function update(Request $request, $id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $request->validate([
            'nama_supplier' => 'required',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

        $supplier = Supplier::find($id);
        if ($supplier == null) {
            return redirect('/admin/supplier')->with('error', 'Data supplier tidak ditemukan');
        }

        $supplier->nama_supplier = $request->nama_supplier;
        $supplier->telepon = $request->telepon;
        $supplier->alamat = $request->alamat;
        $supplier->save();

        return redirect('/admin/supplier')->with('sukses', 'Supplier berhasil diubah');
    }

    public function hapus($id)
    {
        if (session('role') != 'admin') {
            return redirect('/login')->with('error', 'Anda tidak punya akses ke halaman admin');
        }

        $supplier = Supplier::find($id);
        if ($supplier == null) {
            return redirect('/admin/supplier')->with('error', 'Data supplier tidak ditemukan');
        }

        // supplier tidak boleh dihapus kalau masih dipakai produk
        $produk = Produk::where('supplier_id', $id)->get();
        if (count($produk) > 0) {
            return redirect('/admin/supplier')->with('error', 'Supplier tidak bisa dihapus karena masih dipakai produk');
        }

        $supplier->delete();

        return redirect('/admin/supplier')->with('sukses', 'Supplier berhasil dihapus');
    }
}
