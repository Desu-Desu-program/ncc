<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Repositories\AdminRepository;
use Ncc\Services\AdminService;

// 1. Load Header Admin
include '../layouts/header_admin.php';

$adminService = new AdminService(new AdminRepository($koneksi));

try {
    if (isset($_GET['hapus'])) {
        $adminService->deletePatient((int) $_GET['hapus']);
        echo "<script>alert('Data pasien berhasil dihapus.'); window.location.href='kelola_pasien.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='kelola_pasien.php';</script>";
    exit();
}

$keyword = isset($_POST['btn_cari']) ? trim((string) ($_POST['keyword'] ?? '')) : '';
$patients = $adminService->getPatients($keyword);
?>

<div class="container-fluid p-0">
    
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
            <h5 class="fw-bold text-dark mb-1">Daftar Kontak Pasien</h5>
            <p class="text-muted small mb-0">Total: <?= count($patients); ?> pasien dengan reservasi terkonfirmasi.</p>
        </div>
        <div class="col-md-6">
            <form action="" method="POST" class="d-flex gap-2">
                <input type="text" name="keyword" class="form-control rounded-pill px-4 border-0 shadow-sm" 
                       placeholder="Cari nama, email, atau alamat..." value="<?= $keyword; ?>">
                <button type="submit" name="btn_cari" class="btn btn-primary rounded-circle shadow-sm" style="width: 45px; height: 45px;">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold text-uppercase">Nama Pasien</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase">Email</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase">Jenis Kelamin</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase">No. WhatsApp</th>
                        <th class="py-3 text-muted small fw-bold text-uppercase">Alamat</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($patients) === 0) : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Data pasien tidak ditemukan.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($patients as $row) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;">ID: #PS-<?= $row['id_pasien']; ?></div>
                            </td>
                            <td>
                                <span class="small text-secondary"><?= htmlspecialchars($row['email_pasien']); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill small">
                                    <?= htmlspecialchars($row['jenis_kelamin'] ?? 'Belum diatur'); ?>
                                </span>
                            </td>
                            <td>
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $row['no_telp']); ?>" target="_blank" class="text-decoration-none">
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small">
                                        <i class="bi bi-whatsapp me-1"></i> <?= htmlspecialchars($row['no_telp'] ?? '-'); ?>
                                    </span>
                                </a>
                            </td>
                            <td>
                                <div class="small text-muted text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($row['alamat'] ?? '-'); ?>">
                                    <?= htmlspecialchars($row['alamat'] ?? '-'); ?>
                                </div>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="?hapus=<?= $row['id_pasien']; ?>" 
                                   class="btn btn-light btn-sm rounded-circle border-0" 
                                   onclick="return confirm('Hapus data pasien ini?')"
                                   title="Hapus Akun">
                                    <i class="bi bi-trash-fill text-danger"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php 
// 5. Load Footer Admin
include '../layouts/footer_admin.php'; 
?>
