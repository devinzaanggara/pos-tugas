<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
    header("location:login.php");
    exit();
}
include "koneksi.php";

// Set default username jika tidak ada di session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Kasir';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Pro - Point of Sale</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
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

        /* Container Utama */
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
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f0f0f0;
            padding: 10px 20px;
            border-radius: 50px;
        }

        .user-badge i {
            font-size: 20px;
            color: #667eea;
        }

        .logout-btn {
            background: linear-gradient(135deg, #f56565 0%, #ed64a6 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
        }

        /* Grid Layout */
        .dashboard {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        /* Panel Transaksi */
        .transaction-panel {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #333;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .form-group input[readonly] {
            background: #f8f9fa;
            cursor: not-allowed;
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 15px;
            color: white;
        }

        .card i {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .card-label {
            font-size: 12px;
            opacity: 0.9;
        }

        .card-value {
            font-size: 28px;
            font-weight: 700;
            margin-top: 5px;
        }

        /* Button */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }

        /* Daftar Barang Panel */
        .products-panel {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            max-height: 80vh;
            overflow-y: auto;
        }

        .product-grid {
            display: grid;
            gap: 15px;
        }

        .product-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .product-item:hover {
            transform: translateX(5px);
            border-color: #667eea;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .product-name {
            font-weight: 700;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
        }

        .product-price {
            color: #667eea;
            font-weight: 700;
            font-size: 18px;
        }

        .product-stock {
            color: #888;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Scrollbar */
        .products-panel::-webkit-scrollbar {
            width: 8px;
        }

        .products-panel::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .products-panel::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        /* Animasi */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard > * {
            animation: slideIn 0.5s ease-out;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-cash-register"></i> Kasir Pro</h1>
            <p>Point of Sale System</p>
        </div>
        <div class="user-info">
            <div class="user-badge">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($username); ?></span>
                <i class="fas fa-tag"></i>
                <span style="color:#667eea; font-weight:700;">Kasir</span>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Panel Transaksi -->
        <div class="transaction-panel">
            <div class="section-title">
                <i class="fas fa-shopping-cart"></i> Form Transaksi
            </div>
            
            <form method="POST" action="proses_transaksi.php" id="transaksiForm">
                <div class="form-group">
                    <label><i class="fas fa-box"></i> Pilih Barang</label>
                    <select name="id_barang" id="id_barang" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
                        if ($barang && mysqli_num_rows($barang) > 0) {
                            while ($b = mysqli_fetch_array($barang)) {
                                echo "<option value='".$b['id']."' data-harga='".$b['harga']."' data-nama='".htmlspecialchars($b['nama_barang'])."' data-stok='".$b['stok']."'>".htmlspecialchars($b['nama_barang'])." - Rp ".number_format($b['harga'],0,',','.')." (Stok: ".$b['stok'].")</option>";
                            }
                        } else {
                            echo "<option value=''>-- Belum ada barang --</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill"></i> Harga Satuan</label>
                    <input type="number" name="harga" id="harga" readonly required placeholder="Harga otomatis">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calculator"></i> Jumlah Beli</label>
                    <input type="number" name="jumlah" id="jumlah" required placeholder="Masukkan jumlah" min="1">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-percent"></i> Diskon (%)</label>
                    <input type="number" name="diskon" id="diskon" value="0" placeholder="0">
                </div>

                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="card">
                        <i class="fas fa-chart-line"></i>
                        <div class="card-label">Subtotal</div>
                        <div class="card-value" id="subtotalDisplay">Rp 0</div>
                    </div>
                    <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-tags"></i>
                        <div class="card-label">Total Setelah Diskon</div>
                        <div class="card-value" id="totalDisplay">Rp 0</div>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-wallet"></i> Uang Bayar</label>
                    <input type="number" name="bayar" id="bayar" required placeholder="Masukkan uang bayar">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-undo-alt"></i> Kembalian</label>
                    <input type="text" id="kembalian" readonly style="background:#e8f5e9; font-size:20px; font-weight:700;">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> Proses Transaksi
                </button>
            </form>
        </div>

        <!-- Panel Daftar Barang -->
        <div class="products-panel">
            <div class="section-title">
                <i class="fas fa-boxes"></i> Daftar Barang
            </div>
            <div class="product-grid" id="productList">
                <?php
                $barang_list = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY id DESC");
                if ($barang_list && mysqli_num_rows($barang_list) > 0) {
                    while ($item = mysqli_fetch_array($barang_list)) {
                        echo "
                        <div class='product-item' data-id='{$item['id']}' data-harga='{$item['harga']}' data-nama='".htmlspecialchars($item['nama_barang'])."'>
                            <div class='product-name'>".htmlspecialchars($item['nama_barang'])."</div>
                            <div class='product-price'>Rp " . number_format($item['harga'],0,',','.') . "</div>
                            <div class='product-stock'>Stok: {$item['stok']}</div>
                        </div>";
                    }
                } else {
                    echo "<p style='text-align:center; color:#999;'>Belum ada barang tersedia</p>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-fill dari klik produk
    const productItems = document.querySelectorAll('.product-item');
    productItems.forEach(item => {
        item.addEventListener('click', function() {
            const id = this.dataset.id;
            const harga = this.dataset.harga;
            
            // Set select option
            const select = document.getElementById('id_barang');
            for(let i = 0; i < select.options.length; i++) {
                if(select.options[i].value == id) {
                    select.selectedIndex = i;
                    break;
                }
            }
            
            document.getElementById('harga').value = harga;
            document.getElementById('jumlah').focus();
            hitungTotal();
        });
    });

    // Event listeners
    const idBarangSelect = document.getElementById('id_barang');
    if (idBarangSelect) {
        idBarangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const harga = selectedOption.dataset.harga;
            if (harga) {
                document.getElementById('harga').value = harga;
            }
            hitungTotal();
        });
    }

    const jumlahInput = document.getElementById('jumlah');
    const diskonInput = document.getElementById('diskon');
    const bayarInput = document.getElementById('bayar');
    
    if (jumlahInput) jumlahInput.addEventListener('input', hitungTotal);
    if (diskonInput) diskonInput.addEventListener('input', hitungTotal);
    if (bayarInput) bayarInput.addEventListener('input', hitungKembalian);

    function hitungTotal() {
        const harga = parseInt(document.getElementById('harga').value) || 0;
        const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
        const diskon = parseInt(document.getElementById('diskon').value) || 0;
        
        const subtotal = harga * jumlah;
        const total = subtotal - (subtotal * diskon / 100);
        
        // Format ke Rupiah
        document.getElementById('subtotalDisplay').innerHTML = 'Rp ' + formatRupiah(subtotal);
        document.getElementById('totalDisplay').innerHTML = 'Rp ' + formatRupiah(total);
        
        hitungKembalian();
        return total;
    }

    function hitungKembalian() {
        const totalText = document.getElementById('totalDisplay').innerHTML;
        const total = parseInt(totalText.replace(/[^0-9]/g, '')) || 0;
        const bayar = parseInt(document.getElementById('bayar').value) || 0;
        const kembalian = bayar - total;
        
        const kembalianField = document.getElementById('kembalian');
        if (kembalian >= 0) {
            kembalianField.value = 'Rp ' + formatRupiah(kembalian);
            kembalianField.style.background = '#e8f5e9';
            kembalianField.style.color = '#2e7d32';
        } else {
            kembalianField.value = 'Kurang: Rp ' + formatRupiah(Math.abs(kembalian));
            kembalianField.style.background = '#ffebee';
            kembalianField.style.color = '#c62828';
        }
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    // Validasi sebelum submit
    const transaksiForm = document.getElementById('transaksiForm');
    if (transaksiForm) {
        transaksiForm.addEventListener('submit', function(e) {
            const bayar = parseInt(document.getElementById('bayar').value) || 0;
            const totalText = document.getElementById('totalDisplay').innerHTML;
            const total = parseInt(totalText.replace(/[^0-9]/g, '')) || 0;
            
            if (bayar < total) {
                e.preventDefault();
                alert('⚠️ Uang bayar kurang! Total yang harus dibayar: Rp ' + formatRupiah(total));
                document.getElementById('bayar').focus();
                return false;
            }
            
            if (bayar === 0) {
                e.preventDefault();
                alert('⚠️ Masukkan jumlah uang bayar!');
                return false;
            }
            
            if (total === 0) {
                e.preventDefault();
                alert('⚠️ Silakan pilih barang terlebih dahulu!');
                return false;
            }
        });
    }
</script>
</body>
</html>