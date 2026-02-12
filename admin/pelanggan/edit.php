<?php 
session_start();
include '../../main/connect.php';

if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'"));

if(!$data) {
    echo "<script>alert('Data pelanggan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$update_success = false;

if(isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['NamaPelanggan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $telp = mysqli_real_escape_string($conn, $_POST['NomorTelepon']);

    $query = mysqli_query($conn, "UPDATE pelanggan SET NamaPelanggan='$nama', Alamat='$alamat', NomorTelepon='$telp' WHERE PelangganID='$id'");
    
    if($query) {
        $update_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Kasir Raka</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        /* Breadcrumb */
        .breadcrumb-custom {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 12px 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .breadcrumb-custom .breadcrumb {
            margin: 0;
        }

        .breadcrumb-custom .breadcrumb-item a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .breadcrumb-custom .breadcrumb-item a:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        .breadcrumb-custom .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 700;
        }

        .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .form-accent {
            height: 8px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .form-body {
            padding: 50px;
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(246, 173, 85, 0.3);
        }

        .form-icon i {
            font-size: 2rem;
            color: white;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 900;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .form-subtitle {
            color: #718096;
            font-size: 0.95rem;
        }

        .customer-badge {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-block;
            margin-top: 8px;
        }

        /* Form Elements */
        .form-group-custom {
            margin-bottom: 25px;
        }

        .form-label-custom {
            font-size: 0.85rem;
            font-weight: 700;
            color: #4a5568;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1.1rem;
            z-index: 1;
        }

        .form-control-modern {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            color: #2d3748;
        }

        .form-control-modern.with-icon {
            padding-left: 50px;
        }

        .form-control-modern:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-control-modern::placeholder {
            color: #cbd5e0;
            font-weight: 500;
        }

        textarea.form-control-modern {
            resize: vertical;
            min-height: 100px;
        }

        /* Buttons */
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-cancel {
            background: #e2e8f0;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-weight: 700;
            font-size: 1rem;
            color: #4a5568;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: #cbd5e0;
            color: #2d3748;
        }

        /* Helper Text */
        .helper-text {
            background: #fff3cd;
            border-left: 4px solid #f6ad55;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .helper-text p {
            margin: 0;
            font-size: 0.85rem;
            color: #856404;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .form-body {
                padding: 30px 25px;
            }

            .form-title {
                font-size: 1.4rem;
            }

            .form-icon {
                width: 60px;
                height: 60px;
            }

            .form-icon i {
                font-size: 1.5rem;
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
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%) !important;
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
                
                <!-- Breadcrumb -->
                <div class="breadcrumb-custom">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="index.php">
                                    <i class="fas fa-users me-1"></i> Data Pelanggan
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
                        </ol>
                    </nav>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-accent"></div>
                    
                    <div class="form-body">
                        <!-- Header -->
                        <div class="form-header">
                            <div class="form-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <h1 class="form-title">Edit Data Pelanggan</h1>
                            <p class="form-subtitle">Perbarui informasi pelanggan</p>
                            <div class="customer-badge">
                                <i class="fas fa-id-card me-2"></i>
                                ID Pelanggan: #<?= $data['PelangganID']; ?>
                            </div>
                        </div>

                        <!-- Form -->
                        <form method="POST" id="formEdit">
                            
                            <!-- Nama Pelanggan -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nama Pelanggan</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-user"></i>
                                    <input type="text" 
                                           name="NamaPelanggan" 
                                           class="form-control form-control-modern with-icon" 
                                           placeholder="Masukkan nama lengkap"
                                           value="<?= htmlspecialchars($data['NamaPelanggan']); ?>"
                                           required>
                                </div>
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nomor Telepon</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-phone"></i>
                                    <input type="text" 
                                           name="NomorTelepon" 
                                           class="form-control form-control-modern with-icon" 
                                           placeholder="Contoh: 08123456789"
                                           value="<?= htmlspecialchars($data['NomorTelepon']); ?>"
                                           required>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Alamat Lengkap</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-map-marker-alt" style="top: 24px;"></i>
                                    <textarea name="Alamat" 
                                              class="form-control form-control-modern with-icon" 
                                              placeholder="Masukkan alamat lengkap..."
                                              required><?= htmlspecialchars($data['Alamat']); ?></textarea>
                                </div>
                            </div>

                            <!-- Helper Text -->
                            <div class="helper-text">
                                <p>
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Perhatian:</strong> Pastikan data yang diubah sudah benar. 
                                    Perubahan data akan mempengaruhi histori transaksi pelanggan ini.
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="row gap-2 mt-4">
                                <div class="col">
                                    <a href="index.php" class="btn btn-cancel w-100">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                </div>
                                <div class="col">
                                    <button type="submit" name="update" class="btn btn-submit w-100">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php if($update_success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Diperbarui!',
            html: 'Data pelanggan <strong><?= addslashes($nama); ?></strong> telah berhasil diperbarui.',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            confirmButtonColor: '#48bb78',
            timer: 3000,
            timerProgressBar: true
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>