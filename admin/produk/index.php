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
    <title>Data Produk - Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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

        /* Search Box */
        .search-box {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            background: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            padding: 12px 20px 12px 50px;
            width: 100%;
            font-weight: 500;
            transition: all 0.3s;
        }

        .search-box input:focus {
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.2);
            border-color: white;
            outline: none;
        }

        .search-box i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1.1rem;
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
            animation: fadeIn 0.4s ease-out;
        }

        .table-modern tbody tr:hover {
            background: #f7fafc;
        }

        .table-modern tbody td {
            padding: 20px 25px;
            vertical-align: middle;
            border: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Product Info */
        .product-number {
            color: #a0aec0;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .product-name {
            font-weight: 700;
            color: #2d3748;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .product-sku {
            color: #a0aec0;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .price-display {
            font-weight: 700;
            color: #667eea;
            font-size: 1rem;
        }

        /* Stock Badge */
        .badge-stok {
            padding: 8px 16px;
            font-weight: 800;
            font-size: 0.9rem;
            border-radius: 10px;
            min-width: 60px;
            display: inline-block;
        }

        .stok-aman {
            background: #48bb78;
            color: white;
        }

        .stok-kritis {
            background: #f6ad55;
            color: white;
        }

        .stok-habis {
            background: #fc8181;
            color: white;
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

        /* Footer Summary */
        .table-footer {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 25px;
        }

        .footer-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .footer-value {
            color: white;
            font-size: 1.5rem;
            font-weight: 900;
            margin: 0;
        }

        /* Stock Legend */
        .stock-legend {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: inline-flex;
            gap: 25px;
            align-items: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #4a5568;
            font-weight: 600;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .page-title {
                font-size: 1.3rem;
            }

            .search-box {
                max-width: 100%;
                margin-bottom: 10px;
            }

            .table-modern {
                font-size: 0.85rem;
            }

            .stock-legend {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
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
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h1 class="page-title">Manajemen Produk </h1>
                        <p class="page-subtitle">Atur katalog barang dan pantau ketersediaan stok</p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari nama produk atau SKU...">
                        </div>
                        <a href="tambah.php" class="btn-add">
                            <i class="fas fa-plus"></i>
                            Tambah Produk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-modern" id="productTable">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th>Informasi Produk</th>
                                <th>Harga Jual</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_aset = 0;
                            $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY NamaProduk ASC");
                            
                            if(mysqli_num_rows($query) == 0){
                                echo "<tr><td colspan='5' class='border-0'>
                                        <div class='empty-state'>
                                            <div class='empty-icon'><i class='fas fa-box-open'></i></div>
                                            <div class='empty-title'>Belum Ada Produk Terdaftar</div>
                                            <div class='empty-subtitle'>Mulai tambahkan produk untuk mengelola inventaris Anda</div>
                                        </div>
                                      </td></tr>";
                            }

                            while($d = mysqli_fetch_array($query)){
                                $subtotal_produk = $d['Harga'] * $d['Stok'];
                                $total_aset += $subtotal_produk;
                                
                                // Tentukan class badge stok
                                if($d['Stok'] == 0) {
                                    $stok_class = 'stok-habis';
                                } elseif($d['Stok'] < 10) {
                                    $stok_class = 'stok-kritis';
                                } else {
                                    $stok_class = 'stok-aman';
                                }
                            ?>
                            <tr class="product-row">
                                <td>
                                    <span class="product-number">#<?= str_pad($no++, 2, "0", STR_PAD_LEFT); ?></span>
                                </td>
                                <td>
                                    <div class="product-name"><?= $d['NamaProduk']; ?></div>
                                    <div class="product-sku">SKU: PRD-<?= $d['ProdukID']; ?></div>
                                </td>
                                <td>
                                    <span class="price-display">Rp <?= number_format($d['Harga'], 0, ',', '.'); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-stok <?= $stok_class; ?>">
                                        <?= $d['Stok']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit.php?id=<?= $d['ProdukID']; ?>" class="btn-action btn-edit" title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $d['ProdukID']; ?>" class="btn-action btn-delete" 
                                           title="Hapus Produk" 
                                           onclick="return confirm('⚠️ Menghapus produk akan berpengaruh pada data transaksi terkait. Yakin ingin melanjutkan?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                            
                            <tr id="noResults" style="display: none;">
                                <td colspan="5" class="border-0">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fas fa-search"></i></div>
                                        <div class="empty-title">Produk Tidak Ditemukan</div>
                                        <div class="empty-subtitle">Coba gunakan kata kunci yang berbeda</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if(mysqli_num_rows($query) > 0): ?>
                <div class="table-footer" id="totalFooter">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="footer-label">
                            <i class="fas fa-coins me-2"></i>
                            Total Nilai Inventaris (Aset)
                        </div>
                        <div class="footer-value">
                            Rp <?= number_format($total_aset, 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Stock Legend -->
            <?php if(mysqli_num_rows($query) > 0): ?>
            <div class="mt-4">
                <div class="stock-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #48bb78;"></span>
                        <span>Stok Aman (≥ 10)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #f6ad55;"></span>
                        <span>Stok Kritis (< 10)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #fc8181;"></span>
                        <span>Stok Habis (0)</span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#searchInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        var visibleCount = 0;

        $("#productTable tbody .product-row").filter(function() {
            // Cari berdasarkan nama produk atau SKU
            var match = $(this).text().toLowerCase().indexOf(value) > -1;
            $(this).toggle(match);
            if(match) visibleCount++;
        });

        // Tampilkan pesan jika tidak ada hasil
        if(visibleCount === 0 && value !== "") {
            $("#noResults").show();
            $("#totalFooter").hide();
        } else {
            $("#noResults").hide();
            $("#totalFooter").show();
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>