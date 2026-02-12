<?php
// Mengambil nama folder aktif untuk menentukan menu mana yang 'active'
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        font-family: 'Inter', sans-serif;
    }

    /* Kunci Utama: Class untuk mematikan animasi saat pertama kali load */
    .no-transition {
        transition: none !important;
    }

    /* Desain Utama Sidebar - Modern Glass Effect */
    .sidebar-custom {
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        width: 280px;
        position: fixed;
        z-index: 1000;
        box-shadow: 4px 0 40px rgba(102, 126, 234, 0.3);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-x: hidden;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Keadaan Sidebar saat Mengecil */
    .sidebar-custom.collapsed {
        width: 90px;
    }

    /* Header Sidebar */
    .sidebar-header {
        padding: 30px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        white-space: nowrap;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo-icon {
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #667eea;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        flex-shrink: 0;
    }

    .sidebar-header h4 {
        letter-spacing: 0.5px;
        font-size: 1.3rem;
        color: #fff;
        margin: 0;
        font-weight: 800;
        transition: opacity 0.3s;
    }

    /* Hilangkan elemen teks saat collapsed */
    .sidebar-custom.collapsed .sidebar-header h4,
    .sidebar-custom.collapsed .nav-link span,
    .sidebar-custom.collapsed .menu-section-title,
    .sidebar-custom.collapsed .btn-logout-custom span {
        display: none;
    }

    /* Tombol Toggle */
    #toggleSidebar {
        cursor: pointer;
        color: white;
        font-size: 1.2rem;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        backdrop-filter: blur(5px);
    }

    #toggleSidebar:hover { 
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    /* Menu Section Title */
    .menu-section-title {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 20px 25px 10px 25px;
        margin-top: 10px;
    }

    /* Navigation Container */
    .nav-container {
        padding: 15px 0 120px 0;
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }

    /* --- STYLING NAVIGASI & HOVER --- */
    .nav-pills .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 15px;
        margin: 5px 20px;
        padding: 14px 18px;
        color: rgba(255, 255, 255, 0.8) !important;
        display: flex;
        align-items: center;
        font-weight: 600;
        white-space: nowrap;
        font-size: 0.95rem;
        position: relative;
        overflow: hidden;
    }

    /* Efek Background Hover */
    .nav-pills .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.15);
        opacity: 0;
        transition: opacity 0.3s;
        border-radius: 15px;
    }

    /* Efek Hover saat Lebar */
    .nav-pills .nav-link:hover:not(.active) {
        color: #fff !important;
        transform: translateX(5px);
    }

    .nav-pills .nav-link:hover:not(.active)::before {
        opacity: 1;
    }

    /* Efek Hover saat Mengecil (Collapsed) */
    .sidebar-custom.collapsed .nav-link:hover:not(.active) {
        transform: scale(1.08);
    }

    /* Menu Aktif - Modern Style */
    .nav-pills .nav-link.active {
        background: white !important;
        color: #667eea !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        font-weight: 700;
    }

    .nav-pills .nav-link.active::before {
        display: none;
    }

    /* Active Indicator Line */
    .nav-pills .nav-link.active::after {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 60%;
        background: #667eea;
        border-radius: 0 4px 4px 0;
    }

    /* Ikon Menu */
    .nav-link i {
        min-width: 28px;
        font-size: 1.2rem;
        text-align: center;
        margin-right: 14px;
        transition: 0.3s;
        position: relative;
        z-index: 1;
    }

    .sidebar-custom.collapsed .nav-link {
        justify-content: center;
        margin: 5px 15px;
        padding: 14px 0;
    }

    .sidebar-custom.collapsed .nav-link i {
        margin-right: 0;
        font-size: 1.3rem;
    }

    .sidebar-custom.collapsed .nav-link.active::after {
        display: none;
    }

    /* Badge Counter (Optional) */
    .menu-badge {
        background: rgba(255, 77, 77, 0.9);
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 10px;
        margin-left: auto;
        font-weight: 700;
    }

    /* Logout Section */
    .logout-container {
        position: fixed;
        bottom: 25px;
        left: 20px;
        width: 240px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 10;
    }

    .sidebar-custom.collapsed .logout-container {
        width: 50px;
        left: 20px;
    }

    .btn-logout-custom {
        color: white;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        padding: 14px;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        transition: all 0.3s;
        font-size: 0.95rem;
    }

    .btn-logout-custom:hover {
        background: rgba(255, 77, 77, 0.9);
        border-color: rgba(255, 77, 77, 0.9);
        color: #fff !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 77, 77, 0.3);
    }

    .btn-logout-custom i {
        margin-right: 10px;
        font-size: 1.1rem;
    }

    .sidebar-custom.collapsed .btn-logout-custom i {
        margin-right: 0;
    }

    /* Spacer Konten */
    .sidebar-spacer {
        width: 280px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }
    
    .sidebar-spacer.collapsed {
        width: 90px;
    }

    /* Divider */
    .sidebar-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 15px 20px;
    }

    /* Scrollbar Custom */
    .sidebar-custom::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-custom::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-custom::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .sidebar-custom::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar-custom {
            width: 100%;
            transform: translateX(-100%);
        }

        .sidebar-custom.show {
            transform: translateX(0);
        }

        .sidebar-spacer {
            display: none !important;
        }
    }
