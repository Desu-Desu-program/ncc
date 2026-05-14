<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class PatientProfilePage
{
    private string $successMessage = '';
    private string $errorMessage = '';

    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function render(): void
    {
        $this->guard();
        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_simpan'])) {
            $this->handleProfileUpdate($patientId);
        }

        $patient = $this->getPatient($patientId);
        $reservationHistory = $this->getReservationHistory($patientId);

        include '../layouts/header.php';
        ?>
        <style>
            :root {
                --ncc-primary: #447f98;
                --ncc-secondary: #324b5c;
                --ncc-bg-body: #f8fafc;
                --ncc-border: #e2e8f0;
            }
            body { background-color: var(--ncc-bg-body); font-family: 'Poppins', sans-serif; color: #475569; }
            h1, h2, h3, h4, h5, h6 { color: var(--ncc-secondary); font-weight: 800; }

            .profil-header {
                background: linear-gradient(135deg, var(--ncc-secondary) 0%, var(--ncc-primary) 100%);
                padding: 60px 0 80px;
                border-bottom-left-radius: 40px;
                border-bottom-right-radius: 40px;
                color: white;
                margin-bottom: -50px;
            }

            .profil-card {
                background: white; border-radius: 24px; padding: 40px;
                box-shadow: 0 15px 30px rgba(0,0,0,0.05); border: 1px solid var(--ncc-border);
                margin-bottom: 30px;
            }

            .avatar-circle {
                width: 100px; height: 100px; border-radius: 50%;
                background: #e4f1f7; color: var(--ncc-primary); display: flex;
                align-items: center; justify-content: center; font-size: 3rem;
                border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                margin-top: -80px; margin-bottom: 20px;
            }

            .form-label { font-weight: 600; color: var(--ncc-secondary); font-size: 0.9rem; }
            .form-control { border-radius: 12px; padding: 12px 15px; border-color: var(--ncc-border); background-color: #f8fafc; }

            .btn-simpan {
                background-color: var(--ncc-primary); color: white; border-radius: 50px;
                padding: 12px 30px; font-weight: 700; transition: 0.3s; border: none;
            }
            .btn-simpan:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(68, 127, 152, 0.2); }

            .riwayat-item {
                padding: 20px; border: 1px solid var(--ncc-border); border-radius: 16px;
                margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;
                transition: 0.3s;
            }

            .badge-tolak { cursor: help; }
        </style>

        <div class="profil-header">
            <div class="container text-center">
                <h2 class="text-white mb-2">Pengaturan Profil & Fisik</h2>
                <p class="mb-0 opacity-75">Data Anda digunakan untuk kebutuhan administrasi dan rekam medis.</p>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="profil-card">
                        <div class="avatar-circle mx-auto"><i class="bi bi-person-fill"></i></div>
                        <h4 class="text-center mb-4"><?= htmlspecialchars((string) ($patient['nama_lengkap'] ?? 'Pasien')); ?></h4>

                        <?php if ($this->successMessage !== ''): ?>
                            <div class="alert alert-success rounded-4 border-0 mb-4"><i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($this->successMessage); ?></div>
                        <?php endif; ?>

                        <?php if ($this->errorMessage !== ''): ?>
                            <div class="alert alert-danger rounded-4 border-0 mb-4"><i class="bi bi-exclamation-circle-fill me-2"></i><?= htmlspecialchars($this->errorMessage); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <h6 class="fw-bold mb-3 mt-4 text-primary border-bottom pb-2">Informasi Akun</h6>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_pasien" class="form-control" value="<?= htmlspecialchars((string) ($patient['nama_lengkap'] ?? '')); ?>" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Alamat Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars((string) ($patient['email_pasien'] ?? '')); ?>">
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <label class="form-label">Nomor HP / WhatsApp</label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars((string) ($patient['no_telp'] ?? '')); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <?php $selectedGender = (string) ($patient['jenis_kelamin'] ?? 'Belum diatur'); ?>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="Belum diatur" <?= $selectedGender === 'Belum diatur' ? 'selected' : ''; ?>>Belum diatur</option>
                                    <option value="Laki-laki" <?= $selectedGender === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= $selectedGender === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>

                            <h6 class="fw-bold mb-3 mt-5 text-primary border-bottom pb-2">Data Fisik Klinis</h6>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Berat Badan Terkini</label>
                                    <div class="input-group">
                                        <input type="number" step="0.1" min="0" name="berat_badan" class="form-control" value="<?= htmlspecialchars((string) ($patient['berat_badan'] ?? '0')); ?>">
                                        <span class="input-group-text">Kg</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <label class="form-label">Tinggi Badan</label>
                                    <div class="input-group">
                                        <input type="number" step="0.1" min="0" name="tinggi_badan" class="form-control" value="<?= htmlspecialchars((string) ($patient['tinggi_badan'] ?? '0')); ?>">
                                        <span class="input-group-text">Cm</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="btn_simpan" class="btn-simpan"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="profil-card p-4 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                            <h5 class="fw-bold mb-0">Riwayat Reservasi</h5>
                            <a href="reservasi.php" class="small text-decoration-none fw-bold">Buat Baru</a>
                        </div>

                        <?php if ($reservationHistory === []): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-calendar-x fs-1 opacity-50 mb-2"></i>
                                <p class="small mb-0">Belum ada riwayat pengajuan.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reservationHistory as $reservation): ?>
                                <?php $badge = $this->resolveBadge($reservation); ?>
                                <div class="riwayat-item">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars(date('d M Y', strtotime((string) $reservation['tanggal_reservasi']))); ?></h6>
                                        <small class="text-muted">Jam: <?= htmlspecialchars((string) ($reservation['waktu_reservasi'] ?? '-')); ?></small>
                                    </div>
                                    <span class="badge <?= htmlspecialchars($badge['class']); ?> rounded-pill px-3 py-2" <?= $badge['modal_trigger']; ?>>
                                        <?= htmlspecialchars((string) $reservation['status']); ?>
                                        <?php if ($badge['show_icon']): ?><i class="bi bi-info-circle ms-1"></i><?php endif; ?>
                                    </span>
                                </div>

                                <?php if ($badge['show_modal']): ?>
                                    <div class="modal fade" id="modalTolak<?= (int) $reservation['id_reservasi']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 rounded-4 shadow">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="fw-bold text-danger mb-0">Informasi Penolakan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <p class="text-muted small mb-2">Admin memberikan keterangan berikut untuk reservasi tanggal <?= htmlspecialchars(date('d M Y', strtotime((string) $reservation['tanggal_reservasi']))); ?>:</p>
                                                    <div class="p-3 bg-danger bg-opacity-10 border-start border-danger border-4 rounded-3">
                                                        <p class="mb-0 fw-bold text-dark"><q><?= htmlspecialchars((string) ($reservation['alasan_tolak'] ?: 'Tidak ada alasan spesifik.')); ?></q></p>
                                                    </div>
                                                    <p class="small text-muted mt-3 mb-0 text-center">Silakan hubungi admin atau buat reservasi baru di hari lain.</p>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <a href="beranda.php" class="btn btn-outline-secondary w-100 rounded-pill fw-bold py-3 shadow-sm" style="background: white;">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
        <?php
        include '../layouts/footer.php';
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::redirect('../login.php');
        }
    }

    private function handleProfileUpdate(int $patientId): void
    {
        $name = trim((string) ($_POST['nama_pasien'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['no_hp'] ?? ''));
        $gender = trim((string) ($_POST['jenis_kelamin'] ?? 'Belum diatur'));
        $weight = (float) ($_POST['berat_badan'] ?? 0);
        $height = (float) ($_POST['tinggi_badan'] ?? 0);

        if ($name === '') {
            $this->errorMessage = 'Nama lengkap wajib diisi.';
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errorMessage = 'Format email tidak valid.';
            return;
        }

        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
            $this->errorMessage = 'Nomor HP tidak valid.';
            return;
        }

        if (!in_array($gender, ['Laki-laki', 'Perempuan', 'Belum diatur'], true)) {
            $this->errorMessage = 'Jenis kelamin tidak valid.';
            return;
        }

        $bmi = 0.0;
        if ($weight > 0 && $height > 0) {
            $heightInMeter = $height / 100;
            $bmi = $weight / ($heightInMeter * $heightInMeter);
        }

        $statement = $this->connection->prepare(
            'UPDATE pasien
             SET nama_lengkap = ?, email_pasien = ?, no_telp = ?, jenis_kelamin = ?, berat_badan = ?, tinggi_badan = ?, bmi = ?
             WHERE id_pasien = ?'
        );
        $statement->bind_param('ssssdddi', $name, $email, $phone, $gender, $weight, $height, $bmi, $patientId);
        $success = $statement->execute();
        $statement->close();

        if (!$success) {
            $this->errorMessage = 'Gagal memperbarui data. Silakan coba lagi.';
            return;
        }

        $_SESSION['nama'] = $name;
        $this->successMessage = 'Data diri, fisik, dan profil Anda berhasil diperbarui.';
    }

    private function getPatient(int $patientId): array
    {
        $statement = $this->connection->prepare(
            'SELECT id_pasien, nama_lengkap, email_pasien, no_telp, jenis_kelamin, berat_badan, tinggi_badan, bmi
             FROM pasien
             WHERE id_pasien = ?
             LIMIT 1'
        );
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $patient = $result->fetch_assoc();
        $statement->close();

        return $patient ?: [];
    }

    private function getReservationHistory(int $patientId): array
    {
        $statement = $this->connection->prepare(
            "SELECT r.id_reservasi, r.tanggal_reservasi, r.waktu_reservasi, pb.status, pb.alasan_tolak
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             WHERE r.id_pasien = ?
               AND pb.jenis_layanan = 'reservasi'
             ORDER BY r.id_reservasi DESC
             LIMIT 5"
        );
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    private function resolveBadge(array $reservation): array
    {
        $status = strtolower((string) ($reservation['status'] ?? ''));

        if ($status === 'acc' || $status === 'chat aktif' || $status === 'selesai') {
            return [
                'class' => 'bg-success',
                'modal_trigger' => '',
                'show_icon' => false,
                'show_modal' => false,
            ];
        }

        if ($status === 'ditolak' || $status === 'pembayaran ditolak') {
            return [
                'class' => 'bg-danger badge-tolak',
                'modal_trigger' => 'data-bs-toggle="modal" data-bs-target="#modalTolak' . (int) $reservation['id_reservasi'] . '"',
                'show_icon' => true,
                'show_modal' => true,
            ];
        }

        return [
            'class' => 'bg-warning text-dark',
            'modal_trigger' => '',
            'show_icon' => false,
            'show_modal' => false,
        ];
    }
}

(new PatientProfilePage($koneksi, new SessionManager()))->render();
