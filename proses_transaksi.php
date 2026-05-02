<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("location:login.php");
}
include "koneksi.php";

function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * $diskon / 100);
}

if (isset($_POST['id_barang'])) {
    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $diskon = mysqli_real_escape_string($conn, $_POST['diskon']);
    $bayar = mysqli_real_escape_string($conn, $_POST['bayar']);
    
    $subtotal = $harga * $jumlah;
    $total = hitungDiskon($subtotal, $diskon);
    
    // Validasi uang bayar kurang
    if ($bayar < $total) {
        echo "<script>alert('Uang bayar kurang! Total yang harus dibayar: Rp " . number_format($total,0,',','.') . "'); window.location='kasir.php';</script>";
        exit();
    }
    
    $kembalian = $bayar - $total;
    
    // Insert transaksi
    $query = "INSERT INTO transaksi (tanggal, total, bayar, kembalian, id_kasir) VALUES (NOW(), '$total', '$bayar', '$kembalian', '1')";
    
    if (mysqli_query($conn, $query)) {
        // Update stok barang
        $update_stok = "UPDATE barang SET stok = stok - $jumlah WHERE id = '$id_barang'";
        mysqli_query($conn, $update_stok);
        
        // Tampilan struk modern
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Struk Pembayaran - Kasir Pro</title>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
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
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                }
                .struk-card {
                    background: white;
                    max-width: 450px;
                    width: 100%;
                    border-radius: 20px;
                    overflow: hidden;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    animation: slideIn 0.5s ease-out;
                }
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateY(30px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                .struk-header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                }
                .struk-header i {
                    font-size: 50px;
                    margin-bottom: 10px;
                }
                .struk-header h1 {
                    font-size: 24px;
                }
                .struk-body {
                    padding: 30px;
                }
                .info-row {
                    display: flex;
                    justify-content: space-between;
                    padding: 12px 0;
                    border-bottom: 1px dashed #e0e0e0;
                }
                .info-label {
                    font-weight: 600;
                    color: #555;
                }
                .info-value {
                    font-weight: 700;
                    color: #333;
                }
                .total-row {
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 12px;
                    margin: 20px 0;
                }
                .total-row .info-label {
                    font-size: 18px;
                }
                .total-row .info-value {
                    font-size: 24px;
                    color: #667eea;
                }
                .kembalian-row {
                    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
                    padding: 15px;
                    border-radius: 12px;
                    margin: 10px 0;
                }
                .kembalian-row .info-value {
                    color: #2e7d32;
                    font-size: 28px;
                }
                .struk-footer {
                    padding: 20px 30px;
                    text-align: center;
                    border-top: 1px solid #e0e0e0;
                    background: #fafafa;
                }
                .btn-group {
                    display: flex;
                    gap: 15px;
                    margin-top: 20px;
                }
                .btn {
                    flex: 1;
                    padding: 12px;
                    border: none;
                    border-radius: 10px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    text-decoration: none;
                    text-align: center;
                    transition: transform 0.2s;
                }
                .btn-primary {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                }
                .btn-secondary {
                    background: #e0e0e0;
                    color: #333;
                }
                .btn:hover {
                    transform: translateY(-2px);
                }
                @media print {
                    .btn-group {
                        display: none;
                    }
                    body {
                        background: white;
                        padding: 0;
                    }
                    .struk-card {
                        box-shadow: none;
                    }
                }
            </style>
        </head>
        <body>
            <div class="struk-card">
                <div class="struk-header">
                    <i class="fas fa-receipt"></i>
                    <h1>STRUK PEMBAYARAN</h1>
                    <p>Kasir Pro System</p>
                </div>
                <div class="struk-body">
                    <div class="info-row">
                        <span class="info-label">Tanggal</span>
                        <span class="info-value"><?php echo date('d/m/Y H:i:s'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kasir</span>
                        <span class="info-value"><?php echo $_SESSION['username']; ?></span>
                    </div>
                    
                    <div class="total-row">
                        <div class="info-row" style="border: none;">
                            <span class="info-label">Subtotal</span>
                            <span class="info-value">Rp <?php echo number_format($subtotal,0,',','.'); ?></span>
                        </div>
                        <div class="info-row" style="border: none;">
                            <span class="info-label">Diskon</span>
                            <span class="info-value"><?php echo $diskon; ?>%</span>
                        </div>
                        <div class="info-row" style="border: none;">
                            <span class="info-label">Total Bayar</span>
                            <span class="info-value">Rp <?php echo number_format($total,0,',','.'); ?></span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Uang Dibayar</span>
                        <span class="info-value">Rp <?php echo number_format($bayar,0,',','.'); ?></span>
                    </div>
                    
                    <div class="kembalian-row">
                        <div class="info-row" style="border: none;">
                            <span class="info-label">Kembalian</span>
                            <span class="info-value">Rp <?php echo number_format($kembalian,0,',','.'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="struk-footer">
                    <p style="margin-bottom: 15px;">Terima kasih telah berbelanja!</p>
                    <div class="btn-group">
                        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
                        <a href="kasir.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
            </div>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
        </body>
        </html>
        <?php
    } else {
        echo "<script>alert('Gagal menyimpan transaksi!'); window.location='kasir.php';</script>";
    }
}
?>