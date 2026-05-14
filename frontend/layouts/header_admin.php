<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

class AdminAuth {
    public function checkAccess(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || $_SESSION['role'] !== 'admin') {
            echo "<script>alert('Akses Ditolak!'); window.location.href = '../login.php';</script>";
            exit();
        }
    }

    public function getAdminName(): string {
        return (string) ($_SESSION['nama'] ?? 'Admin');
    }
}

class SidebarManager {
    public function __construct(private mysqli $db) {
    }

    public function getPendingReservationsCount(): int {
        $query = "SELECT COUNT(*) AS total FROM pembayaran WHERE status IN ('Menunggu Validasi', 'Menunggu Verifikasi Pembayaran')";
        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            return 0;
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $count = (int) ($result->fetch_assoc()['total'] ?? 0);
        $stmt->close();

        return $count;
    }
}

$auth = new AdminAuth();
$auth->checkAccess();

$nama_admin = $auth->getAdminName();
$sidebar = new SidebarManager($koneksi);
$notif_count = $sidebar->getPendingReservationsCount();
$current_page = basename($_SERVER['PHP_SELF']);

$pageTitles = [
    'dashboard.php' => ['title' => 'Dashboard Admin', 'subtitle' => 'Ringkasan operasional Nutrition Care Center.'],
    'kelola_reservasi.php' => ['title' => 'Validasi Reservasi', 'subtitle' => 'Tinjau dan konfirmasi pengajuan konsultasi tatap muka.'],
    'validasi_chat.php' => ['title' => 'Validasi Chat', 'subtitle' => 'Kelola bukti pembayaran layanan konsultasi chat.'],
    'kelola_jadwal.php' => ['title' => 'Kelola Jadwal', 'subtitle' => 'Atur slot praktik ahli gizi dengan format waktu 24 jam.'],
    'kelola_pasien.php' => ['title' => 'Data Pasien', 'subtitle' => 'Pasien yang sudah memiliki reservasi terkonfirmasi.'],
    'laporan_hasil.php' => ['title' => 'Laporan Konsultasi', 'subtitle' => 'Pantau hasil konsultasi dan pengiriman laporan.'],
];

$pageMeta = $pageTitles[$current_page] ?? ['title' => 'Admin NCC', 'subtitle' => 'Panel pengelolaan layanan NCC.'];
$adminInitial = strtoupper(substr($nama_admin, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin NCC - Control Center</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
:root {
    --admin-primary: #2563eb;
    --admin-primary-soft: #dbeafe;
    --admin-accent: #0f766e;
    --admin-bg: #f6f8fb;
    --admin-surface: #ffffff;
    --admin-border: #e2e8f0;
    --admin-text: #1e293b;
    --admin-muted: #64748b;
    --sidebar-width: 286px;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--admin-bg);
    color: var(--admin-text);
    margin: 0;
    overflow-x: hidden;
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--admin-surface);
    border-right: 1px solid var(--admin-border);
    box-shadow: 10px 0 30px rgba(15, 23, 42, 0.05);
    z-index: 1050;
    overflow-y: auto;
    transition: transform 0.3s ease-in-out;
}

.sidebar-brand {
    padding: 26px 24px 22px;
    border-bottom: 1px solid var(--admin-border);
    display: flex;
    align-items: center;
    gap: 14px;
}

.brand-logo {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    border: 1px solid var(--admin-border);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    flex-shrink: 0;
}

.brand-logo img {
    width: 36px;
    height: 36px;
    object-fit: contain;
}

.brand-text strong {
    display: block;
    font-size: 1.05rem;
    line-height: 1.2;
}

.brand-text small {
    color: var(--admin-muted);
    font-weight: 600;
    font-size: 0.76rem;
}

.nav-menu {
    padding: 18px 14px 24px;
}

.nav-label {
    color: #94a3b8;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 14px 12px 8px;
}

.nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: var(--admin-text);
    text-decoration: none;
    padding: 11px 12px;
    border-radius: 12px;
    margin-bottom: 6px;
    font-size: 0.92rem;
    font-weight: 600;
    transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.nav-link:hover {
    background: #f1f5f9;
    color: var(--admin-primary);
    transform: translateX(3px);
}

.nav-link.active {
    background: linear-gradient(135deg, #2563eb, #0f766e);
    color: #ffffff;
    box-shadow: 0 12px 22px rgba(37, 99, 235, 0.22);
}

.nav-link.danger-link {
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fee2e2;
    margin-top: 16px;
}

.nav-main {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.nav-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    color: var(--admin-primary);
    border: 1px solid var(--admin-border);
    flex-shrink: 0;
}

.nav-link.active .nav-icon {
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.28);
}

.nav-link.danger-link .nav-icon {
    color: #dc2626;
    background: #ffffff;
}

.nav-badge {
    min-width: 24px;
    height: 24px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    font-weight: 800;
    background: #ef4444;
    color: #ffffff;
    padding: 0 8px;
}

