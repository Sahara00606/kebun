# Sistem Monitoring Kebun — CodeIgniter 4

Aplikasi ini sudah mencakup:
1. Form Login & Logout
2. Dashboard (total kebun, total luas lahan, total produksi bulan ini, grafik hasil panen)
3. CRUD Data Kebun
4. CRUD Data Blok Kebun
5. CRUD Data Hasil Panen

Folder ini **BUKAN** project CodeIgniter 4 yang utuh — ini hanya berisi file-file
yang perlu ditambahkan/ditimpa ke dalam project CI4 kosong (karena file inti
CI4 seperti `system/`, `vendor/`, dsb terlalu besar untuk dikirim di sini).
Ikuti langkah di bawah ini satu per satu.

---

## BAGIAN 1 — Menyiapkan Project di Komputer (VS Code)

### 1. Install kebutuhan dasar
- Install **XAMPP** (untuk PHP + MySQL + Apache): https://www.apachefriends.org
- Install **Composer**: https://getcomposer.org/download/
- Install **VS Code**: https://code.visualstudio.com
- Pastikan versi PHP di XAMPP minimal PHP 8.1

### 2. Buat project CodeIgniter 4 baru
Buka terminal (CMD/PowerShell), arahkan ke folder `htdocs` XAMPP, lalu jalankan:

```bash
cd C:\xampp\htdocs
composer create-project codeigniter4/appstarter kebun-app
```

Tunggu sampai proses selesai. Ini akan membuat folder `kebun-app` yang sudah
berisi struktur CI4 lengkap (system, vendor, app kosong, dll).

### 3. Buka project di VS Code
```bash
cd kebun-app
code .
```

### 4. Salin file-file dari paket ini ke project CI4
Dari folder **ci4-kebun-app** yang saya berikan, salin (copy-paste / timpa) ke
folder `kebun-app` hasil `composer create-project` tadi:

| Dari (paket ini)                        | Ke (project CI4 kamu)                     |
|------------------------------------------|--------------------------------------------|
| `app/Controllers/*.php`                 | `kebun-app/app/Controllers/` (timpa `BaseController.php` bawaan jangan dihapus, cukup tambahkan file baru) |
| `app/Models/*.php`                      | `kebun-app/app/Models/`                    |
| `app/Views/*` (semua folder)            | `kebun-app/app/Views/`                     |
| `app/Filters/AuthFilter.php`            | `kebun-app/app/Filters/`                   |
| `app/Config/Routes.php`                 | `kebun-app/app/Config/Routes.php` (timpa file bawaan) |
| `.env.example`                          | `kebun-app/.env` (rename, lalu isi sesuai langkah 6) |
| `database.sql`                          | simpan di mana saja, akan di-import ke phpMyAdmin |

> Catatan: Jangan menghapus file bawaan CI4 lain seperti `Config/App.php`,
> `Config/Database.php`, dll — kita hanya menambah/menimpa file di atas.

### 5. Daftarkan filter login (`AuthFilter`)
Buka `app/Config/Filters.php`, cari bagian `public array $aliases`, lalu
tambahkan baris berikut di dalamnya:

```php
'authfilter' => \App\Filters\AuthFilter::class,
```

Contoh setelah ditambahkan:
```php
public array $aliases = [
    'csrf'     => \CodeIgniter\Filters\CSRF::class,
    'toolbar'  => \CodeIgniter\Filters\DebugToolbar::class,
    // ... baris bawaan lainnya ...
    'authfilter' => \App\Filters\AuthFilter::class,
];
```

### 6. Buat database & import tabel
1. Buka **XAMPP Control Panel**, jalankan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`.
3. Klik **New**, buat database dengan nama `db_kebun`.
4. Klik database `db_kebun` tersebut → tab **Import** → pilih file `database.sql`
   dari paket ini → klik **Go**.
5. Tabel `users`, `kebun`, `blok_kebun`, `hasil_panen` akan otomatis terbuat,
   lengkap dengan 1 akun login default:
   - **Username:** `admin`
   - **Password:** `admin123`

### 7. Atur file `.env`
Buka file `.env` (hasil rename dari `.env.example` di langkah 4) di VS Code,
pastikan isinya seperti ini untuk lokal:

```
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = db_kebun
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 8. Jalankan project
Di terminal VS Code (folder `kebun-app`):

