<?php 
session_start();
include '../../main/connect.php';
// Proteksi halaman
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Kasir Raka</title>
    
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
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

        /* Input Group */
        .input-group-modern .input-group-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            padding: 14px 20px;
            border-radius: 12px 0 0 12px;
        }

        .input-group-modern .form-control-modern {
            border-left: none;
            border-radius: 0 12px 12px 0;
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
            background: transparent;
            border: none;
            color: #718096;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel:hover {
            color: #667eea;
        }

        /* Helper Text */
        .helper-text {
            background: #edf2f7;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .helper-text p {
            margin: 0;
            font-size: 0.85rem;
            color: #4a5568;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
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
            
            <!-- Breadcrumb -->
            <div class="breadcrumb-custom">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.php">
                                <i class="fas fa-box me-1"></i> Data Produk
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Produk Baru</li>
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
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <h1 class="form-title">Tambah Produk Baru</h1>
                        <p class="form-subtitle">Lengkapi informasi produk untuk menambahkan ke inventaris</p>
                    </div>

                    <!-- Form -->
                    <form id="formTambah" action="proses_tambah.php" method="POST">
                        
                        <!-- Nama Produk -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">Nama Produk</label>
                            <div class="input-wrapper">
                                <i class="input-icon fas fa-tag"></i>
                                <input type="text" 
                                       name="NamaProduk" 
                                       class="form-control form-control-modern with-icon" 
                                       placeholder="Contoh: Indomie Goreng, Aqua 600ml, dll"
                                       required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Harga -->
                            <div class="col-md-7">
                                <div class="form-group-custom">
                                    <label class="form-label-custom">Harga Jual (Rp)</label>
                                    <div class="input-group input-group-modern">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" 
                                               name="Harga" 
                                               class="form-control form-control-modern" 
                                               placeholder="15000"
                                               min="0"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <!-- Stok -->
                            <div class="col-md-5">
                                <div class="form-group-custom">
                                    <label class="form-label-custom">Stok Awal</label>
                                    <div class="input-wrapper">
                                        <i class="input-icon fas fa-cubes"></i>
                                        <input type="number" 
                                               name="Stok" 
                                               class="form-control form-control-modern with-icon" 
                                               placeholder="100"
                                               min="0"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Helper Text -->
                        <div class="helper-text">
                            <p>
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Tips:</strong> Pastikan nama produk jelas dan harga sudah termasuk margin keuntungan. 
                                Stok akan otomatis berkurang setiap ada transaksi penjualan.
                            </p>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 mt-4">
                            <button type="button" onclick="confirmAdd()" class="btn btn-submit">
                                <i class="fas fa-check-circle me-2"></i>Simpan Produk
                            </button>
                            <a href="index.php" class="btn btn-cancel text-center">
                                <i class="fas fa-arrow-left me-2"></i>Batal & Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function confirmAdd() {
    const form = document.getElementById('formTambah');
    const nama = form.NamaProduk.value.trim();
    const harga = form.Harga.value;
    const stok = form.Stok.value;

    // Validasi kosong
    if(!nama || !harga || !stok) {
        Swal.fire({
            icon: 'warning',
            title: 'Data Tidak Lengkap',
            text: 'Semua kolom wajib diisi untuk melanjutkan.',
            confirmButtonColor: '#667eea',
            confirmButtonText: 'OK, Saya Mengerti'
        });
        return;
    }

    // Validasi angka negatif
    if(harga < 0 || stok < 0) {
        Swal.fire({
            icon: 'error',
            title: 'Input Tidak Valid',
            text: 'Harga dan Stok tidak boleh bernilai negatif.',
            confirmButtonColor: '#667eea',
            confirmButtonText: 'Perbaiki'
        });
        return;
    }

    // Validasi harga nol
    if(harga == 0) {
        Swal.fire({
            icon: 'question',
            title: 'Harga Rp 0?',
            text: 'Apakah Anda yakin produk ini dijual gratis?',
            confirmButtonColor: '#667eea',
            showCancelButton: true,
            cancelButtonColor: '#e2e8f0',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Cek Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                showFinalConfirmation(nama);
            }
        });
        return;
    }

    showFinalConfirmation(nama);
}

function showFinalConfirmation(nama) {
    Swal.fire({
        title: 'Konfirmasi Data',
        html: `Tambahkan produk <strong>"${nama}"</strong> ke dalam inventaris?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#e2e8f0',
        confirmButtonText: '<i class="fas fa-check me-2"></i>Ya, Tambahkan!',
        cancelButtonText: '<i class="fas fa-times me-2"></i>Cek Lagi'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menyimpan...',
                html: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit form
            document.getElementById('formTambah').submit();
        }
    });
}
</script>
</body>
</html>