.main-content {
    margin-left: var(--sidebar-width);
    min-height: 100vh;
    width: calc(100% - var(--sidebar-width));
    padding: 28px 34px;
    transition: margin 0.3s ease-in-out, width 0.3s ease-in-out;
}

.top-navbar {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid var(--admin-border);
    border-radius: 18px;
    padding: 18px 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 28px;
}

.page-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--admin-accent);
    background: #ccfbf1;
    border: 1px solid #99f6e4;
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 0.75rem;
    font-weight: 800;
    margin-bottom: 8px;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.admin-avatar {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: linear-gradient(135deg, #2563eb, #0f766e);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
}

.content-body {
    min-height: 65vh;
}

.card {
    border-radius: 14px;
    border: 1px solid var(--admin-border);
}

.mobile-header {
    display: none;
    background: #ffffff;
    padding: 14px 20px;
    border-bottom: 1px solid var(--admin-border);
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 999;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.btn-toggle-sidebar {
    border: 0;
    background: var(--admin-primary-soft);
    color: var(--admin-primary);
    width: 42px;
    height: 42px;
    border-radius: 12px;
    font-size: 1.35rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    z-index: 1040;
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}

@media (max-width: 991px) {
    .mobile-header {
        display: flex;
    }

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show-sidebar {
        transform: translateX(0);
    }

    .sidebar-overlay.show-overlay {
        display: block;
        opacity: 1;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 92px 18px 22px;
    }

    .top-navbar {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

    .admin-profile {
        width: 100%;
        justify-content: space-between;
    }
}
</style>
</head>

<body>
<div class="mobile-header">
    <div class="d-flex align-items-center gap-2">
        <div class="brand-logo" style="width: 38px; height: 38px; border-radius: 10px;">
            <img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo NCC" style="width: 26px; height: 26px;">
        </div>
        <span class="fw-bold text-dark">Admin NCC</span>
    </div>
    <button class="btn-toggle-sidebar" id="sidebarToggle" aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<nav class="sidebar" id="sidebarMenu">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo NCC Polije">
        </div>
        <div class="brand-text">
            <strong>Admin NCC</strong>
            <small>Control Center</small>
        </div>
    </div>

    <div class="nav-menu">
        <div class="nav-label">Operasional</div>

        <a class="nav-link <?= ($current_page === 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>Dashboard</span>
        </a>

        <a class="nav-link <?= ($current_page === 'kelola_reservasi.php') ? 'active' : ''; ?>" href="kelola_reservasi.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-calendar2-check-fill"></i></span>Validasi Reservasi</span>
            <?php if ($notif_count > 0): ?><span class="nav-badge"><?= $notif_count; ?></span><?php endif; ?>
        </a>

        <a class="nav-link <?= ($current_page === 'validasi_chat.php') ? 'active' : ''; ?>" href="validasi_chat.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-chat-dots-fill"></i></span>Validasi Chat</span>
        </a>

        <a class="nav-link <?= ($current_page === 'kelola_jadwal.php') ? 'active' : ''; ?>" href="kelola_jadwal.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-clock-history"></i></span>Jadwal Praktik</span>
        </a>

        <div class="nav-label">Database</div>

        <a class="nav-link <?= ($current_page === 'kelola_pasien.php') ? 'active' : ''; ?>" href="kelola_pasien.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-people-fill"></i></span>Pasien</span>
        </a>

        <a class="nav-link <?= ($current_page === 'laporan_hasil.php') ? 'active' : ''; ?>" href="laporan_hasil.php">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-file-earmark-medical-fill"></i></span>Laporan</span>
        </a>

        <a class="nav-link danger-link" href="../logout.php" onclick="return confirm('Yakin logout?')">
            <span class="nav-main"><span class="nav-icon"><i class="bi bi-box-arrow-left"></i></span>Logout</span>
        </a>
    </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById('sidebarMenu');
    const toggleBtn = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('show-sidebar');
        overlay.classList.toggle('show-overlay');
        document.body.style.overflow = sidebar.classList.contains('show-sidebar') ? 'hidden' : '';
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }
});
</script>

<div class="main-content">
    <header class="top-navbar">
        <div>
            <div class="page-kicker"><i class="bi bi-shield-check"></i> Panel Admin</div>
            <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($pageMeta['title']); ?></h4>
            <p class="text-muted small mb-0"><?= htmlspecialchars($pageMeta['subtitle']); ?></p>
        </div>

        <div class="admin-profile">
            <div class="text-end d-none d-sm-block">
                <div class="fw-bold text-dark"><?= htmlspecialchars($nama_admin); ?></div>
                <div class="text-muted small"><?= date('d M Y'); ?></div>
            </div>
            <div class="admin-avatar"><?= htmlspecialchars($adminInitial); ?></div>
        </div>
    </header>

    <div class="content-body">
