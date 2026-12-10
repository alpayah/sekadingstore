<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;

class TokoController extends Controller
{
    // halaman utama, menampilkan semua produk
    public function index(Request $request)
    {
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

        return view('toko.index', ['produk' => $produk, 'kategori' => $kategori]);
    }

    public function detail($id)
    {
        $produk = Produk::find($id);
        if ($produk == null) {
            return redirect('/')->with('error', 'Produk tidak ditemukan');
        }

        $kategori = Kategori::find($produk->kategori_id);

        return view('toko.detail', ['produk' => $produk, 'kategori' => $kategori]);
    }

    public function keranjang()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // keranjang disimpan di session
        $keranjang = session('keranjang');
        if ($keranjang == null) {
            $keranjang = [];
        }

        // ambil ulang nama dan harga dari database, siapa tau diubah admin
        foreach ($keranjang as $id => $k) {
            $produk = Produk::find($id);
            if ($produk == null) {
                unset($keranjang[$id]); // produk sudah dihapus admin
            } else {
                $keranjang[$id]['nama_produk'] = $produk->nama_produk;
                $keranjang[$id]['harga'] = $produk->harga;
                $keranjang[$id]['gambar'] = $produk->gambar;
            }
        }
        session(['keranjang' => $keranjang]);

        $total = 0;
        foreach ($keranjang as $k) {
            $total = $total + ($k['harga'] * $k['jumlah']);
        }

