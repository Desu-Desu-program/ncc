<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class PatientDashboardPage
{
    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function render(): void
    {
        $this->guard();
        $patient = $this->getPatient();
        $reportCount = $this->countSentReports();
        $bmiStatus = $this->resolveBmiStatus((float) ($patient['bmi'] ?? 0));

        $patientName = (string) ($patient['nama_lengkap'] ?? ($_SESSION['nama'] ?? 'Pasien'));
        $weight = (float) ($patient['berat_badan'] ?? 0);
        $height = (float) ($patient['tinggi_badan'] ?? 0);
        $bmi = (float) ($patient['bmi'] ?? 0);
        $dailyCalories = $this->calculateDailyCalories($patient);

        include '../layouts/header.php';
        ?>
        <style>
            .hero-curved {
                background: linear-gradient(135deg, var(--ice-blue) 0%, var(--glacier) 100%);
                border-bottom-left-radius: 40px;
                border-bottom-right-radius: 40px;
                padding: 40px 0 80px;
                margin-bottom: -50px;
                position: relative;
                z-index: 1;
            }

            .menu-app-wrapper {
                position: relative;
                z-index: 2;
            }

            .menu-circle {
                width: 65px;
                height: 65px;
                border-radius: 50%;
                border: 2px solid var(--turquoise);
                background-color: var(--white);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 10px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 10px rgba(68, 127, 152, 0.1);
            }

            .menu-circle i {
                font-size: 1.8rem;
                color: var(--slate-blue);
            }

            .menu-item:hover .menu-circle {
                background-color: var(--turquoise);
                transform: translateY(-5px);
            }

            .menu-item:hover .menu-circle i {
                color: var(--white);
            }

            .menu-text {
                font-size: 0.8rem;
                font-weight: 500;
                color: var(--text-dark);
                line-height: 1.2;
            }

            .stat-card-real {
                background: var(--white);
                border-radius: 20px;
                padding: 25px;
                border: 1px solid var(--platinum);
                box-shadow: 0 4px 12px rgba(0,0,0,0.03);
                text-align: center;
                height: 100%;
                transition: 0.3s;
            }

            .stat-card-real:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(68, 127, 152, 0.1);
            }

            .stat-value {
                font-size: 2.2rem;
                font-weight: 700;
                color: var(--turquoise);
                display: block;
            }
        </style>

        <section class="hero-curved">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm border border-light">
                            <div>
                                <h4 class="fw-bold text-turquoise mb-1">Halo, <?= htmlspecialchars(explode(' ', $patientName)[0]); ?>!</h4>
                                <p class="text-muted small mb-0">Selamat datang kembali di Dashboard NCC Polije</p>
                            </div>
                            <div class="bg-ice-blue rounded-circle p-3 text-turquoise shadow-sm">
                                <i class="bi bi-person-badge-fill fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-app-wrapper mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="bg-white p-4 rounded-4 shadow-sm border border-light">
                            <div class="row row-cols-3 row-cols-md-4 g-4 text-center">
                                <div class="col menu-item">
                                    <a href="chat_room.php" class="text-decoration-none">
                                        <div class="menu-circle"><i class="bi bi-chat-dots-fill"></i></div>
                                        <div class="menu-text">Chat Ahli<br>Gizi</div>
                                    </a>
                                </div>

                                <div class="col menu-item">
                                    <a href="inbox_konsultasi.php" class="text-decoration-none">
                                        <div class="menu-circle position-relative">
                                            <i class="bi bi-envelope-check-fill"></i>
                                            <?php if ($reportCount > 0): ?>
                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                                    <?= $reportCount > 9 ? '9+' : $reportCount; ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="menu-text">Inbox<br>Pesan</div>
                                    </a>
                                </div>

                                <div class="col menu-item">
                                    <a href="../pages_pengunjung/artikel.php" class="text-decoration-none">
                                        <div class="menu-circle"><i class="bi bi-journal-text"></i></div>
                                        <div class="menu-text">Artikel<br>Edukasi</div>
                                    </a>
                                </div>

                                <div class="col menu-item">
                                    <a href="profil.php" class="text-decoration-none">
                                        <div class="menu-circle"><i class="bi bi-person-bounding-box"></i></div>
                                        <div class="menu-text">Profil<br>Data Gizi</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5 pb-5">
            <div class="container">
                <h5 class="fw-bold text-dark mb-4 text-center">Analisis Gizi Terkini</h5>
                <div class="row g-4 justify-content-center">
                    <div class="col-6 col-md-3">
                        <div class="stat-card-real">
                            <small class="text-muted d-block mb-1">Status BMI</small>
                            <span class="stat-value"><?= $bmi > 0 ? number_format($bmi, 1) : '0'; ?></span>
                            <small class="<?= htmlspecialchars($bmiStatus['class']); ?> fw-bold"><?= htmlspecialchars($bmiStatus['label']); ?></small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-card-real">
                            <small class="text-muted d-block mb-1">Estimasi Kalori</small>
                            <span class="stat-value"><?= number_format($dailyCalories); ?></span>
                            <small class="text-muted">Kkal / hari</small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-card-real">
                            <small class="text-muted d-block mb-1">Berat Badan</small>
                            <span class="stat-value"><?= $weight > 0 ? number_format($weight, 1) : '0'; ?></span>
                            <small class="text-muted">kg</small>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-card-real">
                            <small class="text-muted d-block mb-1">Tinggi Badan</small>
                            <span class="stat-value"><?= $height > 0 ? number_format($height, 1) : '0'; ?></span>
                            <small class="text-muted">cm</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
        include '../layouts/footer.php';
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::redirect('../logout.php');
        }
    }

    private function getPatient(): array
    {
        $statement = $this->connection->prepare(
            'SELECT id_pasien, nama_lengkap, berat_badan, tinggi_badan, bmi, jenis_kelamin
             FROM pasien
             WHERE id_pasien = ?
             LIMIT 1'
        );
        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $patient = $result->fetch_assoc();
        $statement->close();

        return $patient ?: [];
    }

    private function countSentReports(): int
    {
        $statement = $this->connection->prepare(
            "SELECT COUNT(*) AS total
             FROM hasil h
             JOIN reservasi r ON r.id_reservasi = h.id_reservasi
             WHERE r.id_pasien = ?
               AND h.status_laporan = 'Terkirim'"
        );
        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    private function resolveBmiStatus(float $bmi): array
    {
        if ($bmi <= 0) {
            return ['label' => 'Data Kosong', 'class' => 'text-muted'];
        }

        if ($bmi < 18.5) {
            return ['label' => 'Kurus', 'class' => 'text-warning'];
        }

        if ($bmi < 25) {
            return ['label' => 'Normal', 'class' => 'text-success'];
        }

        if ($bmi < 30) {
            return ['label' => 'Berlebih', 'class' => 'text-warning'];
        }

        return ['label' => 'Obesitas', 'class' => 'text-danger'];
    }

    private function calculateDailyCalories(array $patient): int
    {
        $weight = (float) ($patient['berat_badan'] ?? 0);
        $height = (float) ($patient['tinggi_badan'] ?? 0);
        $gender = (string) ($patient['jenis_kelamin'] ?? '');

        if ($weight <= 0 || $height <= 0) {
            return 0;
        }

        $base = (10 * $weight) + (6.25 * $height) - (5 * 20);

        return (int) round($gender === 'Perempuan' ? $base - 161 : $base + 5);
    }
}

(new PatientDashboardPage($koneksi, new SessionManager()))->render();
