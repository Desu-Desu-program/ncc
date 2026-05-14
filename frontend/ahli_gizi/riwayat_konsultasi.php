<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : riwayat_konsultasi.php
 * PATH ASSETS  : ../assets/dokumen_hasil/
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

$keyword = isset($_POST['btn_cari']) ? trim((string) ($_POST['keyword'] ?? '')) : '';
$historyRows = $nutritionistService->getHistory($id_gizi, $keyword);
?>

<div class="container-fluid p-0">
    
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
            <h5 class="fw-bold text-dark mb-1">Rekam Medis Pasien</h5>
            <p class="text-muted small mb-0">Arsip hasil konsultasi dan rekomendasi diet yang telah selesai.</p>
        </div>
        <div class="col-md-6 text-end">
            <form action="" method="POST" class="d-inline-flex gap-2">
                <input type="text" name="keyword" class="form-control rounded-pill px-4 border-0 shadow-sm" 
                       placeholder="Cari nama pasien..." value="<?= htmlspecialchars($keyword); ?>">
                <button type="submit" name="btn_cari" class="btn btn-primary rounded-circle shadow-sm" style="width: 45px; height: 45px;">
                    <i class="bi bi-search"></i>
                </button>
                <?php if($keyword != ""): ?>
                    <a href="riwayat_konsultasi.php" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">TANGGAL</th>
                        <th class="py-3 text-muted small fw-bold">PASIEN</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS</th>
                        <th class="py-3 text-muted small fw-bold text-center">LAMPIRAN</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($historyRows) === 0) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted small">
                                <i class="bi bi-folder2-open d-block fs-1 opacity-25 mb-2"></i>
                                Belum ada riwayat konsultasi.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($historyRows as $row) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark small"><?= date('d M Y', strtotime($row['tanggal_update'])); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($row['tanggal_update'])); ?> WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['email_pasien']); ?></div>
                            </td>
                            <td class="text-center">
                                <?php if($row['status_laporan'] == 'Terkirim'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small">Terkirim</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill small text-dark">Draft Admin</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if(!empty($row['file_lampiran'])): ?>
                                    <a href="../assets/dokumen_hasil/<?= $row['file_lampiran']; ?>" target="_blank" class="text-primary fs-5" title="Lihat Lampiran">
                                        <i class="bi bi-file-earmark-image-fill"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-light btn-sm rounded-pill px-3 border fw-bold" data-bs-toggle="modal" data-bs-target="#modalLihat<?= $row['id_hasil']; ?>">
                                        Lihat
                                    </button>
                                    
                                    <?php if ($row['status_laporan'] !== 'Terkirim') : ?>
                                        <a href="edit_hasil.php?id=<?= $row['id_hasil']; ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-white shadow-sm">
                                            Edit
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalLihat<?= $row['id_hasil']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 rounded-4 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="fw-bold text-dark mb-0">Arsip Hasil Konsultasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label class="small text-muted fw-bold text-uppercase">Nama Pasien</label>
                                                <div class="text-dark fw-bold"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                            </div>
                                            <div class="col-6">
                                                <label class="small text-muted fw-bold text-uppercase">Selesai Pada</label>
                                                <div class="text-dark fw-bold"><?= date('d F Y', strtotime($row['tanggal_update'])); ?></div>
                                            </div>
                                        </div>
                                        <div class="p-3 bg-light rounded-4 border-start border-primary border-4">
                                            <label class="small text-primary fw-bold text-uppercase d-block mb-2">Kesimpulan & Rekomendasi:</label>
                                            <p class="mb-0 text-dark small" style="line-height: 1.7;">
                                                <?= nl2br(htmlspecialchars($row['kesimpulan'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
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
</div>

<?php include '../layouts/footer_gizi.php'; ?>
