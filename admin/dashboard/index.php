<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:../../auth/login.php?pesan=belum_login");
}
include '../../main/connect.php';

$tgl_hari_ini = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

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

        .dashboard-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }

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
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .welcome-text {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .subtitle-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            margin: 0;
        }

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

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, transparent, rgba(0,0,0,0.02));
            border-radius: 0 0 0 100%;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .icon-gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .icon-gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .icon-gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

        .stats-label {
            font-size: 0.85rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stats-value {
            font-size: 2rem;
            font-weight: 800;
            color: #2d3748;
            margin: 0;
            line-height: 1;
        }

        .stats-unit {
            font-size: 1rem;
            font-weight: 500;
            color: #718096;
        }

        /* Table Section */
        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            border: none;
        }

        .card-header-custom h5 {
            color: white;
            margin: 0;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .card-header-custom .btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .card-header-custom .btn:hover {
            background: white;
            color: #667eea;
        }

        .table-custom {
            margin: 0;
        }

        .table-custom thead th {
            background: #f7fafc;
            color: #4a5568;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 18px 30px;
        }

        .table-custom tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s;
        }

        .table-custom tbody tr:hover {
            background: #f7fafc;
        }

        .table-custom tbody td {
            padding: 20px 30px;
            vertical-align: middle;
            border: none;
        }

        .product-name {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.95rem;
        }

        .badge-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Quick Access */
        .quick-access-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 30px;
        }

        .quick-access-title {
            color: #2d3748;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 25px;
        }

        .quick-btn {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 25px 20px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            height: 100%;
        }

        .quick-btn:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .quick-btn i {
            font-size: 2rem;
            margin-bottom: 15px;
            display: block;
        }

        .quick-btn-label {
            color: #2d3748;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0;
        }

        .quick-btn.btn-1 i { color: #667eea; }
        .quick-btn.btn-2 i { color: #f5576c; }
        .quick-btn.btn-3 i { color: #f6ad55; }
        .quick-btn.btn-4 i { color: #4facfe; }

        .quick-btn.btn-1:hover { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .quick-btn.btn-2:hover { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .quick-btn.btn-3:hover { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
        .quick-btn.btn-4:hover { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

        .quick-btn:hover i,
        .quick-btn:hover .quick-btn-label {
            color: white !important;
        }

        /* Role Badge */
        .role-badge {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .stats-value {
                font-size: 1.5rem;
            }

            .welcome-text {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="main-container flex-grow-1">
        <div class="dashboard-wrapper">
            
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="welcome-text">Halo, <?= $_SESSION['username']; ?>! </h1>
                        <p class="subtitle-text">Berikut ringkasan performa toko hari ini.</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end d-none d-md-block">
                            <div class="role-badge"><?= $_SESSION['role']; ?></div>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=ffffff&color=667eea&bold=true" class="profile-avatar" alt="Avatar">
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-1">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="stats-label">Omset Hari Ini</div>
                        <?php 
                            $q_omset = mysqli_query($conn, "SELECT SUM(TotalHarga) as total FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
                            $d_omset = mysqli_fetch_assoc($q_omset);
                        ?>
                        <h2 class="stats-value">Rp <?= number_format($d_omset['total'] ?? 0); ?></h2>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-2">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stats-label">Barang Terjual</div>
                        <?php 
                            $q_pdk = mysqli_query($conn, "SELECT SUM(JumlahProduk) as terjual FROM detailpenjualan 
                                                          JOIN penjualan ON detailpenjualan.PenjualanID = penjualan.PenjualanID 
                                                          WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
                            $d_pdk = mysqli_fetch_assoc($q_pdk);
                        ?>
                        <h2 class="stats-value"><?= number_format($d_pdk['terjual'] ?? 0); ?> <span class="stats-unit">Unit</span></h2>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon icon-gradient-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-label">Total Pelanggan</div>
                        <?php 
                            $q_plg = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
                        ?>
                        <h2 class="stats-value"><?= $q_plg ? mysqli_fetch_assoc($q_plg)['total'] : 0; ?> <span class="stats-unit">Pelanggan</span></h2>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="row g-4">
                <!-- Best Selling Products -->
                <div class="col-lg-8">
                    <div class="content-card">
                        <div class="card-header-custom d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-fire me-2"></i>Produk Terlaris</h5>
                            <a href="../laporan/index.php" class="btn">Lihat Semua</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Qty Terjual</th>
                                        <th class="text-end">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $best = mysqli_query($conn, "SELECT NamaProduk, SUM(JumlahProduk) as total, SUM(Subtotal) as uang 
                                                                FROM detailpenjualan JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID 
                                                                GROUP BY detailpenjualan.ProdukID ORDER BY total DESC LIMIT 5");
                                    if(mysqli_num_rows($best) > 0):
                                        while($b = mysqli_fetch_assoc($best)): ?>
                                        <tr>
                                            <td>
                                                <div class="product-name"><?= $b['NamaProduk']; ?></div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge-custom"><?= $b['total']; ?> Pcs</span>
                                            </td>
                                            <td class="text-end">
                                                <strong style="color: #2d3748; font-size: 1rem;">Rp <?= number_format($b['uang']); ?></strong>
                                            </td>
                                        </tr>
                                        <?php endwhile; 
                                    else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-5">
                                                <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                                                Belum ada data penjualan
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick Access -->
                <div class="col-lg-4">
                    <div class="quick-access-card">
                        <h5 class="quick-access-title"><i class="fas fa-bolt me-2" style="color: #f6ad55;"></i>Akses Cepat</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="../penjualan/index.php" class="quick-btn btn-1">
                                    <i class="fas fa-cash-register"></i>
                                    <p class="quick-btn-label">Kasir</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="../produk/index.php" class="quick-btn btn-2">
                                    <i class="fas fa-boxes"></i>
                                    <p class="quick-btn-label">Stok</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="../laporan/index.php" class="quick-btn btn-3">
                                    <i class="fas fa-chart-line"></i>
                                    <p class="quick-btn-label">Laporan</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="../petugas/index.php" class="quick-btn btn-4">
                                    <i class="fas fa-user-shield"></i>
                                    <p class="quick-btn-label">User</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>