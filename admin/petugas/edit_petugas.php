<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE UserID='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    header("location:index.php");
    exit;
}

// Proses Update
if(isset($_POST['update'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if(empty($password)){
        mysqli_query($conn, "UPDATE user SET Username='$username', Role='$role' WHERE UserID='$id'");
    } else {
        // Disarankan menggunakan password_hash() untuk keamanan
        mysqli_query($conn, "UPDATE user SET Username='$username', Role='$role', Password='$password' WHERE UserID='$id'");
    }
    header("location:index.php?pesan=sukses");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Kasir Raka</title>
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

        /* Glassmorphism Card */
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
            margin-bottom: 8px;
        }

        .input-group-text {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #667eea;
            padding-left: 15px;
            padding-right: 15px;
        }

        .form-control-custom {
            border-radius: 0 12px 12px 0 !important;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            font-size: 0.9rem;
            background-color: #f8fafc;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        /* Buttons Styling */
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
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
            color: white;
        }

        .btn-back {
            background: white; 
            border: none; 
            border-radius: 12px; 
            padding: 12px 24px;
            font-weight: 700; 
            color: #667eea; 
            transition: all 0.3s;
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            text-decoration: none;
        }

        .btn-back:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
            color: #764ba2; 
        }

        .form-text {
            font-size: 0.75rem;
            color: #a0aec0;
            margin-top: 5px;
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
                
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="page-title">Edit Pengguna 👤</h1>
                            <p class="page-subtitle">Sesuaikan hak akses dan informasi akun petugas</p>
                        </div>
                        <a href="index.php" class="btn-back shadow-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="form-card">
                            <form method="POST">
                                <div class="mb-4">
                                    <label class="form-label">Username Pengguna</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="username" class="form-control form-control-custom" 
                                               value="<?= htmlspecialchars($d['Username']); ?>" required placeholder="Masukkan username">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Role / Level Akses</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                        <select name="role" class="form-control form-control-custom">
                                            <option value="admin" <?= $d['Role'] == 'admin' ? 'selected' : ''; ?>>Administrator (Akses Penuh)</option>
                                            <option value="petugas" <?= $d['Role'] == 'petugas' ? 'selected' : ''; ?>>Petugas (Kasir)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Ganti Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" name="password" class="form-control form-control-custom" 
                                               placeholder="Biarkan kosong jika tidak diganti">
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i> Kosongkan kolom ini jika password tetap sama.
                                    </div>
                                </div>

                                <hr class="my-4" style="opacity: 0.1;">

                                <div class="d-grid">
                                    <button type="submit" name="update" class="btn-update">
                                        <i class="fas fa-save"></i> Perbarui Data User
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>