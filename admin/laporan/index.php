<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

// Logika Filter Tanggal
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';

$where = "";
if($tgl_mulai != '' && $tgl_selesai != '') {
    $where = " WHERE TanggalPenjualan BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fd; min-height: 100vh; color: #2d3748; overflow-x: hidden; margin: 0; }

        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
            width: 100%;
        }

        .content-wrapper { max-width: 1200px; margin: 0 auto; }

        /* Page Header dengan efek Glassmorphism */
        .page-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-title { color: white; font-size: 1.8rem; font-weight: 800; margin: 0; }
        .page-subtitle { color: rgba(255, 255, 255, 0.9); font-size: 0.9rem; margin: 5px 0 0 0; }

        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .form-label { font-size: 0.75rem; font-weight: 700; color: #718096; text-transform: uppercase; }
        .form-control-custom {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            font-size: 0.9rem;
            background-color: #f8fafc;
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
            border-radius: 20px;
            padding: 20px 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); }

        .stat-icon {
            width: 55px; height: 55px; border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: white;
        }
        .icon-omset { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .icon-transaksi { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

        .stat-label { font-size: 0.75rem; color: #718096; font-weight: 600; text-transform: uppercase; }
        .stat-value { font-size: 1.4rem; font-weight: 800; color: #2d3748; margin: 0; }

        /* Table Card Modern */
        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .table-modern thead th {
            background: #f7fafc;
            color: #4a5568;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            padding: 20px 25px;
            border: none;
        }

        .table-modern tbody td { padding: 18px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        /* Buttons Styling */
        .btn-print {
            background: white; border: none; border-radius: 12px; padding: 12px 24px;
            font-weight: 700; color: #667eea; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); color: #764ba2; }

        .btn-apply {
            background: #667eea; color: white; border: none; border-radius: 12px;
            padding: 10px 20px; font-weight: 600; transition: 0.3s;
        }
        .btn-apply:hover { background: #764ba2; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3); }

        .btn-detail {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 6px 16px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            transition: 0.3s;
        }
        .btn-detail:hover { background: #667eea; color: white; }

        @media print {
            .no-print { display: none !important; }
            .main-container { background: white !important; padding: 0; }
            .content-wrapper { max-width: 100%; }
            .table-card { box-shadow: none; border: 1px solid #eee; border-radius: 0; }
            body { background: white; }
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
                
                <div class="page-header no-print">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h1 class="page-title">Laporan Penjualan </h1>
                            <p class="page-subtitle">Pantau arus kas dan performa transaksi harian</p>
                        </div>
                        <button onclick="window.print()" class="btn-print shadow-sm">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>

                <div class="filter-card no-print">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control form-control-custom" value="<?= $tgl_mulai ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control form-control-custom" value="<?= $tgl_selesai ?>">
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn-apply flex-grow-1">
                                <i class="fas fa-filter me-2"></i>Terapkan Filter
                            </button>
                            <a href="index.php" class="btn btn-light shadow-sm" style="border-radius:12px; padding: 10px 15px;" title="Reset Filter">
                                <i class="fas fa-sync-alt text-muted"></i>
                            </a>
                        </div>
                    </form>
                </div>

                <?php 
                // Hitung Ringkasan
                $summary = mysqli_query($conn, "SELECT SUM(TotalHarga) as total, COUNT(*) as jml FROM penjualan $where");
                $ds = mysqli_fetch_assoc($summary);
                ?>

                <div class="stats-row no-print">
                    <div class="stat-card">
                        <div class="stat-icon icon-omset">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Total Omset</div>
                            <h3 class="stat-value">Rp <?= number_format($ds['total'] ?? 0, 0, ',', '.'); ?></h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon icon-transaksi">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Volume Transaksi</div>
                            <h3 class="stat-value"><?= $ds['jml']; ?> <small style="font-size: 0.8rem; font-weight: 500; color: #a0aec0;">Pesanan</small></h3>
                        </div>
                    </div>
                </div>

                <div class="table-card">
                    <div class="d-none d-print-block text-center p-5">
                        <h2 class="fw-bold mb-0" style="color: #667eea;">LAPORAN PENJUALAN KASIR RAKA</h2>
                        <p class="text-muted mt-2">Periode: <?= ($tgl_mulai ?: 'Semua') . ' s/d ' . ($tgl_selesai ?: 'Semua') ?></p>
                        <div style="border-bottom: 2px solid #eee; width: 60%; margin: 20px auto;"></div>
                        <div class="row text-start mt-4">
                            <div class="col-6"><strong>Total Omset:</strong> Rp <?= number_format($ds['total'] ?? 0, 0, ',', '.'); ?></div>
                            <div class="col-6 text-end"><strong>Total Transaksi:</strong> <?= $ds['jml']; ?> Pesanan</div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th width="80" class="ps-4">No</th>
                                    <th>Waktu Transaksi</th>
                                    <th>Nama Pelanggan</th>
                                    <th class="text-end">Total Bayar</th>
                                    <th class="text-center no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM penjualan 
                                             JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                                             $where ORDER BY TanggalPenjualan DESC");
                                
                                if(mysqli_num_rows($query) > 0) {
                                    while($d = mysqli_fetch_array($query)){
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold">#<?= $no++; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($d['TanggalPenjualan'])); ?></div>
                                        <small class="text-muted"><i class="far fa-clock me-1"></i><?= date('H:i', strtotime($d['TanggalPenjualan'])); ?> WIB</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:35px; height:35px; border: 1px solid #edf2f7;">
                                                <i class="fas fa-user text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <span class="fw-semibold" style="color: #4a5568;"><?= htmlspecialchars($d['NamaPelanggan']); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-dark pe-4">
                                        <span style="color: #667eea;">Rp</span> <?= number_format($d['TotalHarga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center no-print">
                                        <a href="detail.php?id=<?= $d['PenjualanID']; ?>" class="btn btn-detail">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Data transaksi tidak ditemukan pada periode ini.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-none d-print-block mt-5 text-end pe-5">
                    <p class="mb-5 text-muted small">Dicetak pada: <?= date('d/m/Y H:i'); ?></p>
                    <div style="display: inline-block; text-align: center; min-width: 200px;">
                        <p class="fw-bold mb-0">Petugas Kasir,</p>
                        <div style="height: 80px;"></div>
                        <p class="fw-bold mb-0">( ____________________ )</p>
                        <small class="text-muted">Kasir Raka POS System</small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>