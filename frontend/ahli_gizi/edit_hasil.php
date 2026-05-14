<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : edit_hasil.php
 * DESCRIPTION  : Form perbaikan laporan Ahli Gizi sebelum divalidasi Admin.
 * ==========================================================================================
 */

require_once '../bootstrap.php';

use Ncc\Repositories\NutritionistRepository;
use Ncc\Services\FileUploadService;
use Ncc\Services\NutritionistService;

$nutritionistId = (int) ($_SESSION['id_ahli_gizi'] ?? 0);
$resultId = (int) ($_GET['id'] ?? 0);

$nutritionistService = new NutritionistService(
    new NutritionistRepository($koneksi),
    new FileUploadService(dirname(__DIR__) . '/assets/dokumen_hasil')
);

try {
    $data = $nutritionistService->getEditableResult($resultId, $nutritionistId);

    if (isset($_POST['btn_update'])) {
        $nutritionistService->updateConsultationResult(
            $resultId,
            (int) $data['id_pasien'],
            $nutritionistId,
            (string) ($_POST['kesimpulan'] ?? ''),
            $_FILES['dokumen'] ?? [],
            (string) ($data['file_lampiran'] ?? '')
        );
        echo "<script>alert('Data dan Rekomendasi Gizi berhasil diperbarui!'); window.location.href='riwayat_konsultasi.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='riwayat_konsultasi.php';</script>";
    exit();
}

include '../layouts/header_gizi.php';
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Edit Hasil Konsultasi</h5>
        <p class="text-muted small">Memperbaiki rekam medis pasien: <b><?= htmlspecialchars($data['nama_lengkap']); ?></b></p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">DIAGNOSA & REKOMENDASI GIZI</label>
                        <textarea name="kesimpulan" class="form-control rounded-4 p-3" rows="8" required><?= htmlspecialchars($data['kesimpulan']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">GANTI LAMPIRAN (GAMBAR/PDF)</label>
                        
                        <?php if (!empty($data['file_lampiran'])) : ?>
                            <div class="alert alert-info border-0 rounded-4 d-flex align-items-center small mb-3">
                                <i class="bi bi-file-earmark-image fs-4 me-3"></i>
                                <div>
                                    <strong>File yang tersimpan saat ini:</strong><br>
                                    <a href="../assets/dokumen_hasil/<?= $data['file_lampiran']; ?>" target="_blank" class="text-decoration-none fw-bold">
                                        <?= $data['file_lampiran']; ?> <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="dokumen" class="form-control rounded-3">
                        <div class="form-text mt-2 text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Pilih file baru <b>hanya</b> jika ingin mengganti lampiran. Kosongkan jika tidak ingin merubah file yang sudah ada.</div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-2">
                        <a href="riwayat_konsultasi.php" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm border">Batal</a>
                        <button type="submit" name="btn_update" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="p-4 bg-white rounded-4 shadow-sm border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-success me-2"></i>Panduan Koreksi</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Pastikan gambar/dokumen rekomendasi terlihat jelas.</li>
                    <li class="mb-2">Jika Anda mengunggah file baru, file lama pasien akan terhapus otomatis secara permanen.</li>
                    <li>Perubahan ini akan langsung terlihat di sistem Admin NCC untuk divalidasi ulang.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer_gizi.php'; ?>
