<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : jadwal_konsultasi.php
 * PATH ASSETS  : ../assets/
 * ==========================================================================================
 */

require_once '../bootstrap.php';

use Ncc\Repositories\NutritionistRepository;
use Ncc\Services\FileUploadService;
use Ncc\Services\NutritionistService;

include '../layouts/header_gizi.php';

$nutritionistService = new NutritionistService(
    new NutritionistRepository($koneksi),
    new FileUploadService(dirname(__DIR__) . '/assets/dokumen_hasil')
);
$queueRows = $nutritionistService->getQueue($nama_gizi);
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">Daftar Antrean Konsultasi</h5>
            <p class="text-muted small mb-0">Total antrean saat ini: <b><?= count($queueRows); ?> pasien</b>.</p>
        </div>
        <div class="bg-white px-3 py-2 rounded-pill shadow-sm border small">
            <i class="bi bi-info-circle text-primary me-2"></i> Klik <b>Mulai Sesi</b> untuk mengisi diagnosa.
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold text-uppercase">Informasi Pasien</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase">Waktu Kedatangan</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase text-center">Keluhan</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase text-center">Status</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-uppercase text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($queueRows) === 0) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x d-block fs-1 opacity-25 mb-2"></i>
                                Belum ada antrean pasien saat ini.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($queueRows as $row) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark small"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($row['email_pasien']); ?></div>
                            </td>
                            <td>
                                <div class="fw-bold small text-dark"><?= date('d M Y', strtotime($row['tanggal_reservasi'])); ?></div>
                                <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.7rem;">
                                    <i class="bi bi-clock me-1"></i> <?= $row['waktu_reservasi']; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-pill border px-3" data-bs-toggle="modal" data-bs-target="#modalKeluhan<?= $row['id_reservasi']; ?>">
                                    Baca Keluhan
                                </button>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill small">
                                    Siap Konsultasi
                                </span>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="input_hasil.php?id_res=<?= $row['id_reservasi']; ?>&id_pasien=<?= $row['id_pasien']; ?>" 
                                   class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                    Mulai Sesi <i class="bi bi-arrow-right-short ms-1"></i>
                                </a>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalKeluhan<?= $row['id_reservasi']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h6 class="fw-bold mb-0 text-dark">Keluhan & Tujuan Konsultasi</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <p class="text-muted small mb-2">Informasi awal dari pasien <b><?= htmlspecialchars($row['nama_lengkap']); ?></b>:</p>
                                        <div class="p-3 bg-light rounded-4 border-start border-primary border-4">
                                            <p class="mb-0 text-dark small" style="line-height: 1.6;">
                                                <?php 
                                                    $keluhan = $row['keterangan'] ?? $row['keluhan'] ?? null;
                                                    echo ($keluhan) ? nl2br(htmlspecialchars($keluhan)) : "Tidak ada catatan tambahan.";
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 p-3 bg-white border rounded-4 shadow-sm d-flex align-items-center">
        <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
        </div>
        <p class="mb-0 small text-muted">
            <strong>Tips:</strong> Pastikan Anda telah membaca keluhan awal pasien sebelum memulai sesi konsultasi gizi agar pelayanan lebih maksimal.
        </p>
    </div>
</div>

<?php include '../layouts/footer_gizi.php'; ?>
