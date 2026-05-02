<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit();
}
include "koneksi.php";

// Ambil statistik untuk dashboard
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"))['total'];
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM barang"))['total'];

// Transaksi terbaru
$transaksi_terbaru = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kasir Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo h1 {
            font-size: 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo p {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
            padding: 10px 20px;
            border-radius: 50px;
        }

        .user-badge i {
            font-size: 20px;
            color: #667eea;
        }

        .user-badge .role {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4px 12px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: 600;
        }

        .logout-btn {
            background: linear-gradient(135deg, #f56565 0%, #ed64a6 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245,101,101,0.3);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
            animation: fadeInUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
                    top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 800;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        /* Menu Grid */
        .menu-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 28px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: block;
            animation: fadeInUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #667eea, #764ba2) border-box;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: height 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 0;
        }

        .menu-card:hover::before {
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4), 0 0 30px rgba(118, 75, 162, 0.3);
            border-color: #667eea;
        }

        .menu-card:hover i,
        .menu-card:hover h3,
        .menu-card:hover p {
            position: relative;
            z-index: 1;
            color: white;
        }

        .menu-card i {
            font-size: 55px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: pulse 2s infinite;
        }

        .menu-card:hover i {
            background: white;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transform: scale(1.2) rotate(5deg);
            animation: bounce 0.6s ease;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% { transform: scale(1.2) rotate(5deg); }
            40%, 43% { transform: scale(1.3) rotate(-5deg); }
            70% { transform: scale(1.25) rotate(3deg); }
            90% { transform: scale(1.2) rotate(-2deg); }
        }

        .menu-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .menu-card p {
            color: #666;
            font-size: 13px;
            transition: all 0.3s;
        }

        /* Recent Transactions */
        .recent-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            animation: fadeInUp 0.5s ease-out;
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .recent-header h3 {
            font-size: 18px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recent-header a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            background: #f8f9fa;
            color: #555;
            font-weight: 600;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }

        .badge-success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        tr:hover {
            background: #fafafa;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 12px;
            margin-top: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .stats-grid {
                gap: 15px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
            
            .stat-info h3 {
                font-size: 22px;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
            <p>Kelola toko Anda dengan mudah</p>
        </div>
        <div class="user-info">
            <div class="user-badge">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="role"><i class="fas fa-shield-alt"></i> Admin</span>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo number_format($total_barang, 0, ',', '.'); ?></h3>
                <p>Total Barang</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-cubes"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo number_format($total_stok, 0, ',', '.'); ?></h3>
                <p>Total Stok</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo number_format($total_transaksi, 0, ',', '.'); ?></h3>
                <p>Total Transaksi</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                <p>Total Pendapatan</p>
            </div>
        </div>
    </div>

    <!-- Menu Cards -->
    <div class="menu-section">
        <div class="section-title">
            <i class="fas fa-cog"></i>
            <span>Menu Administrasi</span>
        </div>
        <div class="menu-grid">
            <a href="barang.php" class="menu-card">
                <i class="fas fa-plus-circle"></i>
                <h3>Tambah Barang</h3>
                <p>Menambahkan produk baru ke dalam sistem</p>
            </a>
            <a href="tampil_barang.php" class="menu-card">
                <i class="fas fa-list-ul"></i>
                <h3>Kelola Barang</h3>
                <p>Lihat, edit, dan hapus data barang</p>
            </a>
            <a href="tampil_transaksi.php" class="menu-card">
                <i class="fas fa-chart-bar"></i>
                <h3>Laporan Transaksi</h3>
                <p>Lihat semua riwayat transaksi</p>
            </a>
            <a href="kasir.php" class="menu-card">
                <i class="fas fa-cash-register"></i>
                <h3>Mode Kasir</h3>
                <p>Buka halaman kasir untuk transaksi</p>
            </a>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="recent-section">
        <div class="recent-header">
            <h3>
                <i class="fas fa-clock"></i>
                Transaksi Terbaru
            </h3>
            <a href="tampil_transaksi.php">Lihat Semua →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($transaksi_terbaru) > 0) {
                    while ($row = mysqli_fetch_assoc($transaksi_terbaru)) {
                        $status = $row['kembalian'] >= 0 ? 'Selesai' : 'Pending';
                        $status_class = $row['kembalian'] >= 0 ? 'badge-success' : 'badge-warning';
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($row['bayar'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($row['kembalian'], 0, ',', '.'); ?></td>
                            <td><span class="badge-success">✓ Selesai</span></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>Belum ada transaksi</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 Kasir Pro System - Point of Sale Terintegrasi</p>
    </div>
</div>
</body>
</html>