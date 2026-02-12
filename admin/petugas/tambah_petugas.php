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
    <title>Tambah User - Kasir Raka</title>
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

        .form-select-modern {
            background: #f7fafc url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23a0aec0' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") no-repeat right 0.75rem center/16px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 50px 14px 50px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            color: #2d3748;
            appearance: none;
        }

        .form-select-modern:focus {
            background-color: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        /* Role Info Cards */
        .role-info {
            background: #f7fafc;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: 0.85rem;
            color: #4a5568;
        }

        .role-info strong {
            color: #2d3748;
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

        /* Security Notice */
        .security-notice {
            background: rgba(102, 126, 234, 0.05);
            border: 1px solid rgba(102, 126, 234, 0.2);
            padding: 12px 20px;
            border-radius: 12px;
            margin-top: 20px;
            text-align: center;
        }

        .security-notice p {
            margin: 0;
            font-size: 0.85rem;
            color: #667eea;
            font-weight: 600;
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
                                    <i class="fas fa-users me-1"></i> Manajemen User
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah User Baru</li>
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
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h1 class="form-title">Registrasi User Baru</h1>
                            <p class="form-subtitle">Buat akun baru untuk akses sistem Kasir Raka</p>
                        </div>

                        <!-- Form -->
                        <form action="proses_tambah.php" method="POST" id="formRegister">
                            
                            <!-- Username -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Username</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-user"></i>
                                    <input type="text" 
                                           name="Username" 
                                           class="form-control form-control-modern with-icon" 
                                           placeholder="Contoh: admin_toko, kasir01"
                                           required
                                           minlength="4"
                                           pattern="[a-zA-Z0-9_]+"
                                           title="Username hanya boleh mengandung huruf, angka, dan underscore">
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem;">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Minimal 4 karakter, hanya huruf, angka, dan underscore (_)
                                </small>
                            </div>

                            <!-- Password -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Password</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-lock"></i>
                                    <input type="password" 
                                           name="Password" 
                                           id="password"
                                           class="form-control form-control-modern with-icon" 
                                           placeholder="Buat password yang aman"
                                           required
                                           minlength="6">
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem;">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Minimal 6 karakter untuk keamanan
                                </small>
                            </div>

                            <!-- Role -->
                            <div class="form-group-custom">
                                <label class="form-label-custom">Level Akses / Role</label>
                                <div class="input-wrapper">
                                    <i class="input-icon fas fa-id-badge"></i>
                                    <select name="Role" class="form-select-modern" required onchange="showRoleInfo(this.value)">
                                        <option value="" disabled selected>Pilih hak akses...</option>
                                        <option value="admin">👑 Administrator (Full Access)</option>
                                        <option value="petugas">🏷️ Petugas Kasir (Limited Access)</option>
                                    </select>
                                </div>
                                
                                <!-- Role Info - Admin -->
                                <div id="role-info-admin" class="role-info" style="display: none;">
                                    <strong>🛡️ Administrator:</strong> Akses penuh ke semua fitur sistem termasuk manajemen user, laporan lengkap, dan pengaturan sistem.
                                </div>
                                
                                <!-- Role Info - Petugas -->
                                <div id="role-info-petugas" class="role-info" style="display: none;">
                                    <strong>👤 Petugas Kasir:</strong> Akses terbatas untuk transaksi kasir, melihat produk, dan mengelola data pelanggan saja.
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-grid gap-2 mt-4">
                                <button type="button" onclick="confirmRegister()" class="btn btn-submit">
                                    <i class="fas fa-check-circle me-2"></i>Daftarkan Akun
                                </button>
                                <a href="index.php" class="btn btn-cancel text-center">
                                    <i class="fas fa-arrow-left me-2"></i>Batal & Kembali
                                </a>
                            </div>
                        </form>

                        <!-- Security Notice -->
                        <div class="security-notice">
                            <p>
                                <i class="fas fa-shield-alt me-2"></i>
                                Data login disimpan dengan enkripsi untuk keamanan maksimal
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    // Show role info based on selection
    function showRoleInfo(role) {
        document.getElementById('role-info-admin').style.display = 'none';
        document.getElementById('role-info-petugas').style.display = 'none';
        
        if(role === 'admin') {
            document.getElementById('role-info-admin').style.display = 'block';
        } else if(role === 'petugas') {
            document.getElementById('role-info-petugas').style.display = 'block';
        }
    }

    // Confirm registration
    function confirmRegister() {
        const form = document.getElementById('formRegister');
        const username = form.Username.value.trim();
        const password = form.Password.value;
        const role = form.Role.value;

        // Validasi username
        if(username.length < 4) {
            Swal.fire({
                icon: 'warning',
                title: 'Username Terlalu Pendek',
                text: 'Username harus minimal 4 karakter.',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        // Validasi username format
        const usernameRegex = /^[a-zA-Z0-9_]+$/;
        if(!usernameRegex.test(username)) {
            Swal.fire({
                icon: 'warning',
                title: 'Format Username Salah',
                text: 'Username hanya boleh mengandung huruf, angka, dan underscore (_).',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        // Validasi password
        if(password.length < 6) {
            Swal.fire({
                icon: 'warning',
                title: 'Password Terlalu Pendek',
                text: 'Password harus minimal 6 karakter untuk keamanan.',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        // Validasi role
        if(!role) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Level Akses',
                text: 'Silakan pilih level akses untuk user ini.',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        // Konfirmasi
        const roleText = role === 'admin' ? '👑 Administrator' : '🏷️ Petugas Kasir';
        
        Swal.fire({
            title: 'Konfirmasi Registrasi',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <p><strong>Username:</strong> ${username}</p>
                    <p><strong>Level Akses:</strong> ${roleText}</p>
                    <hr>
                    <p style="font-size: 0.9rem; color: #718096;">
                        Pastikan data sudah benar sebelum melanjutkan.
                    </p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#e2e8f0',
            confirmButtonText: '<i class="fas fa-check me-2"></i>Ya, Daftarkan!',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Cek Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Mendaftarkan User...',
                    html: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit form
                form.submit();
            }
        });
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>