<?php 
session_start();
include '../../main/connect.php';

// Proteksi Halaman
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
if($_SESSION['role'] != 'admin') header("location:../../petugas/dashboard/index.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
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

        /* Header Section */
        .page-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-title {
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            margin: 5px 0 0 0;
        }

        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .filter-title {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718096;
            margin-bottom: 20px;
        }

        .form-control-modern {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .form-control-modern:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-label-modern {
            font-size: 0.85rem;
            font-weight: 700;
            color: #4a5568;
            margin-bottom: 8px;
        }

        /* Buttons */
        .btn-primary-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-reset {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 20px;
            color: #4a5568;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            border-color: #667eea;
            color: #667eea;
            background: #f7fafc;
        }

        .btn-print {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            color: #667eea;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            color: #764ba2;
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

        .alert-period {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 0.9rem;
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

        .badge-nota {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .date-display {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.9rem;
        }

        .time-display {
            color: #718096;
            font-size: 0.8rem;
        }

        .customer-name {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            color: #2d3748;
        }

        .customer-id {
            color: #a0aec0;
            font-size: 0.75rem;
        }

        .price-display {
            font-weight: 800;
            color: #667eea;
            font-size: 1.05rem;
        }

        /* Action Buttons */
        .btn-action {
            background: white;
            border: 2px solid #e2e8f0;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-action.btn-view:hover {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }

        .btn-action.btn-delete:hover {
            border-color: #f56565;
            background: #f56565;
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

        /* Print Styles */
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .main-container { background: white !important; padding: 0; }
            .table-card { box-shadow: none; border: 1px solid #e2e8f0; }
            .table-header { background: white !important; color: #2d3748; border-bottom: 2px solid #e2e8f0; }
            .alert-period { background: white; border: 1px solid #2d3748; color: #2d3748; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .page-title {
                font-size: 1.3rem;
            }

            .table-modern {
                font-size: 0.85rem;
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
            
            <!-- Page Header -->
            <div class="page-header no-print">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">Data Penjualan </h1>
                        <p class="page-subtitle">Kelola dan pantau riwayat transaksi toko Anda</p>
                    </div>
                    <?php if(isset($_GET['tgl_mulai'])): ?>
                    <button onclick="window.print()" class="btn btn-print">
                        <i class="fas fa-print me-2"></i>Cetak Laporan
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="filter-card no-print">
                <div class="filter-title">
                    <i class="fas fa-filter me-2"></i>Filter Periode Penjualan
                </div>
                <form method="GET" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label-modern">Mulai Tanggal</label>
                        <input type="date" name="tgl_mulai" class="form-control form-control-modern" value="<?= $_GET['tgl_mulai'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label-modern">Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" class="form-control form-control-modern" value="<?= $_GET['tgl_selesai'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary-modern flex-grow-1">
                            <i class="fas fa-search me-1"></i> Filter
                        </button>
                        <a href="index.php" class="btn btn-reset">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <?php 
                $tgl_mulai = $_GET['tgl_mulai'] ?? '';
                $tgl_selesai = $_GET['tgl_selesai'] ?? '';

                if ($tgl_mulai != '' && $tgl_selesai != '') {
                    $query_str = "SELECT * FROM penjualan 
                                  JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                                  WHERE TanggalPenjualan BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
                                  ORDER BY PenjualanID DESC";
                    echo "<div class='table-header'>
                            <div class='alert-period mb-0'>
                                <i class='fas fa-calendar-check me-2'></i>
                                Laporan Penjualan: " . date('d M Y', strtotime($tgl_mulai)) . " s/d " . date('d M Y', strtotime($tgl_selesai)) . "
                            </div>
                          </div>";
                } else {
                    $query_str = "SELECT * FROM penjualan 
                                  JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                                  ORDER BY PenjualanID DESC";
                }
                $sql = mysqli_query($conn, $query_str);
                ?>

                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Tanggal & Waktu</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total Bayar</th>
                                <th class="text-center no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($sql) == 0){
                                echo "<tr><td colspan='5' class='border-0'>
                                        <div class='empty-state'>
                                            <div class='empty-icon'><i class='fas fa-inbox'></i></div>
                                            <div class='empty-title'>Data Tidak Ditemukan</div>
                                            <div class='empty-subtitle'>Coba sesuaikan filter tanggal Anda</div>
                                        </div>
                                      </td></tr>";
                            }
                            while($d = mysqli_fetch_array($sql)){
                            ?>
                            <tr>
                                <td>
                                    <span class="badge-nota">#<?= $d['PenjualanID']; ?></span>
                                </td>
                                <td>
                                    <div class="date-display"><?= date('d M Y', strtotime($d['TanggalPenjualan'])); ?></div>
                                    <div class="time-display"><?= date('H:i', strtotime($d['TanggalPenjualan'])); ?> WIB</div>
                                </td>
                                <td>
                                    <div class="customer-name"><?= $d['NamaPelanggan']; ?></div>
                                    <div class="customer-id">ID: CL-<?= $d['PelangganID']; ?></div>
                                </td>
                                <td class="text-end">
                                    <div class="price-display">Rp <?= number_format($d['TotalHarga'], 0, ',', '.'); ?></div>
                                </td>
                                <td class="text-center no-print">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="detail.php?id=<?= $d['PenjualanID']; ?>" class="btn-action btn-view" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $d['PenjualanID']; ?>" class="btn-action btn-delete" 
                                           onclick="return confirm('Yakin ingin menghapus transaksi ini?')" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-none d-print-block mt-4 text-center">
                <p class="text-muted" style="font-size: 0.85rem;">Dicetak pada: <?= date('d/m/Y H:i'); ?> WIB</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>