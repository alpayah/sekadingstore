<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['kategori_id', 'supplier_id', 'nama_produk', 'harga', 'stok', 'deskripsi', 'gambar'];
}
