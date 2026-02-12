<?php 
session_start();
include '../../main/connect.php';

// Proteksi: Pastikan user login
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];

// Ambil data penjualan & pelanggan
$query = mysqli_query($conn, "SELECT * FROM penjualan 
          JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
          WHERE PenjualanID = '$id'");
$data = mysqli_fetch_array($query);

// Jika ID tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #<?= $id; ?> - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fd; min-height: 100vh; color: #2d3748; }
        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }
        .content-wrapper { max-width: 850px; margin: 0 auto; }
        
        /* Navigation & Badges */
        .back-button {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; text-decoration: none;
            padding: 10px 20px; border-radius: 12px;
            font-weight: 600; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .back-button:hover { background: rgba(255, 255, 255, 0.25); color: white; transform: translateX(-5px); }
        .transaction-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white; padding: 8px 20px; border-radius: 20px; font-weight: 700;
        }

        /* Card Receipt */
        .receipt-card {
            background: white; border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden; margin-top: 25px; position: relative;
        }
        .receipt-accent { height: 10px; background: linear-gradient(90deg, #667eea, #764ba2); }
        .receipt-body { padding: 45px; }

        /* Header Info */
        .store-name { font-size: 2.2rem; font-weight: 900; color: #667eea; letter-spacing: -1px; }
        .receipt-label { color: #a0aec0; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; }
        
        .info-box {
            background: #f7fafc; padding: 18px; border-radius: 15px;
            border-left: 4px solid #667eea; height: 100%;
        }
        .info-label { color: #718096; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { color: #2d3748; font-weight: 700; font-size: 0.95rem; }

        /* Table Styling */
        .receipt-table-container { background: #f7fafc; border-radius: 15px; overflow: hidden; margin: 30px 0; }
        .table-custom-header {
            background: #edf2f7; color: #4a5568; font-weight: 700;
            font-size: 0.75rem; text-transform: uppercase; padding: 15px 25px;
        }
        .product-row td { padding: 18px 25px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        .product-name { font-weight: 700; color: #2d3748; }
        .qty-badge { background: #667eea; color: white; padding: 4px 12px; border-radius: 8px; font-weight: 700; }

        /* Total Section */
        .total-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px; border-radius: 18px; color: white;
        }
        .total-amount { font-size: 2.2rem; font-weight: 900; margin: 0; }

        @media print {
            .no-print { display: none !important; }
            .main-container { background: white !important; padding: 0; }
            .receipt-card { box-shadow: none; border: 1px solid #eee; margin: 0; }
            body { background: white; }
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="content-wrapper">
        
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="index.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <div class="transaction-badge">
                <i class="fas fa-receipt me-2"></i> #<?= $id; ?>
            </div>
        </div>

        <div class="receipt-card">
            <div class="receipt-accent"></div>
            
            <div class="receipt-body">
                <div class="text-center mb-5">
                    <h1 class="store-name mb-1">KASIR RAKA</h1>
                    <p class="receipt-label mb-0">Nota Transaksi Digital</p>
                    <small class="text-muted">Pekanbaru, Riau • 0812-XXXX-XXXX</small>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Pelanggan</div>
                            <div class="info-value text-uppercase"><?= $data['NamaPelanggan']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="info-label">Waktu Transaksi</div>
                            <div class="info-value"><?= date('d M Y, H:i', strtotime($data['TanggalPenjualan'])); ?></div>
                        </div>
                    </div>
                </div>

                <div class="receipt-table-container">
                    <table class="table table-borderless m-0">
                        <thead class="table-custom-header">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $detail = mysqli_query($conn, "SELECT * FROM detailpenjualan 
                                      JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID 
                                      WHERE PenjualanID = '$id'");
                            while($d = mysqli_fetch_array($detail)){
                            ?>
                            <tr class="product-row">
                                <td>
                                    <div class="product-name"><?= $d['NamaProduk']; ?></div>
                                    <small class="text-muted">Rp <?= number_format($d['Harga']); ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="qty-badge"><?= $d['JumlahProduk']; ?></span>
                                </td>
                                <td class="text-end fw-bold">
                                    Rp <?= number_format($d['Subtotal']); ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="total-section d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-uppercase small fw-bold" style="opacity: 0.8;">Total Bayar</span>
                    </div>
                    <div class="total-amount">
                        Rp <?= number_format($data['TotalHarga']); ?>
                    </div>
                </div>

                <div class="row align-items-center border-top pt-4">
                    <div class="col-sm-8">
                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-quote-left text-primary mt-1"></i>
                            <p class="small text-muted mb-0">
                                <strong>Terima Kasih!</strong><br>
                                Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan kecuali ada perjanjian sebelumnya.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-4 text-end">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=INV-<?= $id; ?>" alt="QR Code">
                    </div>
                </div>

                <div class="no-print mt-5 d-flex gap-2 justify-content-center">
                    <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                        <i class="fas fa-print me-2"></i> Cetak Struk
                    </button>
                    <a href="index.php" class="btn btn-light border px-4 py-2 fw-bold">
                        Transaksi Baru
                    </a>
                </div>

                <div class="d-none d-print-block text-center mt-4 border-top pt-3">
                    <small class="text-muted">Dicetak otomatis oleh Sistem Kasir Raka pada <?= date('d/m/Y H:i:s'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>