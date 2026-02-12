<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM penjualan 
          JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
          WHERE PenjualanID = '$id'");
$data = mysqli_fetch_array($query);

if (!$data) {
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?= $id; ?> - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-purple: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body { 
            background: #f8fafc;
            min-height: 100vh;
            color: #1e293b; 
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .main-container { padding: 40px 20px; }

        .glass-card {
            background: var(--glass-bg);
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        /* Desain List Item (Bukan Kotak) */
        .table-modern-list {
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        .table-modern-list thead th {
            border: none;
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 20px;
        }
        .table-modern-list tbody tr {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .table-modern-list tbody td {
            padding: 20px;
            border: none;
        }
        .table-modern-list tbody tr td:first-child { border-radius: 15px 0 0 15px; border-left: 1px solid #edf2f7; border-top: 1px solid #edf2f7; border-bottom: 1px solid #edf2f7; }
        .table-modern-list tbody tr td:last-child { border-radius: 0 15px 15px 0; border-right: 1px solid #edf2f7; border-top: 1px solid #edf2f7; border-bottom: 1px solid #edf2f7; }

        /* Summary Box Design */
        .summary-box {
            background: #f8fafc;
            border-radius: 24px;
            padding: 30px;
            border: 1px solid #edf2f7;
        }

        .btn-back {
            background: white;
            border-radius: 12px;
            font-weight: 700;
            color: #64748b;
            transition: all 0.3s;
        }
        .btn-back:hover { transform: translateX(-5px); color: var(--primary-purple); }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../../template/sidebar.php'; ?>
        
        <div class="container-fluid main-container">
            <div class="col-lg-9 mx-auto">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="index.php" class="btn btn-back shadow-sm px-4">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <div class="text-end">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-1">Status: Selesai</span>
                        <h4 class="fw-800 m-0">Invoice #<?= str_pad($id, 5, "0", STR_PAD_LEFT); ?></h4>
                    </div>
                </div>

                <div class="glass-card overflow-hidden">
                    <div style="height: 6px; background: var(--purple-gradient);"></div>
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="row mb-5 pb-4 border-bottom">
                            <div class="col-sm-6">
                                <small class="text-muted d-block text-uppercase fw-bold mb-2" style="font-size: 0.7rem;">Informasi Pelanggan</small>
                                <h5 class="fw-bold mb-1"><?= $data['NamaPelanggan']; ?></h5>
                                <p class="text-muted small mb-0">Customer ID: #PLG-<?= $data['PelangganID']; ?></p>
                            </div>
                            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                                <small class="text-muted d-block text-uppercase fw-bold mb-2" style="font-size: 0.7rem;">Waktu Transaksi</small>
                                <h5 class="fw-bold mb-1"><?= date('d M Y', strtotime($data['TanggalPenjualan'])); ?></h5>
                                <p class="text-muted small mb-0"><?= date('H:i', strtotime($data['TanggalPenjualan'])); ?> WIB</p>
                            </div>
                        </div>

                        <div class="table-responsive mb-5">
                            <table class="table table-modern-list align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Harga Satuan</th>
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
                                            <div class="fw-bold text-dark"><?= $d['NamaProduk']; ?></div>
                                            <small class="text-muted">SKU: PRD-<?= $d['ProdukID']; ?></small>
                                        </td>
                                        <td class="text-center">Rp <?= number_format($d['Harga'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-light text-dark px-3 py-2">x<?= $d['JumlahProduk']; ?></span>
                                        </td>
                                        <td class="text-end fw-bold">Rp <?= number_format($d['Subtotal'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-8 col-lg-7">
                                <div class="summary-box text-center shadow-sm">
                                    <div class="d-flex justify-content-between mb-3 px-md-4">
                                        <span class="text-muted">Subtotal Belanja</span>
                                        <span class="fw-semibold">Rp <?= number_format($data['TotalHarga'], 0, ',', '.'); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 px-md-4">
                                        <span class="text-muted">Pajak (PPN 0%)</span>
                                        <span class="fw-bold text-success">Rp 0</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-center my-3">
                                        <div style="border-top: 2px dashed #cbd5e1; width: 90%;"></div>
                                    </div>

                                    <div class="py-2">
                                        <span class="fw-bold text-muted d-block mb-1" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Total Akhir</span>
                                        <h2 class="fw-800 m-0" style="color: var(--primary-purple); font-size: 2.2rem;">
                                            Rp <?= number_format($data['TotalHarga'], 0, ',', '.'); ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <p class="text-muted small">Terima kasih telah berbelanja di Kasir Raka.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>