        return view('toko.keranjang', ['keranjang' => $keranjang, 'total' => $total]);
    }

    public function tambahKeranjang(Request $request)
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login dulu sebelum belanja');
        }

        if (session('role') == 'admin') {
            return redirect('/')->with('error', 'Admin tidak bisa belanja');
        }

        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::find($request->produk_id);
        $jumlah = $request->jumlah;

        $keranjang = session('keranjang');
        if ($keranjang == null) {
            $keranjang = [];
        }

        // kalau produk sudah ada di keranjang, jumlahnya ditambah
        if (isset($keranjang[$produk->id])) {
            $jumlahBaru = $keranjang[$produk->id]['jumlah'] + $jumlah;
        } else {
            $jumlahBaru = $jumlah;
        }

        // cek stok
        if ($jumlahBaru > $produk->stok) {
            return redirect('/produk/' . $produk->id)->with('error', 'Stok tidak cukup! Stok tersisa ' . $produk->stok);
        }

        $keranjang[$produk->id] = [
            'id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'gambar' => $produk->gambar,
            'jumlah' => $jumlahBaru,
        ];

        session(['keranjang' => $keranjang]);

        return redirect('/keranjang')->with('sukses', $produk->nama_produk . ' masuk ke keranjang');
    }

    public function updateKeranjang(Request $request)
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $request->validate([
            'produk_id' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session('keranjang');
        $id = $request->produk_id;

        if ($keranjang == null || !isset($keranjang[$id])) {
            return redirect('/keranjang')->with('error', 'Produk tidak ada di keranjang');
        }

        $produk = Produk::find($id);
        if ($produk == null) {
            unset($keranjang[$id]);
            session(['keranjang' => $keranjang]);
            return redirect('/keranjang')->with('error', 'Produk sudah tidak tersedia');
        }

        if ($request->jumlah > $produk->stok) {
            return redirect('/keranjang')->with('error', 'Stok ' . $produk->nama_produk . ' hanya tersisa ' . $produk->stok);
        }

        $keranjang[$id]['jumlah'] = $request->jumlah;
        session(['keranjang' => $keranjang]);

        return redirect('/keranjang')->with('sukses', 'Jumlah berhasil diubah');
    }

    public function hapusKeranjang($id)
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $keranjang = session('keranjang');
        if ($keranjang != null && isset($keranjang[$id])) {
            unset($keranjang[$id]);
            session(['keranjang' => $keranjang]);
        }

        return redirect('/keranjang')->with('sukses', 'Produk dihapus dari keranjang');
    }

    public function checkout()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $keranjang = session('keranjang');
        if ($keranjang == null || count($keranjang) == 0) {
            return redirect('/keranjang')->with('error', 'Keranjang masih kosong');
        }

        // ambil ulang nama dan harga dari database, siapa tau diubah admin
        foreach ($keranjang as $id => $k) {
            $produk = Produk::find($id);
            if ($produk == null) {
                unset($keranjang[$id]); // produk sudah dihapus admin
            } else {
                $keranjang[$id]['nama_produk'] = $produk->nama_produk;
                $keranjang[$id]['harga'] = $produk->harga;
            }
        }
        session(['keranjang' => $keranjang]);

        if (count($keranjang) == 0) {
            return redirect('/keranjang')->with('error', 'Keranjang masih kosong');
        }

        $total = 0;
        foreach ($keranjang as $k) {
            $total = $total + ($k['harga'] * $k['jumlah']);
        }

        $user = User::find(session('user_id'));

        return view('toko.checkout', ['keranjang' => $keranjang, 'total' => $total, 'user' => $user]);
    }

    public function prosesCheckout(Request $request)
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $request->validate([
            'alamat_kirim' => 'required',
        ]);

        $keranjang = session('keranjang');
        if ($keranjang == null || count($keranjang) == 0) {
            return redirect('/keranjang')->with('error', 'Keranjang masih kosong');
        }

        // pakai transaction, kalau ada yang gagal semua dibatalkan
        DB::beginTransaction();

        try {
            // cek stok semua produk dan hitung total pakai harga dari database
            $total = 0;
            foreach ($keranjang as $k) {
                // lockForUpdate supaya stok tidak diubah orang lain saat proses checkout
                $produk = Produk::where('id', $k['id'])->lockForUpdate()->first();

                if ($produk == null) {
                    DB::rollBack();
                    return redirect('/keranjang')->with('error', 'Ada produk yang sudah tidak tersedia, silakan cek keranjang');
                }

                if ($k['jumlah'] > $produk->stok) {
                    DB::rollBack();
                    return redirect('/keranjang')->with('error', 'Stok ' . $produk->nama_produk . ' tidak cukup, tersisa ' . $produk->stok);
                }

                $total = $total + ($produk->harga * $k['jumlah']);
            }

            // simpan ke tabel penjualan
            $penjualan = new Penjualan();
            $penjualan->user_id = session('user_id');
            $penjualan->kode_penjualan = '-';
            $penjualan->total_harga = $total;
            $penjualan->alamat_kirim = $request->alamat_kirim;
            $penjualan->save();

            // kode dibuat dari id supaya tidak ada yang kembar
            $penjualan->kode_penjualan = 'TRX' . date('Ymd') . '-' . $penjualan->id;
            $penjualan->save();

            // simpan detail dan kurangi stok produk
            foreach ($keranjang as $k) {
                $produk = Produk::find($k['id']);

                $detail = new DetailPenjualan();
                $detail->penjualan_id = $penjualan->id;
                $detail->produk_id = $produk->id;
                $detail->jumlah = $k['jumlah'];
                $detail->harga = $produk->harga;
                $detail->subtotal = $produk->harga * $k['jumlah'];
                $detail->save();

                // stok berkurang
                $produk->stok = $produk->stok - $k['jumlah'];
                $produk->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/keranjang')->with('error', 'Checkout gagal, silakan coba lagi');
        }

        // kosongkan keranjang
        session()->forget('keranjang');

        return redirect('/pesanan-saya')->with('sukses', 'Checkout berhasil! Kode pesanan: ' . $penjualan->kode_penjualan);
    }

    public function pesananSaya()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $pesanan = Penjualan::where('user_id', session('user_id'))->orderBy('id', 'desc')->get();

        return view('toko.pesanan', ['pesanan' => $pesanan]);
    }
}
