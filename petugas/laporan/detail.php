<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM penjualan 
          JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
          WHERE PenjualanID = '$id'");
$data = mysqli_fetch_array($query);

// Jika ID tidak ditemukan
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
            --dark-purple: #4f46e5;
            --glass-bg: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(255, 255, 255, 0.5);
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body { 
            background: radial-gradient(circle at top right, #f5f3ff, #eef2ff), 
                        linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            color: #1e293b; 
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .main-container {
            background: var(--purple-gradient);
            min-height: 100vh;
            padding: 40px 20px;
            width: 100%;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .invoice-header-strip {
            height: 10px;
            background: var(--purple-gradient);
        }

        .invoice-head {
            border-bottom: 2px dashed #e2e8f0;
        }

        .table-custom thead {
            background-color: #f8fafc;
        }

        .table-custom th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #64748b;
            border: none;
            padding: 15px;
        }

        .table-custom td {
            padding: 20px 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-action {
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-back:hover {
            background: white;
            color: var(--primary-purple);
            transform: translateX(-5px);
        }

        .btn-print {
            background: white;
            color: var(--dark-purple);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-print:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .summary-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #edf2f7;
        }

        @media print {
            .no-print { display: none !important; }
            .main-container { background: white !important; padding: 0; }
            body { background: white; }
            .glass-card { box-shadow: none; border: 1px solid #eee; border-radius: 0; }
            .invoice-header-strip { display: none; }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="no-print">
            <?php include '../../template/sidebar.php'; ?>
        </div>
        
        <div class="main-container flex-grow-1">
            <div class="container-fluid">
                <div class="col-md-9 col-lg-8 mx-auto">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                        <a href="index.php" class="btn btn-action btn-back px-4 py-2">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <div class="d-flex gap-2">
                            <button onclick="window.print()" class="btn btn-action btn-print px-4 py-2">
                                <i class="fas fa-print me-2 text-primary"></i> Cetak Invoice
                            </button>
                        </div>
                    </div>

                    <div class="glass-card">
                        <div class="invoice-header-strip"></div>

                        <div class="card-body p-4 p-md-5">
                            <div class="row mb-5 align-items-center">
                                <div class="col-sm-6">
                                    <h2 class="fw-800 m-0" style="letter-spacing: -1px; color: #1e1b4b;">INVOICE</h2>
                                    <p class="text-muted mb-0">No. Transaksi: <span class="text-primary fw-bold">#TRX-<?= str_pad($id, 5, "0", STR_PAD_LEFT); ?></span></p>
                                </div>
                                <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.85rem;">
                                        <i class="fas fa-check-circle me-1"></i> TRANSAKSI SELESAI
                                    </span>
                                </div>
                            </div>

                            <div class="row invoice-head pb-5 mb-5">
                                <div class="col-sm-6 mb-4 mb-sm-0">
                                    <small class="text-muted d-block fw-800 mb-3 text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Info Pelanggan</small>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: var(--purple-gradient) !important;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold m-0 text-dark"><?= $data['NamaPelanggan']; ?></h5>
                                            <p class="text-muted small mb-0">ID: PLG-<?= $data['PelangganID']; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <small class="text-muted d-block fw-800 mb-3 text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Waktu Transaksi</small>
                                    <h5 class="fw-bold m-0 text-dark">
                                        <?= date('d M Y', strtotime($data['TanggalPenjualan'])); ?>
                                    </h5>
                                    <p class="text-muted small mb-0"><?= date('H:i', strtotime($data['TanggalPenjualan'])); ?> WIB</p>
                                </div>
                            </div>

                            <div class="table-responsive mb-5">
                                <table class="table table-custom align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-0">Item Produk</th>
                                            <th class="text-center">Harga</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end pe-0">Subtotal</th>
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
                                            <td class="ps-0">
                                                <div class="fw-bold text-dark" style="font-size: 1rem;"><?= $d['NamaProduk']; ?></div>
                                                <small class="text-muted">SKU: PRD-<?= $d['ProdukID']; ?></small>
                                            </td>
                                            <td class="text-center text-muted">Rp <?= number_format($d['Harga'], 0, ',', '.'); ?></td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-semibold">x <?= $d['JumlahProduk']; ?></span>
                                            </td>
                                            <td class="text-end pe-0 fw-bold text-dark">Rp <?= number_format($d['Subtotal'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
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
                <span class="fw-800 text-muted d-block mb-1" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Total Akhir</span>
                <h2 class="fw-800 m-0" style="color: var(--primary-purple); font-size: 2.2rem;">
                    Rp <?= number_format($data['TotalHarga'], 0, ',', '.'); ?>
                </h2>
            </div>
        </div>
    </div>
</div>

                            <div class="mt-5 pt-4 text-center border-top">
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-heart text-danger me-1"></i> Terima kasih telah menjadi pelanggan setia <strong>Kasir Raka</strong>.
                                </p>
                                <p class="text-muted" style="font-size: 0.7rem;">Bukti transaksi ini sah dan dihasilkan secara sistem pada <?= date('d/m/Y H:i'); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="d-none d-print-block mt-5">
                        <div class="row text-center">
                            <div class="col-6">
                                <small class="text-muted">Pelanggan</small>
                                <div style="height: 60px;"></div>
                                <p class="fw-bold mb-0">( <?= $data['NamaPelanggan']; ?> )</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Hormat Kami,</small>
                                <div style="height: 60px;"></div>
                                <p class="fw-bold mb-0">( <?= $_SESSION['username'] ?? 'Admin'; ?> )</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>