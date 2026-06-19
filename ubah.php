<?php
require "functions.php";

// Validasi: pastikan parameter id ada di URL sebelum digunakan
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    echo "
        <script>
            alert('ID tidak valid');
            document.location.href='index.php';
        </script>
    ";
    exit;
}

$id = $_GET["id"];

// Cek apakah tombol submit sudah ditekan
if (isset($_POST["submit"])) {
    // Cek keberhasilan ubah data
    // BUG LAMA: kode asli memanggil tambah($_POST), bukan ubah($_POST),
    // sehingga setiap "update" malah menambah baris data baru.
    if (ubah($_POST) > 0) {
        echo "
            <script>
                alert('Data Berhasil Diubah');
                document.location.href='index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Diubah');
                document.location.href='index.php';
            </script>
        ";
    }
}

// BUG LAMA: query("SELECT * FROM mahasiswa")[0] selalu mengambil baris
// PERTAMA di tabel, bukan baris sesuai $id dari URL.
// Diperbaiki dengan cariById() yang memakai prepared statement (aman dari SQL Injection).
$mhs = cariById($id);

// Jika data dengan id tersebut tidak ditemukan, kembali ke index
if (!$mhs) {
    echo "
        <script>
            alert('Data tidak ditemukan');
            document.location.href='index.php';
        </script>
    ";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Data Mahasiswa</title>
</head>
<body>
    <h1>Ubah Data Mahasiswa</h1>
    <form action="" method="POST">
        <ul>
            <!-- BUG LAMA: tidak ada field id, sehingga functions.php
                 tidak tahu baris mana yang harus diupdate. -->
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($mhs["id"]); ?>">
            <li>
                <label>NAMA :</label>
                <input type="text" name="nama" required
                value="<?php echo htmlspecialchars($mhs["nama"]); ?>">
            </li>
            <li>
                <label>NPM :</label>
                <input type="text" name="npm" required
                value="<?php echo htmlspecialchars($mhs["npm"]); ?>">
            </li>
            <li>
                <label>JURUSAN :</label>
                <input type="text" name="jurusan" required
                value="<?php echo htmlspecialchars($mhs["jurusan"]); ?>">
            </li>
            <li>
                <label>EMAIL :</label>
                <input type="email" name="email" required
                value="<?php echo htmlspecialchars($mhs["email"]); ?>">
            </li>
            <li>
                <button type="submit" name="submit">Ubah Data</button>
            </li>
        </ul>
    </form>
</body>
</html>
