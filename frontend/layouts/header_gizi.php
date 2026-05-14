<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || $_SESSION['role'] !== 'ahli_gizi') {
    header('Location: ../login.php');
    exit();
}

$id_gizi   = (int) ($_SESSION['id_ahli_gizi'] ?? 0);
$nama_gizi = (string) ($_SESSION['nama'] ?? 'Dietisien NCC');
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Dietisien - NCC Polije</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --ncc-primary: #3b82f6;          
            --ncc-primary-hover: #2563eb;
            --ncc-secondary: #e0f2fe;        
            --ncc-accent: #38bdf8;
            --sidebar-width: 280px;
            --bg-main: #f8fbff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-main); 
            margin: 0; 
            overflow-x: hidden; 
        }

        /* SIDEBAR */
        .sidebar { 
            position: fixed; 
            top: 0; left: 0; 
            height: 100vh; 
            width: var(--sidebar-width); 
            background: linear-gradient(180deg, #ffffff 0%, #f4f9fc 100%);
            z-index: 1050; /* Diperbesar agar di atas overlay */
            border-right: 1px solid #e2e8f0;
            box-shadow: 4px 0 24px rgba(148, 163, 184, 0.08);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease-in-out; /* Efek slide */
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(180deg, var(--ncc-primary), var(--ncc-accent));
        }

        /* BRAND */
        .sidebar-brand { 
            padding: 30px 25px; 
            display: flex; 
            align-items: center; 
            gap: 15px;
            border-bottom: 1px solid #f1f5f9; 
        }

        .brand-icon {
            width: 54px;
            height: 54px;
            background: #ffffff;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .brand-icon img {
            width: 36px;
            object-fit: contain;
        }

        .brand-text { 
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-text strong {
            font-size: 1.1rem; 
            font-weight: 700; 
            color: var(--text-dark);
        }

        .brand-text small {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b; 
        }

        /* NAV */
        .nav-menu { 
            padding: 20px 15px; 
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .nav-label { 
            font-size: 0.75rem; 
            font-weight: 700; 
            color: #94a3b8; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            margin: 15px 10px 10px; 
        }

        .nav-link { 
            color: var(--text-dark); 
            padding: 12px 16px; 
            margin-bottom: 6px; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            gap: 14px; 
            text-decoration: none; 
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease; 
            border: 1px solid transparent;
        }

        .nav-link i {
            font-size: 1.15rem;
            color: #64748b;
            transition: all 0.3s ease;
        }

        .nav-link:hover { 
            background: #f1f5f9; 
            color: var(--ncc-primary-hover);
            transform: translateX(4px);
            border-color: #e2e8f0;
        }

        .nav-link:hover i {
            color: var(--ncc-primary-hover);
        }

        .nav-link.active { 
            background: linear-gradient(135deg, #60a5fa, #38bdf8); 
            color: white;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.35);
            font-weight: 600;
        }

        .nav-link.active i {
            color: white;
        }

        /* TOMBOL LOGOUT */
        .btn-logout {
            background-color: #fef2f2;
            color: #ef4444;
            border: 1px solid #fecaca;
            margin-top: auto; 
            margin-bottom: 20px;
        }
        
        .btn-logout i { color: #ef4444; }

        .btn-logout:hover {
            background-color: #fee2e2;
            color: #dc2626;
            border-color: #fca5a5;
        }

        .btn-logout:hover i { color: #dc2626; }

        /* MAIN CONTENT AREA */
        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
            min-height: 100vh; 
            padding: 30px 40px; 
            transition: margin 0.3s ease-in-out, width 0.3s ease-in-out;
        }

        /* TOP NAVBAR */
        .top-navbar { 
            background: #ffffff; 
            padding: 15px 25px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-radius: 18px; 
            margin-bottom: 35px; 
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar { 
            width: 45px; 
            height: 45px; 
            background: linear-gradient(135deg, #60a5fa, #38bdf8); 
            color: white; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: 700; 
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(96, 165, 250, 0.2);
        }

        .top-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #f0f9ff;
            color: #0369a1;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid #e0f2fe;
            margin-top: 5px;
        }

        /* ==========================================================================
           RESPONSIVE MOBILE (HP & TABLET)
           ========================================================================== */
        
        /* Header khusus mobile */
        .mobile-header {
            display: none; 
            background: #ffffff;
            padding: 15px 25px;
            border-bottom: 1px solid #f1f5f9;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 999;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .mobile-header .btn-toggle-sidebar {
            background: none;
            border: none;
            font-size: 28px;
            color: var(--ncc-primary);
            cursor: pointer;
            padding: 0;
        }

        /* Overlay Glassmorphism saat sidebar terbuka */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.4); /* Warna gelap kebiruan */
            backdrop-filter: blur(3px); /* Efek blur/glass */
            -webkit-backdrop-filter: blur(3px);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        @media (max-width: 991px) {
            .mobile-header { display: flex; }
            
            .sidebar { 
                transform: translateX(-100%); 
                box-shadow: 5px 0 25px rgba(0,0,0,0.1); 
            }
            .sidebar.show-sidebar { transform: translateX(0); }
            
            .sidebar-overlay.show-overlay { 
                display: block; 
                opacity: 1; 
            }
            
            .main-content { 
                margin-left: 0; 
                width: 100%; 
                padding: 100px 20px 20px 20px; /* Jarak ekstra di atas agar tidak tertutup mobile header */
            }
            
            .top-navbar {
                padding: 15px;
                margin-bottom: 25px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER MOBILE (Hanya muncul di HP/Tablet) -->
    <div class="mobile-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-icon" style="width: 35px; height: 35px; border-radius: 8px;">
                <img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo" style="width: 22px;">
            </div>
            <span class="fw-bold text-dark" style="font-size: 1.1rem;">Dietisien NCC</span>
        </div>
        <button class="btn-toggle-sidebar" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- OVERLAY GELAP (Muncul saat menu diklik di HP) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <nav class="sidebar" id="sidebarMenu">
        <div class="sidebar-brand">
            <div class="brand-icon"><img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo NCC Polije"></div>
            <div class="brand-text">
                <strong>Dietisien NCC</strong>
                <small>Nutrition Care Desk</small>
            </div>
        </div>
        
        <div class="nav-menu">
            <div class="nav-label">Menu Utama</div>
            
            <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <i class="bi bi-grid-1x2-fill"></i> Ringkasan Sesi
            </a>
            
            <a class="nav-link <?= ($current_page == 'jadwal_konsultasi.php' || $current_page == 'input_hasil.php') ? 'active' : ''; ?>" href="jadwal_konsultasi.php">
                <i class="bi bi-calendar2-check-fill"></i> Antrean Pasien
            </a>
            
            <a class="nav-link <?= ($current_page == 'riwayat_konsultasi.php' || $current_page == 'edit_hasil.php') ? 'active' : ''; ?>" href="riwayat_konsultasi.php">
                <i class="bi bi-folder-check"></i> Rekam Medis
            </a>

            <div class="nav-label mt-3">Interaksi Pasien</div>
            
            <a class="nav-link <?= ($current_page == 'chat_room.php') ? 'active' : ''; ?>" href="chat_room.php">
                <i class="bi bi-chat-dots-fill"></i> Ruang Konsultasi
            </a>

            <!-- Tombol Logout -->
            <a class="nav-link btn-logout" href="../logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                <i class="bi bi-box-arrow-left"></i> Keluar Sistem
            </a>
        </div>
    </nav>

    <!-- SCRIPT UNTUK TOGGLE SIDEBAR DI HP -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById('sidebarMenu');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('show-sidebar');
            overlay.classList.toggle('show-overlay');
            
            // Cegah scroll di body saat sidebar terbuka
            if (sidebar.classList.contains('show-sidebar')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        if(toggleBtn) {
            toggleBtn.addEventListener('click', toggleSidebar);
        }

        if(overlay) {
            overlay.addEventListener('click', toggleSidebar);
        }
    });
    </script>

    <!-- Pembuka container utama konten -->
    <main class="main-content">
        
        <header class="top-navbar">
            <div>
                <h5 class="fw-bold text-dark mb-0">Portal Layanan Gizi</h5>
                <div class="top-pill"><i class="bi bi-calendar3"></i> <?= date('l, d F Y'); ?></div>
            </div>
            
            <div class="user-profile">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-dark" style="font-size: 0.95rem; line-height: 1.2;"><?= htmlspecialchars($nama_gizi); ?></div>
                    <div class="text-muted" style="font-size: 0.8rem;">Ahli Gizi (Dietisien)</div>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($nama_gizi, 0, 1)); ?>
                </div>
            </div>
        </header>

        <!-- Script Bootstrap bisa Anda letakkan di file footer.php nantinya jika ada, atau biarkan di file konten masing-masing -->
