<?php 
session_start();
include '../../main/connect.php';
// Cek login
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok - Kasir Raka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fd; min-height: 100vh; color: #2d3748; }
        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }
        .content-wrapper { max-width: 1400px; margin: 0 auto; }

        /* Glassmorphism Header */
        .page-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .page-title { color: white; font-size: 1.8rem; font-weight: 800; margin: 0; }
        .page-subtitle { color: rgba(255, 255, 255, 0.9); font-size: 0.9rem; margin: 5px 0 0 0; }

        /* Search Box */
        .search-box { position: relative; flex: 1; max-width: 400px; }
        .search-box input {
            background: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            padding: 12px 20px 12px 50px;
            width: 100%;
            font-weight: 500;
            transition: all 0.3s;
        }
        .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #a0aec0; }

        /* Table Design */
        .table-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .table-modern thead th {
            background: #f7fafc; color: #4a5568; font-weight: 700; font-size: 0.8rem;
            text-transform: uppercase; padding: 18px 25px; border: none;
        }
        .table-modern tbody tr { border-bottom: 1px solid #e2e8f0; transition: all 0.2s; }
        .table-modern tbody td { padding: 20px 25px; vertical-align: middle; border: none; }
        
        /* Badges */
        .badge-stok { padding: 8px 16px; font-weight: 800; font-size: 0.85rem; border-radius: 10px; display: inline-block; min-width: 130px; text-align: center; }
        .stok-aman { background: #e6fffa; color: #38a169; border: 1px solid #b2f5ea; }
        .stok-kritis { background: #fffaf0; color: #dd6b20; border: 1px solid #feebc8; }
        .stok-habis { background: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }

        .price-display { font-weight: 700; color: #667eea; }
        .product-name { font-weight: 700; color: #2d3748; text-transform: uppercase; }

        .table-footer { background: #f7fafc; padding: 20px 25px; border-top: 2px solid #edf2f7; }
        .footer-value { color: #2d3748; font-size: 1.2rem; font-weight: 800; }

        @media (max-width: 768px) {
            .main-container { padding: 15px; }
            .page-header { padding: 15px; }
            .search-box { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="main-container flex-grow-1">
        <div class="content-wrapper">
            
            <div class="page-header shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h1 class="page-title">Monitoring Stok </h1>
                        <p class="page-subtitle">Pantau ketersediaan produk secara real-time</p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center flex-grow-1 justify-content-md-end">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="filterInput" class="form-control" placeholder="Cari nama produk...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-modern mb-0" id="produkTable">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th>Nama Produk</th>
                                <th>Harga Jual</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Status Ketersediaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_stok = 0;
                            $sql = mysqli_query($conn, "SELECT * FROM produk ORDER BY NamaProduk ASC");
                            
                            while($d = mysqli_fetch_array($sql)){
                                $total_stok += $d['Stok'];
                                
                                if($d['Stok'] <= 0) {
                                    $status_text = "Habis";
                                    $stok_class = "stok-habis";
                                    $icon = "fa-times-circle";
                                } elseif($d['Stok'] <= 5) {
                                    $status_text = "Hampir Habis";
                                    $stok_class = "stok-kritis";
                                    $icon = "fa-exclamation-triangle";
                                } else {
                                    $status_text = "Tersedia";
                                    $stok_class = "stok-aman";
                                    $icon = "fa-check-circle";
                                }
                            ?>
                            <tr class="product-row">
                                <td class="text-muted fw-bold"><?= $no++; ?></td>
                                <td>
                                    <div class="product-name"><?= $d['NamaProduk']; ?></div>
                                    <small class="text-muted">ID: #<?= $d['ProdukID']; ?></small>
                                </td>
                                <td><span class="price-display">Rp <?= number_format($d['Harga'], 0, ',', '.'); ?></span></td>
                                <td class="text-center fw-bold"><?= $d['Stok']; ?></td>
                                <td class="text-center">
                                    <span class="badge-stok <?= $stok_class; ?>">
                                        <i class="fas <?= $icon; ?> me-1"></i> <?= $status_text; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">* Daftar ini bersifat read-only untuk pemantauan inventaris.</span>
                        <div class="footer-value">
                            <span class="text-muted fs-6 fw-normal">Total Keseluruhan Stok:</span> <?= number_format($total_stok, 0, ',', '.'); ?> Unit
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Fitur Filter Search
    document.getElementById('filterInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#produkTable tbody tr.product-row');
        
        rows.forEach(row => {
            let nama = row.cells[1].textContent.toLowerCase();
            row.style.display = nama.includes(value) ? '' : 'none';
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>