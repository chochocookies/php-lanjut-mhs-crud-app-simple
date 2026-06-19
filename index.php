<?php
require "functions.php";
$mahasiswa = query("SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HALAMAN ADMIN</title>
</head>
<body>
    <h1>DAFTAR MAHASISWA</h1>
    <a href="tambah.php">Tambah Data Mahasiswa</a>
    <br>
    <br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td>No.</td>
            <td>Aksi</td>
            <td>Nama</td>
            <td>NPM</td>
            <td>Jurusan</td>
            <td>Email</td>
        </tr>
        <?php $i = 1; ?>
        <?php foreach ($mahasiswa as $row): ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <!-- BUG LAMA: link ubah.php tidak menyertakan ?id=...,
                     sehingga halaman ubah tidak tahu data mana yang diedit. -->
                <a href="ubah.php?id=<?php echo $row["id"]; ?>">Ubah</a> |
                <a href="hapus.php?id=<?php echo $row["id"]; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
            </td>
            <!-- htmlspecialchars() ditambahkan untuk mencegah XSS -->
            <td><?php echo htmlspecialchars($row["nama"]); ?></td>
            <td><?php echo htmlspecialchars($row["npm"]); ?></td>
            <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>
