# SekadingStore

Website e-commerce sederhana menggunakan Laravel. Ada 2 sudut pandang (POV):

- **Admin**: mengelola produk, kategori, supplier, dan melihat penjualan.
- **Pengunjung**: melihat produk, memasukkan ke keranjang, dan checkout.

## Teknologi yang dipakai

| Teknologi | Kegunaan |
|---|---|
| PHP 8.2 (dari XAMPP) | Bahasa pemrograman di sisi server |
| Laravel 12 | Framework PHP (routing, controller, model, view) |
| MySQL / MariaDB (dari XAMPP) | Database untuk menyimpan data |
| Blade | Template HTML milik Laravel (file `.blade.php`) |
| Bootstrap 5 (CDN) | Tampilan / CSS siap pakai |
| JavaScript biasa | Konfirmasi sebelum hapus, preview gambar sebelum upload |
| Session | Menyimpan data login dan isi keranjang |

## Cara menjalankan

> Untuk Windows, ikuti **[PANDUAN_INSTALASI_WINDOWS.md](PANDUAN_INSTALASI_WINDOWS.md)**. Langkah di bawah ini untuk Linux.

1. Nyalakan XAMPP (Apache dan MySQL):

   ```bash
   sudo /opt/lampp/lampp start
   ```

2. Buat database bernama `sekadingstore` (bisa lewat phpMyAdmin di `http://localhost/phpmyadmin`) atau lewat terminal:

   ```bash
   mysql -u root -e "CREATE DATABASE sekadingstore;"
   ```

3. Masuk ke folder proyek lalu pasang library dan siapkan file `.env`:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat tabel dan isi data awal:

   ```bash
   php artisan migrate --seed
   ```

5. Jalankan website:

   ```bash
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000` di browser.

## Akun untuk mencoba

| Role | Email | Password |
|---|---|---|
| Admin | admin@sekadingstore.com | admin123 |
| Pengunjung | budi@gmail.com | budi123 |

Pengunjung baru juga bisa daftar sendiri lewat halaman Register.

## Struktur folder penting

```
app/Http/Controllers/
    AuthController.php        -> login, register, logout
    ProfilController.php      -> lihat dan ubah profil
    TokoController.php        -> halaman pengunjung: produk, keranjang, checkout, pesanan
    AdminController.php       -> dashboard admin
    KategoriController.php    -> CRUD kategori
    SupplierController.php    -> CRUD supplier
    ProdukController.php      -> CRUD produk + upload gambar
    PenjualanController.php   -> daftar penjualan dan detailnya
app/Models/                   -> model untuk setiap tabel
database/migrations/          -> struktur tabel
database/seeders/             -> data awal (akun admin, produk contoh)
resources/views/              -> tampilan (Blade)
    layouts/                  -> kerangka halaman admin dan toko
    auth/                     -> halaman login dan register
    admin/                    -> halaman-halaman admin
    toko/                     -> halaman-halaman pengunjung
public/css/style.css          -> CSS tambahan
public/js/script.js           -> JavaScript tambahan
public/gambar/                -> tempat gambar produk yang diupload
routes/web.php                -> daftar semua alamat (URL) website
```

## File bawaan Laravel dan file buatan sendiri

Saat proyek pertama kali dibuat dengan `composer create-project laravel/laravel`, Laravel 12 langsung membuat file-file di bawah ini. Bagian ini menjelaskan mana yang bawaan dan mana yang ditulis sendiri.

### 1. Bawaan Laravel dan tidak diubah

| File / Folder | Kegunaan |
|---|---|
| `artisan` | Perintah `php artisan ...` (serve, migrate, dll) |
| `composer.json` | Daftar library PHP yang dibutuhkan |
| `app/Http/Controllers/Controller.php` | Induk dari semua controller |
| `bootstrap/app.php` | Titik awal Laravel menyiapkan aplikasi |
| `config/*.php` (selain `app.php`) | Pengaturan auth, cache, database, session, dll. Nilainya diambil dari `.env` |
| `public/index.php` | Pintu masuk semua request dari browser |
| `public/.htaccess`, `public/favicon.ico`, `public/robots.txt` | Pengaturan Apache, ikon tab, dan aturan mesin pencari |
| `routes/console.php` | Tempat perintah artisan buatan sendiri (tidak dipakai) |
| `storage/` | Tempat file session, cache, log, dan view yang sudah dikompilasi |
| `.editorconfig`, `.gitattributes`, `.gitignore` | Pengaturan editor dan git |

