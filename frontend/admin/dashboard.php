<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Repositories\AdminRepository;
use Ncc\Services\AdminService;

// 1. Load Header (Sudah termasuk Sesi, Koneksi, Sidebar, dan Top Navbar)
include '../layouts/header_admin.php';

$adminService = new AdminService(new AdminRepository($koneksi));
$summary = $adminService->getDashboardSummary();

$jml_pasien = $summary['patients'];
$jml_ahli_gizi = $summary['nutritionists'];
$reservasi_pending = $summary['pending_reservations'];
$reservasi_selesai = $summary['completed_reservations'];

// 3. Logika Sapaan Waktu
date_default_timezone_set('Asia/Jakarta');
$jam = date('H');
if ($jam < 12) $sapaan = "Selamat Pagi";
elseif ($jam < 15) $sapaan = "Selamat Siang";
elseif ($jam < 18) $sapaan = "Selamat Sore";
else $sapaan = "Selamat Malam";
?>

<!-- KONTEN UTAMA DASHBOARD -->
<div class="container-fluid p-0">
    
    <!-- Welcome Banner Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="p-4 bg-white rounded-4 border shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><?= $sapaan; ?>, <?= explode(' ', $nama_admin)[0]; ?>!</h4>
                    <p class="text-muted mb-0 small">Sistem operasional NCC Polije berjalan normal hari ini.</p>
                </div>
                <div class="text-end d-none d-md-block">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        <i class="bi bi-calendar3 me-2 text-primary"></i><?= date('l, d F Y'); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row Statistik -->
    <div class="row g-4">
        
        <!-- Card: Pending -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-left: 5px solid #ffffff !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Butuh Validasi</p>
                        <h2 class="fw-bold mb-0"><?= $reservasi_pending; ?></h2>
                    </div>
                    <div class="p-2 bg-danger bg-opacity-10 rounded-3">
                        <i class="bi bi-bell-fill text-danger fs-4"></i>
                    </div>
                </div>
                <?php if($reservasi_pending > 0): ?>
                    <div class="mt-3 small text-danger fw-medium">
                        <i class="bi bi-arrow-right-circle me-1"></i> <a href="kelola_reservasi.php" class="text-danger text-decoration-none">Cek antrean sekarang</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card: Pasien -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-left: 5px solid #ffffff !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Total Pasien</p>
                        <h2 class="fw-bold mb-0"><?= $jml_pasien; ?></h2>
                    </div>
                    <div class="p-2 bg-primary bg-opacity-10 rounded-3">
                        <i class="bi bi-people-fill text-primary fs-4"></i>
                    </div>
                </div>
                <p class="mt-3 mb-0 text-muted small">Akun terdaftar aktif.</p>
            </div>
        </div>

        <!-- Card: Selesai -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-left: 5px solid #ffffff !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Selesai</p>
                        <h2 class="fw-bold mb-0"><?= $reservasi_selesai; ?></h2>
                    </div>
                    <div class="p-2 bg-success bg-opacity-10 rounded-3">
                        <i class="bi bi-check2-circle text-success fs-4"></i>
                    </div>
                </div>
                <p class="mt-3 mb-0 text-muted small">Konsultasi telah tuntas.</p>
            </div>
        </div>

        <!-- Card: Dietisien -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-left: 5px solid #ffffff !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Ahli Gizi</p>
                        <h2 class="fw-bold mb-0"><?= $jml_ahli_gizi; ?></h2>
                    </div>
                    <div class="p-2 bg-secondary bg-opacity-10 rounded-3">
                        <i class="bi bi-person-vcard-fill text-secondary fs-4"></i>
                    </div>
                </div>
                <p class="mt-3 mb-0 text-muted small">Staf medis tersedia.</p>
            </div>
        </div>

    </div>

    <!-- Quick SOP Section -->
    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Prosedur Harian Admin</h6>
                <div class="d-flex mb-3">
                    <div class="me-3"><i class="bi bi-1-circle-fill text-primary fs-5"></i></div>
                    <div class="text-muted small">Validasi setiap reservasi baru yang masuk untuk memastikan ketersediaan slot.</div>
                </div>
                <div class="d-flex mb-3">
                    <div class="me-3"><i class="bi bi-2-circle-fill text-primary fs-5"></i></div>
                    <div class="text-muted small">Hubungi pasien via WhatsApp jika terdapat perubahan jadwal mendadak.</div>
                </div>
                <div class="d-flex">
                    <div class="me-3"><i class="bi bi-3-circle-fill text-primary fs-5"></i></div>
                    <div class="text-muted small">Pastikan slot jadwal praktek untuk minggu depan sudah terisi di sistem.</div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php 
// 4. Load Footer (Menutup div content-body dan main-content)
include '../layouts/footer_admin.php'; 
?>
