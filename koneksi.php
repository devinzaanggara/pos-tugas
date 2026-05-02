<?php
// koneksi.php
$host = "localhost";
$user = "root";
$password = ""; // Kosongkan untuk XAMPP default
$database = "mini_kasir";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Untuk debugging - hapus nanti
// echo "Koneksi berhasil ke database $database";
?>