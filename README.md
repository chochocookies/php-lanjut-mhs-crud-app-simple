# Perbaikan Kode CRUD Mahasiswa (PHP + MySQLi)

## Cara Menjalankan
1. Import `database.sql` ke MySQL (lewat phpMyAdmin atau `mysql -u root -p < database.sql`).
2. Letakkan folder ini di htdocs (XAMPP) atau www (Laragon).
3. Akses `http://localhost/mahasiswa-app/index.php`.

## Daftar Bug yang Diperbaiki

### 1. `ubah.php` — salah nama file di-require
Kode asli: `require "functions";`
Diperbaiki: `require "functions.php";`
Tanpa ekstensi `.php`, PHP tidak akan menemukan file tersebut.

### 2. `ubah.php` — data yang diambil selalu baris pertama
Kode asli:
```php
$mhs = query("SELECT * FROM mahasiswa")[0];
```
Ini mengambil seluruh tabel lalu selalu memakai elemen index `[0]`, artinya **siapa pun yang diklik "Ubah", yang muncul selalu mahasiswa pertama di tabel**.
Diperbaiki dengan fungsi baru `cariById($id)` yang mengambil data sesuai `id` dari URL, menggunakan prepared statement.

### 3. `ubah.php` — submit memanggil `tambah()`, bukan `ubah()`
Kode asli memanggil `tambah($_POST)` saat form submit di halaman ubah. Akibatnya, setiap kali "mengubah" data, sistem justru **menambahkan baris baru**, sehingga data lama tetap ada dan data terus bertambah.
Diperbaiki menjadi memanggil `ubah($_POST)`.

### 4. `ubah.php` — form tidak mengirim `id`
Form tidak punya input untuk `id`, jadi walau sudah memanggil `ubah()`, fungsi tersebut tidak tahu baris mana yang harus diupdate (`$data["id"]` akan kosong/error).
Diperbaiki dengan menambahkan:
```html
<input type="hidden" name="id" value="...">
```

### 5. `ubah.php` — salah nama kolom (`name` vs `nama`)
Kode asli: `$mhs["name"]` — kolom di database bernama `nama`, bukan `name`, jadi nilainya selalu kosong/notice error.

### 6. `index.php` — link "Ubah" tidak menyertakan `id`
Kode asli: `<a href="ubah.php">Ubah</a>` — tidak ada `?id=...`, sehingga halaman ubah tidak tahu data mana yang ingin diedit (terkait langsung dengan bug #2).
Diperbaiki: `<a href="ubah.php?id=<?php echo $row['id']; ?>">Ubah</a>`.

### 7. Keamanan: SQL Injection (paling kritis)
Kode asli menyisipkan input form langsung ke string SQL:
```php
$query = "INSERT INTO mahasiswa values ('','$nama','$npm','$jurusan','$email')";
```
Ini membuka celah SQL Injection — pengguna jahat bisa mengisi field nama dengan sesuatu seperti `'); DROP TABLE mahasiswa; --` untuk merusak/mencuri data.
**Diperbaiki** dengan **prepared statement** (`mysqli_prepare` + `mysqli_stmt_bind_param`) di semua fungsi: `tambah()`, `ubah()`, `hapus()`, dan `cariById()`.

### 8. Keamanan: XSS (Cross-Site Scripting)
Kode asli menampilkan data langsung ke HTML tanpa filter:
```php
<td><?php echo $row["nama"]; ?></td>
```
Jika ada user menyimpan nama berisi `<script>...</script>`, kode tersebut akan ikut tereksekusi di browser admin lain saat membuka `index.php`.
**Diperbaiki** dengan membungkus semua output data dengan `htmlspecialchars()`.

### 9. `hapus.php` dan `ubah.php` — tidak validasi parameter `id`
Jika seseorang mengakses `hapus.php` tanpa `?id=...`, kode asli akan error (`Undefined array key "id"`).
Diperbaiki dengan pengecekan `isset($_GET["id"]) && is_numeric($_GET["id"])` sebelum digunakan.

### 10. `functions.php` — tidak ada pengecekan koneksi/hasil query
Ditambahkan `if (!$conn) { die(...) }` agar pesan error jelas jika koneksi database gagal, dan pengecekan `$result` sebelum loop `mysqli_fetch_assoc` agar tidak fatal error saat query gagal.

### Perbaikan tambahan (kualitas/UX, bukan bug fatal)
- `INSERT INTO mahasiswa values ('', ...)` diganti menjadi menyebutkan nama kolom secara eksplisit (`INSERT INTO mahasiswa (nama, npm, jurusan, email) VALUES (...)`), supaya tidak rentan error jika struktur tabel berubah.
- Input email diganti jadi `type="email"` agar browser memvalidasi format email.
- Tombol hapus diberi konfirmasi `confirm()` agar tidak terhapus tidak sengaja.

## Struktur File
```
mahasiswa-app/
├── database.sql      <- jalankan ini dulu di MySQL
├── functions.php      <- koneksi DB + semua fungsi CRUD (sudah aman dari SQL Injection)
├── index.php           <- daftar mahasiswa
├── tambah.php         <- form tambah data
├── ubah.php             <- form ubah data (sudah diperbaiki total)
└── hapus.php           <- proses hapus data
```
