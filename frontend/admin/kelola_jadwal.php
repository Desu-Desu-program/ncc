<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Repositories\AdminRepository;
use Ncc\Services\AdminService;

include '../layouts/header_admin.php';

$adminService = new AdminService(new AdminRepository($koneksi));

try {
    if (isset($_POST['btn_tambah'])) {
        $adminService->createSchedule($_POST);
        echo "<script>alert('Jadwal berhasil ditambahkan!'); window.location.href='kelola_jadwal.php';</script>";
        exit();
    }

    if (isset($_GET['hapus'])) {
        $adminService->deleteSchedule((int) ($_GET['hapus'] ?? 0));
        echo "<script>alert('Jadwal dihapus.'); window.location.href='kelola_jadwal.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='kelola_jadwal.php';</script>";
    exit();
}

$schedulePageData = $adminService->getSchedulePageData();
$schedules = $schedulePageData['schedules'];
$nutritionists = $schedulePageData['nutritionists'];
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">Pengaturan Jadwal Praktek</h5>
            <p class="text-muted small mb-0">Kelola ketersediaan waktu konsultasi Dietisien NCC.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
            <i class="bi bi-calendar-plus me-2"></i>Tambah Slot Baru
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">DIETISIEN</th>
                        <th class="py-3 text-muted small fw-bold">HARI / TANGGAL</th>
                        <th class="py-3 text-muted small fw-bold">JAM OPERASIONAL</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($schedules) === 0) : ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada jadwal. Klik tombol tambah untuk memulai.</td></tr>
                    <?php else : ?>
                        <?php foreach ($schedules as $row) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_ahli_gizi']); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">ID Petugas: #<?= $row['id_ahli_gizi']; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold"><?= $row['hari']; ?></div>
                                <div class="small text-muted"><?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                                    <i class="bi bi-clock me-1"></i> <?= substr($row['jam_mulai'], 0, 5); ?> - <?= substr($row['jam_selesai'], 0, 5); ?> WIB
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($row['status_jadwal'] == 'Tersedia'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill">Penuh</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="?hapus=<?= $row['id_jadwal']; ?>" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Hapus jadwal ini?')">
                                    <i class="bi bi-trash"></i>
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

<div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Buat Jadwal Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="formTambahJadwal">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Dietisien</label>
                        <select name="id_ahli_gizi" class="form-select rounded-3" required>
                            <option value="">-- Pilih Nama Ahli Gizi --</option>
                            <?php foreach($nutritionists as $g): ?>
                                <option value="<?= $g['id_ahli_gizi']; ?>"><?= $g['nama_ahli_gizi']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Praktek</label>
                        <input type="date" name="tanggal" class="form-control rounded-3" required min="<?= date('Y-m-d'); ?>">
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jam Mulai</label>
                            <input type="hidden" name="jam_mulai" id="jam_mulai_value">
                            <div class="row g-2">
                                <div class="col-6">
                                    <select class="form-select rounded-3 time-select" id="jam_mulai_jam" required aria-label="Jam mulai">
                                        <option value="">Jam</option>
                                        <?php for ($hour = 0; $hour <= 23; $hour++) : ?>
                                            <option value="<?= str_pad((string) $hour, 2, '0', STR_PAD_LEFT); ?>"><?= str_pad((string) $hour, 2, '0', STR_PAD_LEFT); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select class="form-select rounded-3 time-select" id="jam_mulai_menit" required aria-label="Menit mulai">
                                        <option value="">Menit</option>
                                        <?php for ($minute = 0; $minute <= 59; $minute++) : ?>
                                            <option value="<?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT); ?>"><?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jam Selesai</label>
                            <input type="hidden" name="jam_selesai" id="jam_selesai_value">
                            <div class="row g-2">
                                <div class="col-6">
                                    <select class="form-select rounded-3 time-select" id="jam_selesai_jam" required aria-label="Jam selesai">
                                        <option value="">Jam</option>
                                        <?php for ($hour = 0; $hour <= 23; $hour++) : ?>
                                            <option value="<?= str_pad((string) $hour, 2, '0', STR_PAD_LEFT); ?>"><?= str_pad((string) $hour, 2, '0', STR_PAD_LEFT); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select class="form-select rounded-3 time-select" id="jam_selesai_menit" required aria-label="Menit selesai">
                                        <option value="">Menit</option>
                                        <?php for ($minute = 0; $minute <= 59; $minute++) : ?>
                                            <option value="<?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT); ?>"><?= str_pad((string) $minute, 2, '0', STR_PAD_LEFT); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-text mt-2">Gunakan format 24 jam. Jam selesai wajib lebih besar dari jam mulai.</div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" name="btn_tambah" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Simpan ke Sistem</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formTambahJadwal');
    const selects = document.querySelectorAll('.time-select');
    const startValue = document.getElementById('jam_mulai_value');
    const endValue = document.getElementById('jam_selesai_value');

    function compose(prefix) {
        const hour = document.getElementById(prefix + '_jam').value;
        const minute = document.getElementById(prefix + '_menit').value;
        return hour !== '' && minute !== '' ? hour + ':' + minute : '';
    }

    function syncTimes() {
        startValue.value = compose('jam_mulai');
        endValue.value = compose('jam_selesai');
    }

    selects.forEach(function (select) {
        select.addEventListener('change', syncTimes);
    });

    form.addEventListener('submit', function (event) {
        syncTimes();

        if (startValue.value === '' || endValue.value === '') {
            event.preventDefault();
            alert('Jam mulai dan jam selesai wajib dipilih.');
            return;
        }

        if (endValue.value <= startValue.value) {
            event.preventDefault();
            alert('Jam selesai harus lebih besar dari jam mulai.');
        }
    });
});
</script>

<?php include '../layouts/footer_admin.php'; ?>
