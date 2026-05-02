<?php
// test_koneksi.php - buat file ini untuk cek koneksi dan data
include "koneksi.php";

echo "<h2>Test Koneksi Database</h2>";

// Cek tabel users
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<h3>Data Users:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Role</th></tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['password'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Cek struktur tabel
echo "<h3>Struktur Tabel Users:</h3>";
$describe = mysqli_query($conn, "DESCRIBE users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($col = mysqli_fetch_assoc($describe)) {
    echo "<tr>";
    echo "<td>" . $col['Field'] . "</td>";
    echo "<td>" . $col['Type'] . "</td>";
    echo "<td>" . $col['Null'] . "</td>";
    echo "<td>" . $col['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>