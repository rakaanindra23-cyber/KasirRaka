<?php 
session_start();
include '../../main/connect.php';

// Proteksi: Hanya Admin yang boleh masuk
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
if($_SESSION['role'] != 'admin') header("location:../../petugas/dashboard/index.php");

$id = $_GET['id'];

// Ambil data penjualan & pelanggan
$query = mysqli_query($conn, "SELECT * FROM penjualan 
          JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
          WHERE PenjualanID = '$id'");
$data = mysqli_fetch_array($query);

// Jika ID tidak ditemukan, kembalikan ke index
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?= $id; ?></title>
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
            max-width: 900px;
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
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            transform: translateX(-5px);
        }

        .transaction-badge {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* Receipt Card */
        .receipt-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
            margin-top: 25px;
        }

        .receipt-accent {
            height: 8px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .receipt-body {
            padding: 50px;
        }

        /* Header Section */
        .receipt-header {
            text-align: center;
            padding-bottom: 30px;
            margin-bottom: 30px;
            border-bottom: 2px dashed #e2e8f0;
        }

        .store-name {
            font-size: 2rem;
            font-weight: 900;
            color: #667eea;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .receipt-label {
            color: #a0aec0;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .receipt-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 25px;
        }

        .info-box {
            background: #f7fafc;
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            color: #718096;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            color: #2d3748;
            font-size: 1rem;
            font-weight: 700;
        }

        /* Table Section */
        .receipt-table {
            background: #f7fafc;
            border-radius: 15px;
            overflow: hidden;
            margin: 30px 0;
        }

        .table-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .receipt-table table {
            width: 100%;
            margin: 0;
        }

        .receipt-table thead th {
            background: #edf2f7;
            color: #4a5568;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 25px;
            border: none;
        }

        .receipt-table tbody td {
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .receipt-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-name {
            font-weight: 700;
            color: #2d3748;
            font-size: 0.95rem;
        }

        .product-id {
            color: #a0aec0;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .price-text {
            color: #718096;
            font-weight: 500;
        }

        .qty-badge {
            background: #667eea;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .subtotal-text {
            font-weight: 700;
            color: #2d3748;
            font-size: 1rem;
        }

        /* Total Section */
        .total-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 15px;
            margin-top: 20px;
        }

        .total-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .total-amount {
            color: white;
            font-size: 2rem;
            font-weight: 900;
            margin: 0;
        }

        /* Footer Info */
        .receipt-footer {
            background: #f7fafc;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #48bb78;
            margin-top: 30px;
        }

        .receipt-footer p {
            color: #4a5568;
            font-size: 0.85rem;
            margin: 0;
            line-height: 1.6;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-print-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-print-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        /* Print Timestamp */
        .print-timestamp {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 2px dashed #e2e8f0;
            color: #a0aec0;
            font-size: 0.8rem;
        }

        /* Print Styles */
        @media print {
            .no-print { display: none !important; }
            body { 
                background: white !important;
                color: black !important;
            }
            .main-container { 
                background: white !important; 
                padding: 0;
            }
            .receipt-card {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
            .receipt-body {
                padding: 30px;
            }
            .print-timestamp {
                display: block !important;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .receipt-body {
                padding: 30px 20px;
            }

            .receipt-info-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .store-name {
                font-size: 1.5rem;
            }

            .total-amount {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="no-print">
        <?php include '../../template/sidebar.php'; ?>
    </div>

    <div class="main-container flex-grow-1">
        <div class="content-wrapper">
            
            <!-- Navigation Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <a href="index.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
                <div class="transaction-badge">
                    <i class="fas fa-receipt me-2"></i>
                    ID: #<?= $id; ?>
                </div>
            </div>

            <!-- Receipt Card -->
            <div class="receipt-card">
                <div class="receipt-accent"></div>
                
                <div class="receipt-body">
                    <!-- Header -->
                    <div class="receipt-header">
                        <div class="store-name">KASIR RAKA</div>
                        <div class="receipt-label">Nota Transaksi Resmi</div>
                        
                        <div class="receipt-info-grid">
                            <div class="info-box">
                                <div class="info-label">Pelanggan</div>
                                <div class="info-value text-uppercase"><?= $data['NamaPelanggan']; ?></div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Tanggal & Waktu</div>
                                <div class="info-value"><?= date('d M Y, H:i', strtotime($data['TanggalPenjualan'])); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Table -->
                    <div class="receipt-table">
                        <div class="table-header-custom">
                            <i class="fas fa-shopping-bag me-2"></i>Detail Produk
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Harga</th>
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
                                <tr>
                                    <td>
                                        <div class="product-name"><?= $d['NamaProduk']; ?></div>
                                        <div class="product-id">SKU: <?= $d['ProdukID']; ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="price-text">Rp <?= number_format($d['Harga']); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="qty-badge"><?= $d['JumlahProduk']; ?></span>
                                    </td>
                                    <td class="text-end">
                                        <span class="subtotal-text">Rp <?= number_format($d['Subtotal']); ?></span>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Total Section -->
                    <div class="total-section d-flex justify-content-between align-items-center">
                        <div class="total-label">
                            <i class="fas fa-calculator me-2"></i>
                            Total Keseluruhan
                        </div>
                        <div class="total-amount">
                            Rp <?= number_format($data['TotalHarga']); ?>
                        </div>
                    </div>

                    <!-- Footer Info -->
                    <div class="receipt-footer">
                        <p>
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Catatan:</strong> Simpan nota ini sebagai bukti transaksi yang sah. 
                            Data ini tercatat otomatis dalam sistem dan dapat digunakan untuk keperluan garansi atau komplain.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons no-print">
                        <button onclick="window.print()" class="btn-print-modern">
                            <i class="fas fa-print"></i>
                            Cetak Nota
                        </button>
                    </div>

                    <!-- Print Timestamp -->
                    <div class="print-timestamp d-none d-print-block">
                        <p>
                            <i class="fas fa-clock me-2"></i>
                            Nota dicetak pada: <?= date('d F Y, H:i:s'); ?> WIB
                        </p>
                        <p class="mt-2">Terima kasih atas kepercayaan Anda kepada KASIR RAKA</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>