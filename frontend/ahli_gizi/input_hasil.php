<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : input_hasil.php
 * PATH ASSETS  : ../assets/dokumen_hasil/
 * ==========================================================================================
 */

require_once '../bootstrap.php';

use Ncc\Repositories\NutritionistRepository;
use Ncc\Services\FileUploadService;
use Ncc\Services\NutritionistService;

$nutritionistService = new NutritionistService(
    new NutritionistRepository($koneksi),
    new FileUploadService(dirname(__DIR__) . '/assets/dokumen_hasil')
);

$id_res = (int) ($_GET['id_res'] ?? 0);
$id_pasien = (int) ($_GET['id_pasien'] ?? 0);

if ($id_res <= 0 || $id_pasien <= 0) {
    echo "<script>alert('Data pasien tidak ditemukan!'); window.location.href='jadwal_konsultasi.php';</script>";
    exit();
}

try {
    $pasien = $nutritionistService->getPatient($id_pasien);

    if (isset($_POST['btn_simpan'])) {
        $nutritionistService->saveConsultationResult(
            $id_pasien,
            (int) ($_SESSION['id_ahli_gizi'] ?? 0),
            $id_res,
            (string) ($_POST['kesimpulan'] ?? ''),
            $_FILES['dokumen'] ?? []
        );
        echo "<script>alert('Hasil konsultasi berhasil disimpan!'); window.location.href='dashboard.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='jadwal_konsultasi.php';</script>";
    exit();
}

include '../layouts/header_gizi.php';
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Input Hasil Konsultasi</h5>
        <p class="text-muted small mb-0">Catat diagnosa dan rekomendasi diet untuk pasien di bawah ini.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4 p-3 bg-light rounded-4 d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Pasien:</p>
                            <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($pasien['nama_lengkap']); ?></h6>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Kesimpulan & Saran Gizi</label>
                        <textarea name="kesimpulan" class="form-control rounded-4 p-3" rows="8" 
                                  placeholder="Tuliskan saran gizi dan rekomendasi menu..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Unggah Lampiran (Gambar/PDF)</label>
                        <input type="file" name="dokumen" class="form-control rounded-3">
                        <small class="text-muted mt-2 d-block">Maksimal 5MB. Format: JPG, PNG, PDF.</small>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <a href="jadwal_konsultasi.php" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" name="btn_simpan" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            Simpan & Kirim
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-info bg-opacity-10 border border-info border-opacity-25">
                <h6 class="fw-bold text-info mb-3"><i class="bi bi-info-circle me-2"></i>Instruksi</h6>
                <ul class="small text-dark ps-3 mb-0">
                    <li class="mb-2">Pastikan diagnosa sudah sesuai dengan kondisi pasien.</li>
                    <li class="mb-2">Lampiran bersifat opsional (bisa dikosongkan).</li>
                    <li>Setelah disimpan, data akan masuk ke dashboard Admin untuk divalidasi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer_gizi.php'; ?>