**Bawaan yang tidak dipakai website ini, tapi dibiarkan:**

| File / Folder | Keterangan |
|---|---|
| `database/factories/UserFactory.php` | Pembuat data palsu untuk testing |
| `tests/` | Contoh unit test bawaan |
| `package.json`, `vite.config.js`, `resources/css/app.css`, `resources/js/app.js`, `resources/js/bootstrap.js` | Untuk Vite/NPM. Tidak dipakai karena Bootstrap diambil dari CDN, dan CSS/JS sendiri ada di `public/` |
| `phpunit.xml` | Pengaturan untuk menjalankan test |

### 2. Bawaan Laravel yang diubah

| File | Yang diubah |
|---|---|
| `routes/web.php` | Diisi semua alamat (URL) website |
| `app/Models/User.php` | Kolom `role` dan `alamat` ditambahkan ke `$fillable` |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Tabel `users` ditambah kolom `role` dan `alamat`; pembuatan tabel `password_reset_tokens` dan `sessions` dihapus |
| `database/seeders/DatabaseSeeder.php` | Diisi data awal: akun admin, akun pengunjung, kategori, supplier, produk |
| `config/app.php` | Zona waktu diubah ke `Asia/Jakarta` (WIB) |
| `.env.example` | Diubah ke MySQL, nama database `sekadingstore`, session dan cache memakai file. Variabel yang tidak dipakai (`MAIL_*`, `AWS_*`, `REDIS_*`, `MEMCACHED_HOST`, `BROADCAST_CONNECTION`, `FILESYSTEM_DISK`, `VITE_APP_NAME`, `APP_FAKER_LOCALE`) dihapus; Laravel memakai nilai bawaan jika variabelnya tidak ada |
| `bootstrap/providers.php` | Dikosongkan karena `AppServiceProvider` dihapus |
| `README.md` | Diganti dengan dokumentasi ini |

### 3. Bawaan Laravel yang dihapus

| File | Alasan |
|---|---|
| `resources/views/welcome.blade.php` | Halaman sambutan Laravel, diganti halaman toko |
| `app/Providers/AppServiceProvider.php` | Isinya kosong (tidak ada kode di `register()` dan `boot()`), jadi tidak dipakai |
| `database/migrations/0001_01_01_000001_create_cache_table.php` | Membuat tabel `cache` dan `cache_locks`. Tidak dipakai karena cache disimpan di file (`CACHE_STORE=file`) |
| `database/migrations/0001_01_01_000002_create_jobs_table.php` | Membuat tabel `jobs`, `job_batches`, dan `failed_jobs` untuk antrian (queue). Tidak dipakai (`QUEUE_CONNECTION=sync`) |

Dari migration `users` bawaan, pembuatan dua tabel juga dihapus:

- `password_reset_tokens`: untuk fitur "lupa password", yang tidak ada di website ini.
- `sessions`: untuk menyimpan session di database. Tidak dipakai karena session disimpan di file (`SESSION_DRIVER=file`). Jika nanti ingin memakai `SESSION_DRIVER=database`, tabel ini harus dibuat lagi dengan `php artisan make:session-table`.

### 4. Buatan sendiri

| File / Folder | Isi |
|---|---|
| `app/Http/Controllers/` (8 file selain `Controller.php`) | `AuthController`, `ProfilController`, `TokoController`, `AdminController`, `KategoriController`, `SupplierController`, `ProdukController`, `PenjualanController` |
| `app/Models/` (5 file selain `User.php`) | `Kategori`, `Supplier`, `Produk`, `Penjualan`, `DetailPenjualan` |
| `database/migrations/2026_12_09_*` (4 file) | Tabel `kategori`, `supplier`, `produk`, `penjualan` + `detail_penjualan` |
| `resources/views/` (semua isinya) | `layouts/`, `auth/`, `admin/`, `toko/`, `profil.blade.php` |
| `public/css/style.css` | CSS tambahan |
| `public/js/script.js` | JavaScript konfirmasi hapus dan preview gambar |
| `public/gambar/` | Folder gambar produk yang diupload |
| `PANDUAN_INSTALASI_WINDOWS.md` | Panduan instalasi di Windows |