```bash
php spark serve
```

Buka browser ke `http://localhost:8080` → akan diarahkan ke halaman login.
Login dengan `admin` / `admin123`.

---

## BAGIAN 2 — Upload ke Hosting Gratis InfinityFree

### 1. Daftar & buat akun hosting
1. Buka https://infinityfree.net → **Sign Up**, buat akun.
2. Setelah login ke Client Area, klik **Create Account** → pilih subdomain
   gratis (contoh: `kebunmonitor.infinityfreeapp.com`) atau domain sendiri.
3. Tunggu status akun menjadi **Active** (biasanya beberapa menit).

### 2. Buat database MySQL di InfinityFree
1. Masuk ke **Control Panel (cPanel/VistaPanel)** akun hosting kamu.
2. Cari menu **MySQL Databases**.
3. Buat database baru, catat 3 hal penting yang diberikan:
   - Nama database (biasanya format `epiz_xxxxxxx_dbkebun`)
   - Username (biasanya sama dengan nama database)
   - Password (yang kamu buat sendiri)
   - Hostname (contoh: `sqlxxx.infinityfree.com`, **bukan** `localhost`)
4. Buka **phpMyAdmin** dari panel InfinityFree → pilih database yang baru
   dibuat → tab **Import** → upload `database.sql` → **Go**.

> Karena nama database di InfinityFree sudah memiliki prefix otomatis
> (misalnya `epiz_12345678_dbkebun`), kamu tidak perlu membuat ulang nama
> tabelnya, cukup import file SQL ke database tersebut.

### 3. Siapkan file project untuk di-upload
CI4 punya folder `public/` sebagai document root, sedangkan hosting gratis
seperti InfinityFree hanya mengizinkan folder `htdocs/` sebagai root. Ada 2
cara umum, gunakan **Cara A** (lebih mudah untuk pemula):

**Cara A: Semua folder CI4 diupload, folder `public` disamakan dengan `htdocs`**

