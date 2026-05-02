<?php
echo "<h2>Test System Kasir Mini</h2>";

// Test 1: Koneksi database
echo "<h3>1. Testing Koneksi Database:</h3>";
$conn = mysqli_connect("localhost", "root", "", "mini_kasir");

if (!$conn) {
    echo "❌ Koneksi GAGAL: " . mysqli_connect_error() . "<br>";
    echo "Solusi: Pastikan MySQL sedang berjalan di XAMPP<br>";
} else {
    echo "✅ Koneksi BERHASIL<br>";
    
    // Test 2: Cek tabel users
    echo "<h3>2. Testing Tabel Users:</h3>";
    $query = "SHOW TABLES LIKE 'users'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 0) {
        echo "❌ Tabel 'users' TIDAK ADA<br>";
        echo "Solusi: Jalankan query SQL untuk membuat tabel<br>";
    } else {
        echo "✅ Tabel 'users' ADA<br>";
        
        // Test 3: Cek data users
        $query = "SELECT * FROM users";
        $result = mysqli_query($conn, $query);
        $count = mysqli_num_rows($result);
        
        echo "Jumlah data users: $count<br>";
        
        if ($count == 0) {
            echo "❌ TIDAK ADA data users<br>";
            echo "Solusi: Insert data admin dan kasir<br>";
        } else {
            echo "✅ Data users tersedia<br>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Username</th><th>Password</th><th>Role</th></tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['password'] . "</td>";
                echo "<td>" . $row['role'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
    
    mysqli_close($conn);
}
?>