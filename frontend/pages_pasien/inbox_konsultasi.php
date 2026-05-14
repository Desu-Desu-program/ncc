<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class PatientInboxPage
{
    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function render(): void
    {
        $this->guard();

        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $patientName = (string) ($_SESSION['nama'] ?? 'Pasien');
        $reports = $this->getInboxReports($patientId);

        include '../layouts/header.php';
        ?>
        <style>
            :root {
                --ncc-primary: #447f98;
                --ncc-secondary: #324b5c;
                --ncc-bg: #f8fafc;
            }
            body { background-color: var(--ncc-bg); font-family: 'Poppins', sans-serif; }

            .inbox-hero {
                background: linear-gradient(135deg, var(--ncc-secondary) 0%, var(--ncc-primary) 100%);
                padding: 50px 0 70px 0;
                border-bottom-left-radius: 40px;
                border-bottom-right-radius: 40px;
                color: white;
                margin-bottom: -40px;
            }

            .custom-accordion .accordion-item {
                border: none; border-radius: 20px; margin-bottom: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.04); overflow: hidden; background: white;
            }

            .custom-accordion .accordion-button {
                padding: 20px 30px; font-weight: 600; color: var(--ncc-secondary);
                background-color: white; box-shadow: none; border-bottom: 1px solid transparent; transition: 0.3s;
            }

            .custom-accordion .accordion-button:not(.collapsed) {
                background-color: #f8fafc; color: var(--ncc-primary); border-bottom: 1px solid #e2e8f0;
            }

            .custom-accordion .accordion-button::after {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23324b5c'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            }

            .accordion-body-custom { padding: 30px; position: relative; }

            .badge-ahli {
                background-color: #e4f1f7; color: var(--ncc-primary);
                padding: 6px 12px; border-radius: 50px; font-weight: 600; font-size: 0.75rem;
            }

            .hasil-box {
                background-color: #fcfdfe; border-left: 4px solid var(--ncc-primary);
                padding: 20px; border-radius: 0 12px 12px 0; margin-top: 15px;
            }
        </style>

        <div class="inbox-hero">
            <div class="container text-center position-relative">
                <a href="beranda.php" class="btn btn-light btn-sm rounded-pill position-absolute top-0 start-0 mt-2 ms-3 text-secondary fw-bold shadow-sm d-none d-md-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                </a>

                <h2 class="text-white mb-2 fw-bold">Inbox Konsultasi</h2>
                <p class="mb-0 opacity-75">Riwayat hasil rekomendasi gizi dari Ahli Gizi Anda.</p>

                <div class="mt-3 d-md-none">
                    <a href="beranda.php" class="btn btn-outline-light btn-sm rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Beranda
                    </a>
                </div>
            </div>
        </div>

        <div class="container mb-5 position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <?php if ($reports === []): ?>
                        <div class="bg-white rounded-4 text-center py-5 shadow-sm border">
                            <i class="bi bi-mailbox2 text-muted" style="font-size: 5rem; opacity: 0.5;"></i>
                            <h5 class="mt-4 fw-bold text-dark">Kotak Masuk Kosong</h5>
                            <p class="text-muted">Anda belum memiliki riwayat konsultasi yang selesai.</p>
                            <a href="reservasi.php" class="btn btn-primary rounded-pill px-4 mt-2">Buat Reservasi Baru</a>
                        </div>
                    <?php else: ?>
                        <div class="accordion custom-accordion" id="accordionInbox">
                            <?php foreach ($reports as $index => $report): ?>
                                <?php
                                $counter = $index + 1;
                                $isFirst = $counter === 1;
                                $reportId = (int) $report['id_reservasi'];
                                $reportText = (string) ($report['kesimpulan'] ?: $report['hasil_konsultasi']);
                                $attachment = (string) ($report['file_lampiran'] ?? '');
                                $attachmentExt = strtolower((string) pathinfo($attachment, PATHINFO_EXTENSION));
                                $isImageAttachment = in_array($attachmentExt, ['jpg', 'jpeg', 'png', 'gif'], true);
                                ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?= $counter; ?>">
                                        <button class="accordion-button <?= $isFirst ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $counter; ?>" aria-expanded="<?= $isFirst ? 'true' : 'false'; ?>">
                                            <div class="w-100 d-flex justify-content-between align-items-center pe-3 flex-wrap gap-2">
                                                <div>
                                                    <i class="bi bi-calendar-check text-primary me-2"></i>
                                                    Sesi Tanggal: <span class="fw-bold"><?= htmlspecialchars(date('d F Y', strtotime((string) $report['tanggal_reservasi']))); ?></span>
                                                </div>
                                                <span class="badge-ahli"><i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars((string) $report['ahli_gizi']); ?></span>
                                            </div>
                                        </button>
                                    </h2>

                                    <div id="collapse<?= $counter; ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : ''; ?>" data-bs-parent="#accordionInbox">
                                        <div class="accordion-body-custom">
                                            
                                            <div class="row mb-4 border-bottom pb-3">
                                                <div class="col-md-6 mb-2 mb-md-0">
                                                    <p class="small text-muted mb-1 fw-bold">Nama Pasien:</p>
                                                    <p class="fw-bold text-dark mb-0"><?= htmlspecialchars($patientName); ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="small text-muted mb-1 fw-bold">Keluhan Awal:</p>
                                                    <p class="small text-dark border p-2 rounded bg-light mb-0"><?= nl2br(htmlspecialchars((string) $report['keluhan'])); ?></p>
                                                </div>
                                            </div>

                                            <div>
                                                <h6 class="fw-bold text-primary"><i class="bi bi-clipboard2-pulse me-2"></i>Rekomendasi Dietisien:</h6>
                                                <div class="hasil-box text-dark mb-3">
                                                    <?= nl2br(htmlspecialchars($reportText)); ?>
                                                </div>
                                            </div>

                                            <?php if ($attachment !== '' && $isImageAttachment): ?>
                                                <div class="mt-4 pt-3">
                                                    <h6 class="fw-bold text-secondary small"><i class="bi bi-image me-2"></i>Dokumen Panduan (Menu/Brosur):</h6>
                                                    <img src="../assets/dokumen_hasil/<?= rawurlencode($attachment); ?>" class="img-fluid rounded border" alt="Lampiran Gizi" style="max-height: 400px; object-fit: contain;">
                                                </div>
                                            <?php endif; ?>

                                            <!-- AREA TOMBOL UNDUH / CETAK LAPORAN -->
                                            <div class="mt-4 d-flex flex-wrap justify-content-end gap-2 border-top pt-4">
                                                
                                         

                                                <!-- Pilihan 2: Buka halaman laporan utuh (seperti yang dibuat admin) untuk di Save as PDF -->
                                                <a href="cetak_hasil.php?id_hasil=<?= (int) $report['id_hasil']; ?>" target="_blank" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">
                                                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Buka & Unduh Laporan Lengkap
                                                </a>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php
        include '../layouts/footer.php';
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::alertAndRedirect('Akses ditolak.', '../login.php');
        }
    }

    private function getInboxReports(int $patientId): array
    {
        $statement = $this->connection->prepare(
            "SELECT
                r.id_reservasi,
                r.tanggal_reservasi,
                r.keluhan,
                COALESCE(r.ahli_gizi, a.nama_ahli_gizi, 'Dietisien NCC') AS ahli_gizi,
                h.id_hasil,
                h.kesimpulan,
                h.file_lampiran,
                h.status_laporan,
                r.hasil_konsultasi
             FROM reservasi r
             LEFT JOIN hasil h
                ON h.id_reservasi = r.id_reservasi
               AND h.status_laporan = 'Terkirim'
             LEFT JOIN ahli_gizi a
                ON a.id_ahli_gizi = r.id_ahli_gizi
             WHERE r.id_pasien = ?
               AND (
                    h.id_hasil IS NOT NULL
                    OR (r.hasil_konsultasi IS NOT NULL AND r.hasil_konsultasi <> '')
               )
             ORDER BY r.tanggal_reservasi DESC, r.id_reservasi DESC"
        );
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }
}

(new PatientInboxPage($koneksi, new SessionManager()))->render();