1. Di komputer, buka folder project `kebun-app`.
2. Salin seluruh isi folder `public/` (index.php, .htaccess, assets, dll) —
   pindahkan/salin ke luar, sejajar dengan folder lain, lalu:
   - Buat folder baru misalnya `kebun-app-upload/`
   - Di dalamnya, letakkan **isi folder public/** langsung di root
     (`kebun-app-upload/index.php`, `kebun-app-upload/.htaccess`, dst)
   - Buat folder `kebun-app-upload/system_ci/` berisi seluruh folder CI4
     lainnya: `app/`, `system/`, `vendor/`, `writable/`, `.env`,
     `composer.json`, dll (semua KECUALI isi folder public tadi)

3. Edit file `index.php` (yang tadinya di dalam `public/`), cari baris:
   ```php
   $pathsPath = FCPATH . '../app/Config/Paths.php';
   ```
   ubah menjadi:
   ```php
   $pathsPath = FCPATH . 'system_ci/app/Config/Paths.php';
   ```

4. Edit file `system_ci/app/Config/Paths.php`, ubah baris:
   ```php
   public string $appDirectory = __DIR__ . '/../app';
   ```
   Baris-baris `$systemDirectory`, `$writableDirectory` di file yang sama
   juga perlu disesuaikan mengarah ke folder `system_ci/system`,
   `system_ci/writable`, dst. Contoh hasil akhir:
   ```php
   public string $systemDirectory = __DIR__ . '/../../system_ci/system';
   public string $appDirectory = __DIR__ . '/../../system_ci/app';
   public string $writableDirectory = __DIR__ . '/../../system_ci/writable';
   public string $testsDirectory = __DIR__ . '/../../system_ci/tests';
   ```
   (sesuaikan jumlah `../` dengan lokasi file Paths.php)

**Cara B (lebih simpel, cocok untuk tugas kuliah):**
Karena Cara A cukup rumit untuk pemula, alternatif termudah adalah:
1. Upload **seluruh folder project** (`app`, `system`, `vendor`, `writable`,
   `public`, `.env`, dll) ke dalam folder `htdocs/namadomain/`.
2. Buat file `.htaccess` baru **di dalam `htdocs/`** (bukan di dalam public)
   berisi:
   ```apache
   RewriteEngine On
   RewriteRule ^(.*)$ public/$1 [L]
   ```
   Ini akan otomatis mengarahkan semua request ke folder `public/` di
   dalamnya, tanpa perlu mengubah `Paths.php`.

### 4. Upload file ke InfinityFree
1. Di Client Area InfinityFree, cari info **FTP Accounts** (hostname FTP,
   username, password).
2. Install **FileZilla** (https://filezilla-project.org).
3. Buka FileZilla → masukkan Host, Username, Password, Port `21` → Connect.
4. Di panel kanan (server), masuk ke folder `htdocs/`.
5. Drag & drop seluruh isi project (sesuai Cara B di atas) ke dalam `htdocs/`.
   Proses upload folder `vendor/` bisa memakan waktu karena banyak file
   kecil — tunggu sampai selesai.

### 5. Sesuaikan file `.env` untuk hosting
Edit file `.env` di server (bisa lewat File Manager InfinityFree atau edit
lokal lalu upload ulang) menjadi:

```
CI_ENVIRONMENT = production

app.baseURL = 'http://namadomainkamu.infinityfreeapp.com/'

database.default.hostname = sqlxxx.infinityfree.com
database.default.database = epiz_xxxxxxx_dbkebun
database.default.username = epiz_xxxxxxx
database.default.password = passwordDatabaseKamu
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> Ganti `hostname`, `database`, `username`, `password` sesuai data yang
> didapat dari langkah "Buat database MySQL di InfinityFree" di atas.

### 6. Beri izin folder `writable`
Lewat File Manager InfinityFree, klik kanan folder `writable/` → **Permissions**
→ set ke `755` (atau `777` jika masih ada error penulisan log/cache).

### 7. Uji coba
Buka `http://namadomainkamu.infinityfreeapp.com/` di browser. Kalau berhasil,
akan muncul halaman login. Login dengan `admin` / `admin123`.

---

## Troubleshooting Umum

| Masalah | Solusi |
|---|---|
| Halaman blank / Error 500 | Set `CI_ENVIRONMENT = development` sementara di `.env` untuk melihat pesan error detail, lalu kembalikan ke `production` setelah selesai. |
| `Unable to connect to the database` | Cek ulang hostname, username, password database di `.env`. Di InfinityFree hostname **bukan** `localhost`. |
| CSS/Bootstrap tidak muncul | Pastikan koneksi internet aktif (CSS diambil dari CDN), atau cek console browser (F12) untuk error. |
| Error terkait `.htaccess` / halaman 404 di semua URL kecuali beranda | Pastikan `mod_rewrite` aktif (default aktif di InfinityFree) dan `.htaccess` sudah benar sesuai Cara B. |
| Login gagal padahal username/password benar | Pastikan hasil import `database.sql` berhasil dan tabel `users` berisi 1 baris data admin. |

## Mengganti Password Admin
Kalau ingin mengganti password admin, generate hash password baru dengan
menjalankan kode PHP berikut (bisa lewat file sementara `cek.php` lalu hapus
setelah dipakai):

```php
<?php
echo password_hash('password_baru_kamu', PASSWORD_DEFAULT);
```

Salin hasilnya, lalu update kolom `password` pada tabel `users` di
phpMyAdmin dengan hasil hash tersebut.
