<?php
session_start();
include "koneksi.php";

// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['username'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Query cek user
    $query = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $data = mysqli_query($conn, $query);
    
    if (!$data) {
        die("Query Error: " . mysqli_error($conn));
    }
    
    $cek = mysqli_num_rows($data);
    
    if ($cek > 0) {
        $d = mysqli_fetch_assoc($data);
        $_SESSION['role'] = $d['role'];
        $_SESSION['username'] = $d['username']; // PASTIKAN INI ADA
        $_SESSION['user_id'] = $d['id'];
        
        // Redirect berdasarkan role
        if ($d['role'] == 'admin') {
            header("Location: admin.php");
            exit();
        } else {
            header("Location: kasir.php");
            exit();
        }
    } else {
        echo "<script>
            alert('Login gagal! Username atau password salah.');
            window.location='login.php';
        </script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>