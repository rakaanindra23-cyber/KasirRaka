<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Kasir Raka</title>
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
            max-width: 1200px;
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

        /* Add Button */
        .btn-add {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            color: #667eea;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            color: #764ba2;
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
        }

        .stat-icon.admin {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
        }

        .stat-icon.petugas {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 0.75rem;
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

        /* User Info */
        .user-number {
            color: #a0aec0;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            font-weight: 700;
        }

        .user-avatar.admin {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
        }

        .user-avatar.petugas {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .user-name {
            font-weight: 700;
            color: #2d3748;
            font-size: 0.95rem;
        }

        /* Role Badges */
        .role-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .role-badge.admin {
            background: rgba(252, 129, 129, 0.15);
            color: #f56565;
            border: 2px solid rgba(252, 129, 129, 0.3);
        }

        .role-badge.petugas {
            background: rgba(79, 172, 254, 0.15);
            color: #4facfe;
            border: 2px solid rgba(79, 172, 254, 0.3);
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

        .btn-action.btn-edit:hover {
            border-color: #667eea;
            background: #667eea;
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
                            <h1 class="page-title">Manajemen User </h1>
                            <p class="page-subtitle">Kelola hak akses petugas dan administrator sistem</p>
                        </div>
                        <a href="tambah_petugas.php" class="btn-add">
                            <i class="fas fa-user-plus"></i>
                            Tambah User
                        </a>
                    </div>
                </div>

                <!-- Stats Row -->
                <?php 
                $total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
                $total_admin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user WHERE Role='admin'"));
                $total_petugas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user WHERE Role='petugas'"));
                ?>
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-icon total">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Total User</div>
                            <h3 class="stat-value"><?= $total_users; ?></h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon admin">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Administrator</div>
                            <h3 class="stat-value"><?= $total_admin; ?></h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon petugas">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Petugas</div>
                            <h3 class="stat-value"><?= $total_petugas; ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th width="8%">No</th>
                                    <th>User Account</th>
                                    <th>Hak Akses</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM user ORDER BY Role DESC, Username ASC");
                                
                                if(mysqli_num_rows($query) > 0) {
                                    while($d = mysqli_fetch_array($query)){
                                        $role_class = strtolower($d['Role']);
                                        $initial = strtoupper(substr($d['Username'], 0, 1));
                                ?>
                                <tr>
                                    <td>
                                        <span class="user-number">#<?= str_pad($no++, 2, "0", STR_PAD_LEFT); ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="user-avatar <?= $role_class; ?>">
                                                <?= $initial; ?>
                                            </div>
                                            <div>
                                                <div class="user-name"><?= htmlspecialchars($d['Username']); ?></div>
                                                <small class="text-muted" style="font-size: 0.75rem;">ID: <?= $d['UserID']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($d['Role'] == 'admin'): ?>
                                            <span class="role-badge admin">
                                                <i class="fas fa-crown"></i>
                                                <span>Administrator</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="role-badge petugas">
                                                <i class="fas fa-user-tag"></i>
                                                <span>Petugas</span>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="edit_petugas.php?id=<?= $d['UserID']; ?>" class="btn-action btn-edit" title="Edit User">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmDelete(<?= $d['UserID']; ?>, '<?= addslashes($d['Username']); ?>')" class="btn-action btn-delete" title="Hapus User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='4' class='border-0'>
                                            <div class='empty-state'>
                                                <div class='empty-icon'><i class='fas fa-user-slash'></i></div>
                                                <div class='empty-title'>Belum Ada User Terdaftar</div>
                                                <div class='empty-subtitle'>Tambahkan user pertama untuk mulai mengelola akses sistem</div>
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
    function confirmDelete(id, username) {
        Swal.fire({
            title: 'Hapus User?',
            html: `User <strong>${username}</strong> akan kehilangan akses ke sistem sepenuhnya!`,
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

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Diperbarui!',
            text: 'Data user telah berhasil diperbarui.',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#667eea',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
    <?php endif; ?>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil_tambah'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'User Baru Ditambahkan!',
            text: 'User berhasil ditambahkan ke sistem.',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#667eea',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
    <?php endif; ?>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil_hapus'): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'User Dihapus!',
            text: 'User telah dihapus dari sistem.',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#48bb78',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>