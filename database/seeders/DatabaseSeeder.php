<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // akun admin
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@sekadingstore.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'alamat' => 'Kantor SekadingStore',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // akun pengunjung untuk coba coba
        DB::table('users')->insert([
            'name' => 'Budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('budi123'),
            'role' => 'pengunjung',
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // kategori
        DB::table('kategori')->insert(['nama_kategori' => 'Makanan', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('kategori')->insert(['nama_kategori' => 'Minuman', 'created_at' => now(), 'updated_at' => now()]);

        // supplier
        DB::table('supplier')->insert(['nama_supplier' => 'CV Maju Jaya', 'telepon' => '0221234567', 'alamat' => 'Bandung', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('supplier')->insert(['nama_supplier' => 'PT Sumber Rejeki', 'telepon' => '0217654321', 'alamat' => 'Jakarta', 'created_at' => now(), 'updated_at' => now()]);

        // produk
        DB::table('produk')->insert(['kategori_id' => 1, 'supplier_id' => 1, 'nama_produk' => 'Keripik Singkong', 'harga' => 15000, 'stok' => 20, 'deskripsi' => 'Keripik singkong pedas.', 'gambar' => null, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('produk')->insert(['kategori_id' => 1, 'supplier_id' => 1, 'nama_produk' => 'Basreng', 'harga' => 12000, 'stok' => 15, 'deskripsi' => 'Bakso goreng kering.', 'gambar' => null, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('produk')->insert(['kategori_id' => 2, 'supplier_id' => 2, 'nama_produk' => 'Es Kopi Susu', 'harga' => 18000, 'stok' => 10, 'deskripsi' => 'Kopi susu gula aren.', 'gambar' => null, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('produk')->insert(['kategori_id' => 2, 'supplier_id' => 2, 'nama_produk' => 'Teh Manis', 'harga' => 5000, 'stok' => 30, 'deskripsi' => 'Teh manis dingin.', 'gambar' => null, 'created_at' => now(), 'updated_at' => now()]);
    }
}