</style>

<div class="sidebar-custom shadow no-transition" id="mainSidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="logo-icon">
                <i class="fas fa-store"></i>
            </div>
            <h4>KASIR RAKA</h4>
        </div>
       
    </div>
    
    <div class="nav-container">
        <div class="menu-section-title">MENU UTAMA</div>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li>
                <a href="../dashboard/index.php" class="nav-link <?= ($current_dir == 'dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="../penjualan/index.php" class="nav-link <?= ($current_dir == 'penjualan') ? 'active' : ''; ?>">
                    <i class="fas fa-cash-register"></i> <span>Kasir</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-divider"></div>
        <div class="menu-section-title">DATA MASTER</div>

        <ul class="nav nav-pills flex-column mb-auto">
            <li>
                <a href="../produk/index.php" class="nav-link <?= ($current_dir == 'produk') ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> <span>Produk</span>
                </a>
            </li>
            <li>
                <a href="../pelanggan/index.php" class="nav-link <?= ($current_dir == 'pelanggan') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> <span>Pelanggan</span>
                </a>
            </li>
            <?php if($_SESSION['role'] == 'admin'): ?>
            <li>
                <a href="../petugas/index.php" class="nav-link <?= ($current_dir == 'petugas') ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i> <span>Registrasi</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>

        <div class="sidebar-divider"></div>
        <div class="menu-section-title">LAPORAN</div>

        <ul class="nav nav-pills flex-column">
            <li>
                <a href="../laporan/index.php" class="nav-link <?= ($current_dir == 'laporan') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> <span>Laporan Penjualan</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="logout-container">
        <a href="../../auth/logout.php" class="btn-logout-custom" onclick="return confirm('Yakin ingin keluar dari sistem?')">
            <i class="fas fa-arrow-right-from-bracket"></i> <span>Keluar</span>
        </a>
    </div>
</div>

<div class="sidebar-spacer d-none d-md-block no-transition" id="mainSpacer"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const sidebar = $("#mainSidebar");
    const spacer = $("#mainSpacer");
    
    const toggleIcon = btn.find("i");

    // Load saved state
    if (localStorage.getItem("sidebar_collapsed") === "true") {
        sidebar.addClass("collapsed");
        spacer.addClass("collapsed");
        toggleIcon.removeClass("fa-angles-left").addClass("fa-angles-right");
    }

    // Enable transitions after initial load
    setTimeout(function() {
        sidebar.removeClass("no-transition");
        spacer.removeClass("no-transition");
    }, 50);

    // Toggle functionality
    btn.click(function() {
        sidebar.toggleClass("collapsed");
        spacer.toggleClass("collapsed");
        
        // Change icon
      
        
        // Save state
        const isCollapsed = sidebar.hasClass("collapsed");
        localStorage.setItem("sidebar_collapsed", isCollapsed);
    });

    // Close sidebar on mobile when clicking menu
    if (window.innerWidth <= 768) {
        $(".nav-link").click(function() {
            sidebar.removeClass("show");
        });
    }
});
</script>