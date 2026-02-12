<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID='$id'");
$d = mysqli_fetch_array($data);

// Jika ID tidak ditemukan
if (!$d) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fd; min-height: 100vh; color: #2d3748; margin: 0; }

        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
            width: 100%;
        }

        .content-wrapper { max-width: 1000px; margin: 0 auto; }

        /* Glassmorphism Header */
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
        .page-subtitle { color: rgba(255, 255, 255, 0.9); font-size: 0.9rem; margin-top: 5px; }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .input-group-text {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #667eea;
            border-radius: 12px 0 0 12px;
            padding-left: 15px;
            padding-right: 15px;
        }

        .form-control-custom {
            border: 1px solid #e2e8f0;
            border-radius: 0 12px 12px 0 !important;
            padding: 12px 15px;
            font-size: 0.95rem;
            background-color: #f8fafc;
            font-weight: 500;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        /* Buttons */
        .btn-update {
            background: #667eea;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-update:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .btn-back {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            color: #667eea;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: #764ba2;
        }

        .badge-id {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="main-container flex-grow-1">
        <div class="content-wrapper">
            
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">Edit Produk </h1>
                        <p class="page-subtitle">Perbarui informasi detail barang dan stok inventaris</p>
                    </div>
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-card">
                        <div class="mb-4 d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold m-0">Informasi Produk</h5>
                            <span class="badge-id">ID: PRD-<?= $d['ProdukID']; ?></span>
                        </div>

                        <form id="formEdit" action="proses_edit.php" method="POST">
                            <input type="hidden" name="ProdukID" value="<?= $d['ProdukID']; ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">Nama Produk</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                                    <input type="text" name="NamaProduk" class="form-control form-control-custom" 
                                           placeholder="Masukkan nama barang..." value="<?= $d['NamaProduk']; ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Harga Jual (Rp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><strong>Rp</strong></span>
                                        <input type="number" name="Harga" class="form-control form-control-custom" 
                                               value="<?= $d['Harga']; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Stok Tersedia</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                        <input type="number" name="Stok" class="form-control form-control-custom" 
                                               value="<?= $d['Stok']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4" style="opacity: 0.1;">

                            <div class="d-grid gap-3">
                                <button type="button" onclick="confirmEdit()" class="btn-update">
                                    <i class="fas fa-check-circle"></i> Simpan Perubahan Data
                                </button>
                                <a href="index.php" class="btn btn-link text-decoration-none text-muted fw-semibold small">Batalkan dan Keluar</a>
                            </div>
                        </form>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-white-50" style="font-size: 0.8rem;">
                            <i class="fas fa-shield-alt me-1"></i> Perubahan data akan segera memperbarui stok di menu kasir.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmEdit() {
    Swal.fire({
        title: 'Simpan Perubahan?',
        text: "Data produk akan diperbarui secara permanen dalam sistem.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#cbd5e1',
        confirmButtonText: 'Ya, Update!',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'rounded-3',
            cancelButton: 'rounded-3'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formEdit').submit();
        }
    })
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>