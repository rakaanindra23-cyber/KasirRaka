<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

// Variabel aktif untuk sidebar
$current_dir = 'transaksi'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Penjualan - Kasir Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fd; color: #2d3748; }

        .main-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }

        /* Header & Cards */
        .page-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .card-modern {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        /* Produk Item */
        .produk-item {
            cursor: pointer;
            border: 2px solid transparent;
        }
        .produk-item:hover {
            transform: translateY(-5px);
            border-color: #667eea;
        }
        .price-tag {
            color: #667eea;
            font-weight: 800;
        }

        /* Keranjang Section */
        .keranjang-box {
            position: sticky;
            top: 30px;
        }
        .table-modern thead th {
            background: #f7fafc;
            color: #718096;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
        }

        /* Inputs & Buttons */
        .form-control-modern {
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.3s;
        }
        .form-control-modern:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
        }
        .btn-primary-modern:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .total-section {
            background: #f8f9fd;
            border-radius: 15px;
            padding: 20px;
            border: 1px dashed #cbd5e0;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 10px; }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>
    
    <div class="main-container flex-grow-1">
        <div class="container-fluid">
            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="m-0 fw-800" style="font-size: 1.8rem;">Kasir Penjualan </h1>
                    <p class="m-0 opacity-75">Pilih produk dan selesaikan transaksi dengan cepat</p>
                </div>
                <div class="w-25">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-0" 
                               style="border-radius: 0 12px 12px 0; padding: 12px;" 
                               placeholder="Cari produk..." onkeyup="cariProduk()">
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="row g-3 overflow-auto" style="max-height: 75vh; padding-right: 10px;">
                        <?php 
                        $sql = mysqli_query($conn, "SELECT * FROM produk WHERE Stok > 0 ORDER BY NamaProduk ASC");
                        while($p = mysqli_fetch_array($sql)){
                        ?>
                        <div class="col-md-4 item-card">
                            <div class="card card-modern h-100 produk-item" 
                                 onclick="tambahItem('<?= $p['ProdukID'] ?>', '<?= $p['NamaProduk'] ?>', '<?= $p['Harga'] ?>', '<?= $p['Stok'] ?>')">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-light text-primary rounded-pill px-3">#<?= $p['ProdukID'] ?></span>
                                        <span class="small text-muted"><i class="fas fa-box me-1"></i> <?= $p['Stok'] ?></span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate"><?= $p['NamaProduk'] ?></h6>
                                    <h5 class="price-tag mb-0">Rp <?= number_format($p['Harga'], 0, ',', '.') ?></h5>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card card-modern keranjang-box">
                        <div class="card-header bg-transparent border-0 p-4 pb-0">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary text-white p-2 rounded-3">
                                    <i class="fas fa-shopping-basket"></i>
                                </div>
                                <h5 class="fw-bold m-0">Detail Keranjang</h5>
                            </div>
                        </div>
                        
                        <div class="card-body p-4">
                            <form action="proses_simpan.php" method="POST" id="formTransaksi">
                                <div class="row g-2 mb-4">
                                    <div class="col-12">
                                        <input type="text" name="NamaPelanggan" class="form-control-modern w-100" placeholder="Nama Pelanggan" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="NomorTelepon" class="form-control-modern w-100" placeholder="No. Telepon" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="Alamat" class="form-control-modern w-100" placeholder="Alamat" required>
                                    </div>
                                </div>

                                <div class="table-responsive" style="max-height: 250px;">
                                    <table class="table table-modern align-middle" id="tabelPesanan">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th width="80" class="text-center">Qty</th>
                                                <th class="text-end">Subtotal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            </tbody>
                                    </table>
                                </div>

                                <div class="total-section mt-4 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-bold text-muted">TOTAL HARGA</span>
                                        <h3 class="fw-800 text-primary m-0" id="totalHarga">Rp 0</h3>
                                    </div>
                                    
                                    <div class="input-group mb-3">
                                        <span class="input-group-text border-0 bg-transparent fw-bold">Rp</span>
                                        <input type="number" id="uangBayar" name="Bayar" 
                                               class="form-control form-control-lg border-0 bg-white shadow-sm" 
                                               placeholder="Uang Bayar..." oninput="hitungKembalian()" 
                                               style="border-radius: 10px; font-weight: 700;">
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small fw-bold text-muted">KEMBALIAN</span>
                                        <span class="fw-bold text-success" id="textKembalian" style="font-size: 1.1rem;">Rp 0</span>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary-modern w-100 shadow-sm" id="btnBayar" disabled>
                                    <i class="fas fa-check-circle me-2"></i> SELESAIKAN PEMBAYARAN
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let items = [];

    function tambahItem(id, nama, harga, stokMax) {
        let index = items.findIndex(i => i.id === id);
        if(index !== -1) {
            if(items[index].qty < stokMax) {
                items[index].qty++;
            } else {
                Swal.fire({ icon: 'warning', title: 'Stok Habis', text: 'Stok tidak mencukupi!' });
            }
        } else {
            items.push({ id, nama, harga: parseInt(harga), qty: 1 });
        }
        renderTabel();
    }

    function hapusItem(index) {
        items.splice(index, 1);
        renderTabel();
    }

    function renderTabel() {
        let html = '';
        let grandTotal = 0;
        items.forEach((item, i) => {
            let subtotal = item.qty * item.harga;
            grandTotal += subtotal;
            html += `
            <tr>
                <td>
                    <div class="fw-bold text-dark small">${item.nama}</div>
                    <div class="text-muted" style="font-size: 11px;">@ Rp ${item.harga.toLocaleString('id-ID')}</div>
                    <input type="hidden" name="ProdukID[]" value="${item.id}">
                </td>
                <td>
                    <input type="number" name="Jumlah[]" class="form-control form-control-sm text-center border-0 bg-light" value="${item.qty}" readonly>
                </td>
                <td class="text-end fw-bold text-dark">Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm text-danger" onclick="hapusItem(${i})"><i class="fas fa-times"></i></button>
                </td>
            </tr>`;
        });
        
        if(items.length === 0) {
            html = '<tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada produk dipilih</td></tr>';
        }

        document.querySelector('#tabelPesanan tbody').innerHTML = html;
        document.getElementById('totalHarga').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
        hitungKembalian();
    }

    function hitungKembalian() {
        let total = items.reduce((sum, item) => sum + (item.qty * item.harga), 0);
        let bayar = document.getElementById('uangBayar').value;
        let kembalian = bayar - total;
        
        document.getElementById('textKembalian').innerText = 'Rp ' + (kembalian >= 0 ? kembalian.toLocaleString('id-ID') : 0);
        document.getElementById('btnBayar').disabled = (items.length === 0 || kembalian < 0 || bayar === "");
    }

    function cariProduk() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let cards = document.getElementsByClassName('item-card');

        for (let i = 0; i < cards.length; i++) {
            let namaProduk = cards[i].querySelector('h6').innerText.toLowerCase();
            cards[i].style.display = namaProduk.includes(input) ? "" : "none";
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>