### 5. Dibuat otomatis oleh Composer

| File / Folder | Keterangan |
|---|---|
| `vendor/` | Semua library Laravel. Tidak masuk git; dibuat ulang dengan `composer install` |
| `composer.lock` | Catatan versi pasti setiap library, supaya semua komputer memasang versi yang sama |
| `.env` | Salinan dari `.env.example` yang berisi pengaturan komputer masing-masing. Tidak masuk git |

## Tabel database

| Tabel | Isi |
|---|---|
| users | data akun, kolom `role` berisi `admin` atau `pengunjung` |
| kategori | kategori produk |
| supplier | pemasok produk |
| produk | nama, harga, stok, gambar, kategori_id, supplier_id |
| penjualan | satu baris = satu kali checkout (kode, total, alamat kirim) |
| detail_penjualan | barang apa saja yang dibeli dalam satu penjualan |
| migrations | dibuat otomatis oleh Laravel untuk mencatat migration yang sudah dijalankan |

Tabel bawaan Laravel lain (`sessions`, `cache`, `jobs`, dll) sengaja tidak dibuat karena tidak dipakai. Lihat bagian "Bawaan Laravel yang dihapus".

## Cara kerja

### Alur sebuah halaman

```
Browser minta URL  ->  routes/web.php  ->  Controller  ->  Model (database)  ->  View (Blade)  ->  HTML dikirim ke browser
```

Contoh: membuka `/admin/produk`

1. `routes/web.php` mengarahkan URL itu ke `ProdukController@index`.
2. Controller mengecek apakah yang membuka adalah admin.
3. Controller mengambil data produk dari tabel `produk` lewat model `Produk`.
4. Data dikirim ke view `admin/produk/index.blade.php` dan ditampilkan sebagai tabel.

### GET dan POST

- **GET** dipakai untuk menampilkan halaman dan untuk pencarian (contoh: `/admin/produk?cari=kaos`).
- **POST** dipakai untuk mengirim data dari form (tambah, ubah, hapus, login, register, logout, checkout).
- Setiap form POST memakai `@csrf`. Ini adalah token rahasia supaya form hanya bisa dikirim dari website ini sendiri. Form tanpa token akan ditolak Laravel (error 419).
- Hapus data juga memakai POST (bukan link biasa), supaya data tidak bisa terhapus hanya karena seseorang membuka sebuah link.

### Login, register, dan role

1. **Register**: data dari form disimpan ke tabel `users`. Password diacak dengan `Hash::make()`. Orang yang daftar lewat register otomatis mendapat `role = pengunjung`.
2. **Login**: cari user berdasarkan email, lalu cocokkan password dengan `Hash::check()`. Jika cocok, session dibuat ulang (`regenerate()`), lalu `user_id`, `nama`, dan `role` disimpan ke **session**.
3. **Pengarahan setelah login**:
   - `role == 'admin'` -> diarahkan ke `/admin`
   - `role == 'pengunjung'` -> diarahkan ke halaman toko `/`
4. **Pengecekan hak akses**: setiap halaman admin diawali dengan `if (session('role') != 'admin')`. Jika bukan admin, dia dikembalikan ke halaman login. Halaman keranjang, checkout, pesanan, dan profil mengecek `session('user_id')` untuk memastikan sudah login.
5. **Logout**: lewat form POST. Semua data session dihapus (`invalidate()`).

### Session

Session adalah data yang disimpan di server untuk setiap pengunjung (di sini disimpan di `storage/framework/sessions`). Dipakai untuk:

- menyimpan siapa yang sedang login
- menyimpan isi keranjang belanja (`session('keranjang')`)
- menampilkan pesan sukses atau error sekali tampil (`->with('sukses', ...)`)

### Keranjang dan checkout

