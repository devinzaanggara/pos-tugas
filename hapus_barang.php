<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:login.php");
}
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "DELETE FROM barang WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='tampil_barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus barang!'); window.location='tampil_barang.php';</script>";
    }
} else {
    header("location:tampil_barang.php");
}
?>