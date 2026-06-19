<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phplanjut");

// Selalu cek koneksi agar error mudah dilacak
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

/**
 * Mengambil seluruh data dari query SELECT sederhana (tanpa parameter user).
 * Untuk query yang melibatkan input user, gunakan prepared statement
 * seperti pada fungsi cariById() di bawah.
 */
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil satu data mahasiswa berdasarkan ID, aman dari SQL Injection
 * karena menggunakan prepared statement.
 */
function cariById($id)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

/**
 * Menambah data mahasiswa baru. Menggunakan prepared statement
 * sehingga aman dari SQL Injection.
 */
function tambah($data)
{
    global $conn;
    $nama    = $data["nama"];
    $npm     = $data["npm"];
    $jurusan = $data["jurusan"];
    $email   = $data["email"];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO mahasiswa (nama, npm, jurusan, email) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $npm, $jurusan, $email);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

/**
 * Menghapus data mahasiswa berdasarkan ID. Menggunakan prepared statement.
 */
function hapus($id)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "DELETE FROM mahasiswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

/**
 * Mengubah (update) data mahasiswa berdasarkan ID. Menggunakan prepared statement.
 * Sebelumnya bug: tambah.php/ubah.php memanggil tambah() saat update,
 * sehingga data baru malah ditambahkan, bukan diubah.
 */
function ubah($data)
{
    global $conn;
    $id      = $data["id"];
    $nama    = $data["nama"];
    $npm     = $data["npm"];
    $jurusan = $data["jurusan"];
    $email   = $data["email"];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE mahasiswa SET nama = ?, npm = ?, jurusan = ?, email = ? WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $npm, $jurusan, $email, $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}