1. Pengunjung harus login dulu. Saat menekan "Tambah ke Keranjang", produk dimasukkan ke array `keranjang` di session.
2. Setiap kali halaman keranjang atau checkout dibuka, nama dan harga produk diambil ulang dari database. Jadi kalau admin mengubah harga, keranjang ikut berubah. Produk yang sudah dihapus admin otomatis keluar dari keranjang.
3. Di halaman checkout, pengunjung mengisi alamat lalu menekan "Buat Pesanan".
4. Proses checkout dibungkus **transaction** (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`): jika ada satu langkah yang gagal, semua perubahan dibatalkan.
5. Sistem mengecek stok semua produk. Jika ada yang kurang, checkout dibatalkan.
6. Sistem menyimpan 1 baris ke `penjualan` dan beberapa baris ke `detail_penjualan`.
7. **Stok setiap produk dikurangi** sesuai jumlah yang dibeli, lalu keranjang dikosongkan.
8. Admin bisa melihat transaksi itu di menu **Penjualan**, dan stok di menu **Produk** sudah berkurang.

### Upload gambar

Gambar dari form (`enctype="multipart/form-data"`) dipindahkan ke folder `public/gambar` dengan nama acak dari `hashName()`, supaya tidak ada nama file yang kembar. Nama file itu disimpan di kolom `gambar` pada tabel `produk`. Saat gambar diganti atau produk dihapus, file gambar lama ikut dihapus.

### Search

Form pencarian memakai method GET. Controller memakai `where('nama_produk', 'like', '%kata%')` untuk mencari data yang mengandung kata tersebut.

## Referensi

Website ini tidak disalin dari satu artikel tertentu. Polanya disusun dari dokumentasi resmi Laravel dan teknik yang umum dipakai di tutorial Laravel, lalu disederhanakan supaya mudah dipelajari. Daftar di bawah ini bisa dibaca murid untuk memahami asal setiap teknik. Sebagian artikel berbahasa Inggris.

### Tutorial dengan teknik yang mirip

| Artikel | Bagian SekadingStore yang mirip |
|---|---|
| [Laravel 12 CRUD with Image Upload Tutorial](https://itsolutionstuff.com/post/laravel-12-crud-with-image-upload-tutorialexample.html) (ItSolutionStuff, 2025) | CRUD produk dengan upload gambar ke folder `public`, tampilan Bootstrap 5 dari CDN |
| [Laravel 12 Custom User Login and Registration Tutorial](https://itsolutionstuff.com/post/laravel-12-custom-user-login-and-registration-tutorialexample.html) (ItSolutionStuff, 2025) | Login, register, dan logout dibuat sendiri tanpa Breeze. Bedanya, artikel ini memakai `Auth::attempt()`, sedangkan SekadingStore menyimpan `user_id` dan `role` ke session secara manual |
| [How to create a Laravel eCommerce project without using a package](https://phppot.com/laravel/laravel-ecommerce-project) (Phppot, 2024) | Toko online tanpa package tambahan: keranjang disimpan di session, lalu checkout menyimpan pesanan ke database |

### Dokumentasi resmi Laravel 12

| Topik | Dipakai untuk |
|---|---|
| [Routing](https://laravel.com/docs/12.x/routing) | Semua alamat di `routes/web.php` |
| [Controllers](https://laravel.com/docs/12.x/controllers) | Semua file di `app/Http/Controllers/` |
| [Blade Templates](https://laravel.com/docs/12.x/blade) | Layout dan view di `resources/views/` |
| [CSRF Protection](https://laravel.com/docs/12.x/csrf) | `@csrf` di setiap form POST |
| [Validation](https://laravel.com/docs/12.x/validation) | `$request->validate()` di setiap simpan dan update |
| [HTTP Session](https://laravel.com/docs/12.x/session) | Login manual, keranjang, dan pesan sukses/error |
| [Hashing](https://laravel.com/docs/12.x/hashing) | `Hash::make()` dan `Hash::check()` untuk password |
| [Requests: Files](https://laravel.com/docs/12.x/requests#files) | Upload gambar dengan `hashName()` dan `move()` |
| [Database Transactions](https://laravel.com/docs/12.x/database#database-transactions) | `DB::beginTransaction()`, `commit()`, `rollBack()` saat checkout |
| [Pessimistic Locking](https://laravel.com/docs/12.x/queries#pessimistic-locking) | `lockForUpdate()` supaya stok tidak bentrok saat dua orang checkout bersamaan |
| [Eloquent](https://laravel.com/docs/12.x/eloquent) | Model dan `protected $table` |
| [Migrations](https://laravel.com/docs/12.x/migrations) dan [Seeding](https://laravel.com/docs/12.x/seeding) | Pembuatan tabel dan data awal |

### Tampilan

- [Bootstrap 5.3](https://getbootstrap.com/docs/5.3/getting-started/introduction/) dari CDN, untuk navbar, tabel, dan form.
