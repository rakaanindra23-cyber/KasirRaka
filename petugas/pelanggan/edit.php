<?php 
session_start();
include '../../main/connect.php';

// Proteksi Halaman
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query_data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'");
$data = mysqli_fetch_array($query_data);

// Cek jika data tidak ditemukan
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
        * { font-family: 'Inter', sans-serif; }

        body { 
            background: #f8f9fd;
            min-height: 100vh;
            color: #2d3748;
            margin: 0;
        }

        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .content-wrapper {
            max-width: 650px;
            margin: 0 auto;
        }

        /* Breadcrumb Modern */
        .breadcrumb-custom {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .breadcrumb-custom a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .breadcrumb-custom .active {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
        }

        /* Card Design */
        .form-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            border: none;
        }

        .form-accent {
            height: 8px;
            background: linear-gradient(90deg, #f6ad55 0%, #ed8936 100%);
        }

        .form-body {
            padding: 40px 50px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-icon {
            width: 70px;
            height: 70px;
            background: #fff5f0;
            color: #ed8936;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .form-title {
            font-weight: 800;
            color: #1a202c;
            letter-spacing: -0.5px;
        }

        .customer-id-badge {
            background: #edf2f7;
            color: #4a5568;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        /* Input Styling */
        .form-label-custom {
            font-weight: 700;
            font-size: 0.8rem;
            color: #718096;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .input-group-modern {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-modern i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 5;
        }

        .form-control-modern {
            background: #f7fafc;
            border: 2px solid #edf2f7;
            border-radius: 14px;
            padding: 14px 14px 14px 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .form-control-modern:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        textarea.form-control-modern {
            padding-top: 15px;
        }

        /* Action Buttons */
        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-back {
            background: #edf2f7;
            color: #4a5568;
            border: none;
            padding: 14px;
            border-radius: 14px;
            width: 100%;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #2d3748;
        }

        @media (max-width: 576px) {
            .form-body { padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php if(file_exists('../../template/sidebar.php')) include '../../template/sidebar.php'; ?>

        <div class="main-container flex-grow-1">
            <div class="content-wrapper">
                
                <div class="breadcrumb-custom">
                    <div class="d-flex align-items-center">
                        <a href="index.php"><i class="fas fa-arrow-left me-2"></i> Data Pelanggan</a>
                        <span class="mx-2 text-white-50">/</span>
                        <span class="active text-white">Edit Data</span>
                    </div>
                </div>

                <div class="form-card">
                    <div class="form-accent"></div>
                    <div class="form-body">
                        
                        <div class="form-header">
                            <div class="form-icon">
                                <i class="fas fa-user-pen"></i>
                            </div>
                            <h3 class="form-title">Edit Pelanggan</h3>
                            <div class="customer-id-badge">ID PELANGGAN: #<?= $data['PelangganID']; ?></div>
                        </div>

                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label-custom">Nama Lengkap</label>
                                <div class="input-group-modern">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="NamaPelanggan" 
                                           class="form-control form-control-modern" 
                                           value="<?= htmlspecialchars($data['NamaPelanggan']); ?>" 
                                           placeholder="Masukkan nama pelanggan..." required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-custom">Nomor Telepon</label>
                                <div class="input-group-modern">
                                    <i class="fas fa-phone"></i>
                                    <input type="text" name="NomorTelepon" 
                                           class="form-control form-control-modern" 
                                           value="<?= htmlspecialchars($data['NomorTelepon']); ?>" 
                                           placeholder="Contoh: 0812xxxx" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-custom">Alamat</label>
                                <div class="input-group-modern">
                                    <i class="fas fa-map-marker-alt" style="top: 25px;"></i>
                                    <textarea name="Alamat" class="form-control form-control-modern" 
                                              rows="3" placeholder="Alamat lengkap..." 
                                              required><?= htmlspecialchars($data['Alamat']); ?></textarea>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-sm-4">
                                    <a href="index.php" class="btn btn-back">Batal</a>
                                </div>
                                <div class="col-sm-8">
                                    <button type="submit" name="update" class="btn btn-save">
                                        <i class="fas fa-check-circle me-2"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div> </div>
        </div>
    </div>

    <?php if($update_success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pelanggan telah diperbarui.',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>