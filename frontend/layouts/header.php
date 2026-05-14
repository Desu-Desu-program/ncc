<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

// -------------------------------------------------------------
// LOGIKA PATHING ABSOLUT (Anti-Error 404)
// -------------------------------------------------------------
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$base_folder = '/ncc'; // Pastikan ini sesuai dengan nama folder Anda
$app_path = $protocol . $domainName . $base_folder . '/frontend';

// Definisi Link yang pasti akurat darimanapun file ini dipanggil
$link_beranda = $app_path . '/pages_pengunjung/beranda.php';
$link_reservasi = $app_path . '/pages_pasien/reservasi.php';
$link_profil = $app_path . '/pages_pasien/profil.php';
$link_logout = $app_path . '/logout.php'; 
$link_login = $app_path . '/login.php';   

// Cek status login
$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] === "login";
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pasien';

// Untuk mendeteksi halaman aktif
$current_url = $_SERVER['PHP_SELF'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tefa NCC - Politeknik Negeri Jember</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --turquoise: #447f98;
            --slate-blue: #324b5c;
            --ice-blue: #e4f1f7;
            --glacier: #bad6e3;    
            --platinum: #e2e8f0;   
            --white: #ffffff;
            --text-dark: #2d3436;
        }

        /* PERBAIKAN BUG 2: Class Utility untuk Warna Kustom */
        .bg-turquoise { background-color: var(--turquoise) !important; }
        .text-turquoise { color: var(--turquoise) !important; }
        .bg-slate-blue { background-color: var(--slate-blue) !important; }
        .text-slate-blue { color: var(--slate-blue) !important; }
        .bg-ice-blue { background-color: var(--ice-blue) !important; }
        .bg-platinum { background-color: var(--platinum) !important; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fcfdfe;
            color: var(--text-dark);
            margin: 0; padding: 0;
            overflow-x: hidden;
        }

        /* Top Bar Jam Buka */
        .top-info-bar {
            background-color: var(--slate-blue);
            color: white;
            font-size: 0.75rem;
            padding: 8px 0;
            font-weight: 400;
        }

        /* Navbar Master */
        .navbar-ncc {
            background-color: var(--white);
            padding: 12px 0;
            border-bottom: 1px solid var(--ice-blue);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 1050; 
        }

        /* BAGIAN KIRI: Logo + Beranda menyatu */
        .nav-left-group {
            display: flex;
            align-items: center;
            gap: 20px; 
        }

        .navbar-brand-ncc {
            font-weight: 700;
            color: var(--turquoise) !important;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-size: 1.25rem;
            transition: transform 0.3s;
        }
        .navbar-brand-ncc:hover { transform: scale(1.02); }
        .brand-logo-wrap {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            background: linear-gradient(180deg, #ffffff 0%, #f5fafc 100%);
            border: 1px solid rgba(68, 127, 152, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(68,127,152,0.12);
            flex-shrink: 0;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .brand-copy {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }
        .brand-copy strong {
            font-size: 1rem;
            color: var(--slate-blue);
            letter-spacing: 0.2px;
        }
        .brand-copy small {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--turquoise);
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .nav-link-ncc {
            color: var(--slate-blue);
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: 0.3s;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .nav-link-ncc:hover, .nav-link-ncc.active {
            color: var(--turquoise);
            font-weight: 600;
            background-color: rgba(68, 127, 152, 0.05); 
        }

        /* BAGIAN KANAN: Grup Tombol Akun */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-profil-header {
            background-color: var(--ice-blue);
            color: var(--slate-blue);
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
            white-space: nowrap; /* Mencegah teks turun ke baris baru */
        }
        .btn-profil-header:hover {
            background-color: rgba(68, 127, 152, 0.1);
            color: var(--turquoise);
        }

        .btn-logout-header {
            color: #ef4444; 
            border-radius: 50px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
            border: 1px solid #ef4444;
            white-space: nowrap;
        }
        .btn-logout-header:hover {
            background-color: #ef4444;
            color: var(--white);
        }

        .btn-login-header {
            background-color: var(--turquoise);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
            border: none;
            white-space: nowrap;
        }
        .btn-login-header:hover {
            background-color: var(--slate-blue);
            color: white;
            transform: translateY(-2px);
        }

        /* PENYESUAIAN RESPONSIVE AGAR TIDAK BERANTAKAN DI HP */
        @media (max-width: 991px) {
            .top-info-bar span.jam-teks { display: none; }
            .nav-link-desktop { display: none; }
            
            /* Navbar padding di HP */
            .navbar-ncc { padding: 8px 0; }
        }

        /* Penyesuaian Ekstra untuk Layar HP Sangat Kecil (Lebar di bawah 576px) */
        @media (max-width: 576px) {
            .navbar-brand-ncc { gap: 8px; }
            .brand-logo-wrap { width: 40px; height: 40px; border-radius: 12px; }
            .brand-logo { width: 28px; height: 28px; }
            
            /* Mengecilkan teks logo agar muat sejajar dengan tombol */
            .brand-copy strong { font-size: 0.85rem; }
            .brand-copy small { font-size: 0.6rem; }
            
            /* Mengecilkan padding dan gap agar muat dalam satu baris */
            .header-actions { gap: 6px; }
            .btn-profil-header { padding: 6px 12px; font-size: 0.75rem; }
            .btn-logout-header { padding: 6px 10px; font-size: 0.75rem; }
            .btn-login-header { padding: 6px 16px; font-size: 0.75rem; }

            /* Menyembunyikan teks logout di HP agar lebih hemat tempat (Hanya icon) */
            .btn-logout-header span { display: none; }
            .btn-logout-header i { margin-right: 0 !important; }
        }
    </style>
</head>
<body>

    <div class="top-info-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex gap-3">
                <span class="jam-teks"><i class="bi bi-clock-fill me-1"></i> Sen - Kam: 08:00 - 15:00</span>
                <span class="d-none d-md-inline jam-teks">|</span>
                <span class="jam-teks"><i class="bi bi-clock me-1"></i> Jum : 08:00 - 12:00</span>
                <span class="d-inline d-md-none"><i class="bi bi-clock-fill me-1"></i> Layanan Buka</span>
            </div>
            <div>
                <i class="bi bi-geo-alt-fill me-1"></i> Polije, Jember
            </div>
        </div>
    </div>

    <!-- Tambahan class 'flex-nowrap' pada container agar isi tidak turun baris di HP -->
    <nav class="navbar navbar-ncc sticky-top">
        <div class="container d-flex justify-content-between align-items-center flex-nowrap">
            
            <div class="nav-left-group">
                <a href="<?= $link_beranda ?>" class="navbar-brand-ncc">
                    <span class="brand-logo-wrap">
                        <img src="../assets/img/logo.png" alt="Logo NCC Polije" class="brand-logo">
                    </span>
                    <span class="brand-copy">
                        <strong>Nutrition Care Center</strong>
                        <small>Politeknik Negeri Jember</small>
                    </span>
                </a>
            </div>

            <!-- Tombol dan Navbar Utama sudah dibuang div collapse-nya -->
            <div class="header-actions ms-auto">
                <?php if($is_logged_in): ?>
                    <a href="<?= $link_profil ?>" class="btn-profil-header">
                        <i class="bi bi-person-circle me-1 me-sm-2 fs-5"></i> 
                        <?= htmlspecialchars($nama_user) ?>
                    </a>
                    <a href="<?= $link_logout ?>" class="btn-logout-header" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')">
                        <i class="bi bi-box-arrow-right me-1"></i> <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="<?= $link_login ?>" class="btn-login-header">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login 
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </nav>

    <!-- Sisa kode halaman di bawahnya... -->

</body>
</html>