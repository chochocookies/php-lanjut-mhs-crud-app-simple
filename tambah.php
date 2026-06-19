<?php
require "functions.php";

// Cek apakah tombol submit sudah ditekan
if (isset($_POST["submit"])) {
    // Cek keberhasilan penambahan data
    if (tambah($_POST) > 0) {
        echo "
            <script>
                alert('Data Berhasil Disimpan');
                document.location.href='index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Disimpan');
                document.location.href='index.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Data</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>

    <form action="" method="POST">
        <ul>
            <li>
                <label for="nama">NAMA :</label>
                <input type="text" name="nama" id="nama" required>
            </li>
            <li>
                <label for="npm">NPM :</label>
                <input type="text" name="npm" id="npm" required>
            </li>
            <li>
                <label for="jurusan">JURUSAN :</label>
                <input type="text" name="jurusan" id="jurusan" required>
            </li>
            <li>
                <label for="email">EMAIL :</label>
                <input type="email" name="email" id="email" required>
            </li>
            <li>
                <button type="submit" name="submit">Tambah Data Mahasiswa</button>
            </li>
        </ul>
    </form>
</body>
</html>
