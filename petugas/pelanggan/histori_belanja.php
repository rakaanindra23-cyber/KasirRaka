<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query_p = mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'");
$pelanggan = mysqli_fetch_array($query_p);

if(!$pelanggan) {
    echo "<script>alert('Data pelanggan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$current_dir = 'pelanggan'; 

// Hitung statistik
$total_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM penjualan WHERE PelangganID='$id'"));
$total_belanja_query = mysqli_query($conn, "SELECT SUM(TotalHarga) as total FROM penjualan WHERE PelangganID='$id'");
$total_belanja = mysqli_fetch_array($total_belanja_query)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Belanja - <?= $pelanggan['NamaPelanggan']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body { 
            background: #f8f9fd;
            min-height: 100vh;
            color: #2d3748;
        }

        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }

        .content-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Back Button */
        .back-button {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            transform: translateX(-5px);
        }

        /* Customer Header Card */
        .customer-header {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .customer-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .customer-details h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #2d3748;
            margin: 0 0 8px 0;
        }

        .customer-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #718096;
        }

        .meta-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .meta-icon.phone {
            background: rgba(72, 187, 120, 0.1);
            color: #48bb78;
        }

        .meta-icon.address {
            background: rgba(246, 173, 85, 0.1);
            color: #f6ad55;
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }

        .stat-label {
            font-size: 0.8rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 900;
            color: #2d3748;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 30px;
        }

        .table-title {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
        }

        /* Table Styling */
        .table-modern {
            margin: 0;
        }

        .table-modern thead th {
            background: #f7fafc;
            color: #4a5568;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 18px 25px;
        }

        .table-modern tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s;
        }

        .table-modern tbody tr:hover {
            background: #f7fafc;
        }

        .table-modern tbody td {
            padding: 20px 25px;
            vertical-align: middle;
            border: none;
        }

        .date-display {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.95rem;
        }

        .time-display {
            color: #a0aec0;
            font-size: 0.8rem;
        }

        .price-display {
            font-weight: 800;
            color: #48bb78;
            font-size: 1.1rem;
        }

        /* Product Badges */
        .product-container {
            background: #f7fafc;
            padding: 12px;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .product-badge {
            background: white;
            border: 2px solid #e2e8f0;
            color: #4a5568;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .product-qty {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.75rem;
        }

        /* Action Button */
        .btn-invoice {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .btn-invoice:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-title {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .empty-subtitle {
            color: #718096;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .customer-info {
                flex-direction: column;
                text-align: center;
            }

            .customer-meta {
                justify-content: center;
            }

            .stats-row {
                grid-template-columns: 1fr;
            }

            .table-modern {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../../template/sidebar.php'; ?>
        
        <div class="main-container flex-grow-1">
            <div class="content-wrapper">
                
                <!-- Back Button -->
                <a href="index.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar Pelanggan
                </a>

                <!-- Customer Header -->
                <div class="customer-header">
                    <div class="customer-info">
                        <div class="customer-avatar">
                            <?= strtoupper(substr($pelanggan['NamaPelanggan'], 0, 1)); ?>
                        </div>
                        <div class="customer-details">
                            <h2><?= $pelanggan['NamaPelanggan']; ?></h2>
                            <div class="customer-meta">
                                <div class="meta-item">
                                    <div class="meta-icon phone">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <span><?= $pelanggan['NomorTelepon']; ?></span>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-icon address">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <span><?= $pelanggan['Alamat']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-value"><?= $total_transaksi; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-label">Total Belanja</div>
                        <div class="stat-value">Rp <?= number_format($total_belanja); ?></div>
                    </div>
                </div>

                <!-- History Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3 class="table-title">
                            <i class="fas fa-history me-2"></i>
                            Riwayat Transaksi
                        </h3>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Tanggal & Waktu</th>
                                    <th>Total Transaksi</th>
                                    <th>Produk yang Dibeli</th>
                                    <th class="text-center">Nota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sql = "SELECT * FROM penjualan WHERE PelangganID='$id' ORDER BY TanggalPenjualan DESC";
                                $query = mysqli_query($conn, $sql);
                                
                                if(mysqli_num_rows($query) > 0) {
                                    while($t = mysqli_fetch_array($query)){
                                        $pID = $t['PenjualanID'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="date-display"><?= date('d M Y', strtotime($t['TanggalPenjualan'])); ?></div>
                                        <div class="time-display"><?= date('H:i', strtotime($t['TanggalPenjualan'])); ?> WIB</div>
                                    </td>
                                    <td>
                                        <div class="price-display">Rp <?= number_format($t['TotalHarga']); ?></div>
                                    </td>
                                    <td>
                                        <div class="product-container">
                                        <?php 
                                        $detail = mysqli_query($conn, "SELECT d.*, p.NamaProduk FROM detailpenjualan d JOIN produk p ON d.ProdukID = p.ProdukID WHERE d.PenjualanID='$pID'");
                                        while($d = mysqli_fetch_array($detail)){
                                            echo '<div class="product-badge">
                                                    '.$d['NamaProduk'].'
                                                    <span class="product-qty">'.$d['JumlahProduk'].'x</span>
                                                  </div>';
                                        }
                                        ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="../penjualan/detail.php?id=<?= $pID; ?>" class="btn-invoice" title="Lihat Nota">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='4' class='border-0'>
                                            <div class='empty-state'>
                                                <div class='empty-icon'><i class='fas fa-shopping-basket'></i></div>
                                                <div class='empty-title'>Belum Ada Transaksi</div>
                                                <div class='empty-subtitle'>Pelanggan ini belum pernah melakukan pembelian</div>
                                            </div>
                                          </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>