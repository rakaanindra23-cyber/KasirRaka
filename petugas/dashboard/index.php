<?php 
session_start();
include '../../main/connect.php';

// Proteksi Halaman
if($_SESSION['status'] != "login") {
    header("location:../../auth/login.php?pesan=belum_login");
    exit;
}

// Pastikan yang masuk adalah Petugas
if($_SESSION['role'] != 'petugas') {
    header("location:../../admin/dashboard/index.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
date_default_timezone_set('Asia/Jakarta');
$tgl_hari_ini = date('Y-m-d');

// --- DATA LOGIC (PETUGAS) ---
// 1. Omset Hari Ini
$query_harian = mysqli_query($conn, "SELECT SUM(TotalHarga) as total FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
$data_harian = mysqli_fetch_assoc($query_harian);
$total_hari = $data_harian['total'] ?? 0;

// 2. Transaksi Hari Ini
$query_trx = mysqli_query($conn, "SELECT COUNT(*) as total_trx FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
$data_trx = mysqli_fetch_assoc($query_trx);

// 3. Produk Hampir Habis
$stok_low = mysqli_query($conn, "SELECT COUNT(*) as limit_stok FROM produk WHERE Stok < 10");
$d_stok = mysqli_fetch_assoc($stok_low);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * { font-family: 'Inter', sans-serif; }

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

        .dashboard-wrapper { max-width: 1400px; margin: 0 auto; }

        /* Header Profile */
        .profile-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-avatar {
            width: 60px; height: 60px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .welcome-text { color: white; font-size: 1.8rem; font-weight: 700; margin: 0; }
        .subtitle-text { color: rgba(255, 255, 255, 0.9); font-size: 0.95rem; }

        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover { transform: translateY(-8px); }

        .stats-icon {
            width: 60px; height: 60px;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: white;
            margin-bottom: 20px;
        }

        .icon-gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .icon-gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .icon-gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

        .stats-label { font-size: 0.85rem; color: #718096; font-weight: 600; text-transform: uppercase; margin-bottom: 8px; }
        .stats-value { font-size: 1.8rem; font-weight: 800; color: #2d3748; margin: 0; }

        /* Table Section */
        .content-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .card-header-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px 30px; color: white; }
        
        .table-custom thead th { background: #f7fafc; padding: 18px 30px; font-size: 0.8rem; text-transform: uppercase; }
        .table-custom tbody td { padding: 20px 30px; vertical-align: middle; }

        /* Quick Access */
        .quick-access-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .quick-btn {
            border: 2px solid #e2e8f0; border-radius: 15px; padding: 20px;
            text-align: center; transition: all 0.3s ease; text-decoration: none; display: block;
        }
        .quick-btn:hover { border-color: #667eea; transform: translateY(-5px); color: white !important; background: #667eea; }
        .quick-btn i { font-size: 1.8rem; margin-bottom: 10px; display: block; }
        .quick-btn-label { font-weight: 600; font-size: 0.85rem; margin: 0; color: inherit; }

        .role-badge { background: rgba(255, 255, 255, 0.25); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="main-container flex-grow-1">
        <div class="dashboard-wrapper">
            
            <div class="profile-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="welcome-text">Halo, <?= strtoupper($username); ?>! </h1>
                        <p class="subtitle-text">Selamat bekerja!</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end d-none d-md-block">
                            <div class="role-badge"><?= $role; ?></div>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?= $username; ?>&background=ffffff&color=667eea&bold=true" class="profile-avatar" alt="Avatar">
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-1"><i class="fas fa-wallet"></i></div>
                        <div class="stats-label">Omset Hari Ini</div>
                        <h2 class="stats-value">Rp <?= number_format($total_hari, 0, ',', '.'); ?></h2>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-2"><i class="fas fa-receipt"></i></div>
                        <div class="stats-label">Transaksi Hari Ini</div>
                        <h2 class="stats-value"><?= $data_trx['total_trx']; ?> <span style="font-size: 1rem; font-weight: 500;">Nota</span></h2>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-3"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="stats-label">Perlu Restock</div>
                        <h2 class="stats-value"><?= $d_stok['limit_stok']; ?> <span style="font-size: 1rem; font-weight: 500;">Produk</span></h2>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="content-card">
                        <div class="card-header-custom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Transaksi Terakhir</h5>
                            <a href="../penjualan/index.php" class="btn btn-sm btn-light border-0 fw-bold" style="color: #667eea;">Mulai Kasir</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Pelanggan</th>
                                        <th>Total</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $log = mysqli_query($conn, "SELECT * FROM penjualan 
                                           JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                                           WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'
                                           ORDER BY PenjualanID DESC LIMIT 5");
                                    
                                    if(mysqli_num_rows($log) > 0):
                                        while($l = mysqli_fetch_array($log)): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark"><?= date('H:i', strtotime($l['TanggalPenjualan'])); ?></span></td>
                                            <td class="fw-bold"><?= $l['NamaPelanggan']; ?></td>
                                            <td class="text-primary fw-bold">Rp <?= number_format($l['TotalHarga']); ?></td>
                                            <td class="text-center">
                                                <a href="../penjualan/detail.php?id=<?= $l['PenjualanID']; ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; 
                                    else: ?>
                                        <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada penjualan hari ini.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="quick-access-card">
                        <h5 class="fw-bold mb-4"><i class="fas fa-bolt me-2 text-warning"></i>Akses Cepat</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="../penjualan/index.php" class="quick-btn">
                                    <i class="fas fa-cash-register text-primary"></i>
                                    <p class="quick-btn-label">Kasir</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="../produk/index.php" class="quick-btn">
                                    <i class="fas fa-boxes text-success"></i>
                                    <p class="quick-btn-label">Stok</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="../laporan/index.php" class="quick-btn">
                                    <i class="fas fa-file-invoice text-info"></i>
                                    <p class="quick-btn-label">Laporan</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0)" onclick="confirmLogout()" class="quick-btn">
                                    <i class="fas fa-sign-out-alt text-danger"></i>
                                    <p class="quick-btn-label">Logout</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Selesaikan Shift?',
        text: "Pastikan semua transaksi hari ini sudah tersimpan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#764ba2',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../../auth/logout.php";
        }
    })
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>