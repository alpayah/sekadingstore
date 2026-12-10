<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = ['user_id', 'kode_penjualan', 'total_harga', 'alamat_kirim'];
}
