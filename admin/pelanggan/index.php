<?php 
session_start();
include '../../main/connect.php';

// Proteksi halaman
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

// Variabel untuk menandai menu aktif di sidebar
$current_dir = 'pelanggan'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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

        /* Page Header */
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
            padding: 20px 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: white;
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #2d3748;
            margin: 0;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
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

        /* Customer Info */
        .customer-number {
            color: #a0aec0;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .customer-name {
            font-weight: 700;
            color: #2d3748;
            font-size: 0.95rem;
        }

        .customer-id {
            color: #a0aec0;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-size: 0.9rem;
        }

        .contact-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .contact-icon.phone {
            background: rgba(72, 187, 120, 0.1);
            color: #48bb78;
        }

        .contact-icon.address {
            background: rgba(246, 173, 85, 0.1);
            color: #f6ad55;
        }

        /* Action Buttons */
        .btn-history {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-history:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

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

        .btn-action.btn-edit:hover {
            border-color: #f6ad55;
            background: #f6ad55;
            color: white;
        }

        .btn-action.btn-delete:hover {
            border-color: #fc8181;
            background: #fc8181;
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

        /* Badge */
        .badge-pelanggan {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

            .stats-row {
                grid-template-columns: 1fr;
            }
        }

        /* SweetAlert2 Custom */
        .swal2-popup {
            border-radius: 20px !important;
            font-family: 'Inter', sans-serif !important;
        }

        .swal2-title {
            font-weight: 800 !important;
        }

        .swal2-confirm {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%) !important;
            border-radius: 10px !important;
            padding: 12px 30px !important;
            font-weight: 700 !important;
        }

        .swal2-cancel {
            background: #e2e8f0 !important;
            color: #4a5568 !important;
            border-radius: 10px !important;
            padding: 12px 30px !important;
            font-weight: 700 !important;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../../template/sidebar.php'; ?>
        
        <div class="main-container flex-grow-1">
            <div class="content-wrapper">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="page-title">Data Pelanggan </h1>
                            <p class="page-subtitle">Kelola data pelanggan tetap dan pantau histori belanja mereka</p>
                        </div>
                    </div>
                </div>

                <!-- Stats Row -->
                <?php 
                $total_pelanggan = mysqli_num_rows($query = mysqli_query($conn, "SELECT * FROM pelanggan"));
                $total_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT PelangganID FROM penjualan"));
                ?>
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Total Pelanggan</div>
                            <h3 class="stat-value"><?= $total_pelanggan; ?></h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Pelanggan Aktif</div>
                            <h3 class="stat-value"><?= $total_transaksi; ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th width="6%">No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Kontak</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Histori</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");
                                
                                if(mysqli_num_rows($query) > 0) {
                                    while($row = mysqli_fetch_array($query)){
                                ?>
                                <tr>
                                    <td>
                                        <span class="customer-number">#<?= str_pad($no++, 2, "0", STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td>
                                        <div class="customer-name"><?= $row['NamaPelanggan']; ?></div>
                                        <div class="customer-id">
                                            <span class="badge-pelanggan">Pelanggan #<?= $row['PelangganID']; ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div class="contact-icon phone">
                                                <i class="fas fa-phone-alt"></i>
                                            </div>
                                            <span><?= $row['NomorTelepon']; ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div class="contact-icon address">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <span><?= $row['Alamat']; ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="histori_belanja.php?id=<?= $row['PelangganID']; ?>" class="btn-history">
                                            <i class="fas fa-receipt"></i>
                                            <span>Lihat Riwayat</span>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="edit.php?id=<?= $row['PelangganID']; ?>" class="btn-action btn-edit" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="javascript:void(0)" onclick="konfirmasiHapus(<?= $row['PelangganID']; ?>)" class="btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='6' class='border-0'>
                                            <div class='empty-state'>
                                                <div class='empty-icon'><i class='fas fa-user-friends'></i></div>
                                                <div class='empty-title'>Belum Ada Data Pelanggan</div>
                                                <div class='empty-subtitle'>Tambahkan pelanggan baru untuk mulai mengelola data pelanggan</div>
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

    <script>
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Hapus Pelanggan?',
            html: 'Data pelanggan dan histori transaksinya <strong>tidak dapat dikembalikan</strong>!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#fc8181',
            cancelButtonColor: '#e2e8f0',
            confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Menghapus...',
                    html: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                window.location.href = "hapus.php?id=" + id;
            }
        });
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>