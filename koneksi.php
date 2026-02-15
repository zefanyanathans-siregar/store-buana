<?php
$host = "localhost";
$user = "root";
$pass = "zefanya123"; // UPDATE KE PASSWORD LU INI
$db   = "db_buana";

// Simpan ke variabel $conn
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi biar gak nebak-nebak
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>