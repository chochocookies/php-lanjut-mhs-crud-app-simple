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

if (hapus($id) > 0) {
    echo "
        <script>
            alert('Data Berhasil Dihapus');
            document.location.href='index.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Data Gagal Dihapus');
            document.location.href='index.php';
        </script>
    ";
}
