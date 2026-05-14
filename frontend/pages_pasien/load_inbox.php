<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\SessionManager;

final class PatientInboxLoader
{
    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function render(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            echo "<div class='alert alert-danger'>Sesi telah habis. Silakan login ulang.</div>";
            return;
        }

        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $reports = $this->getReports($patientId);

        if ($reports === []) {
            ?>
            <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
                <i class="bi bi-inbox text-muted opacity-25" style="font-size: 5rem;"></i>
                <h5 class="fw-bold text-dark mt-3">Kotak Masuk Kosong</h5>
                <p class="text-muted">Hasil konsultasi medis Anda belum tersedia.</p>
            </div>
            <?php
            return;
        }

        ?>
        <div class="email-container shadow-sm">
            <div class="accordion accordion-flush" id="inboxAccordion">
                <?php foreach ($reports as $report): ?>
                    <?php
                    $headingId = 'heading' . (int) $report['id_hasil'];
                    $collapseId = 'collapse' . (int) $report['id_hasil'];
                    ?>
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="<?= $headingId; ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId; ?>" aria-expanded="false" aria-controls="<?= $collapseId; ?>">
                                <div class="d-flex w-100 align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                            <i class="bi bi-person-fill fs-4"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 overflow-hidden pe-3">
                                        <div class="email-subject">Ahli Gizi: <?= htmlspecialchars((string) $report['ahli_gizi']); ?></div>
                                        <div class="email-preview text-muted d-none d-md-block">
                                            <span class="fw-medium text-dark me-1">Ringkasan:</span> <?= htmlspecialchars(mb_strimwidth((string) $report['kesimpulan'], 0, 120, '...')); ?>
                                        </div>
                                    </div>

                                    <div class="text-end ms-auto flex-shrink-0" style="min-width: 100px;">
                                        <div class="email-time mb-1"><?= htmlspecialchars(date('d M Y', strtotime((string) $report['tanggal_reservasi']))); ?></div>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill" style="font-size: 0.65rem;">Selesai</span>
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="<?= $collapseId; ?>" class="accordion-collapse collapse" aria-labelledby="<?= $headingId; ?>" data-bs-parent="#inboxAccordion">
                            <div class="accordion-body">
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <div class="mb-4">
                                            <span class="detail-label"><i class="bi bi-clipboard2-pulse me-1"></i> Hasil Konsultasi</span>
                                            <div class="detail-text bg-white p-3 rounded-3 border">
                                                <?= nl2br(htmlspecialchars((string) $report['kesimpulan'])); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="bg-white border rounded-3 p-4 text-center h-100 d-flex flex-column justify-content-center">
                                            <i class="bi bi-file-earmark-medical text-primary fs-1 mb-2"></i>
                                            <span class="detail-label text-dark">Status Laporan</span>
                                            <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars((string) $report['status_laporan']); ?></h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top text-end">
                                    <a href="cetak_hasil.php?id_hasil=<?= (int) $report['id_hasil']; ?>" target="_blank" class="btn btn-outline-primary fw-medium rounded-pill px-4 shadow-sm btn-sm">
                                        <i class="bi bi-printer me-1"></i> Cetak Dokumen PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }

    private function getReports(int $patientId): array
    {
        $statement = $this->connection->prepare(
            "SELECT h.id_hasil, h.kesimpulan, h.status_laporan, r.tanggal_reservasi, COALESCE(r.ahli_gizi, a.nama_ahli_gizi, 'Dietisien NCC') AS ahli_gizi
             FROM hasil h
             JOIN reservasi r ON h.id_reservasi = r.id_reservasi
             LEFT JOIN ahli_gizi a ON a.id_ahli_gizi = r.id_ahli_gizi
             WHERE r.id_pasien = ?
               AND h.status_laporan = 'Terkirim'
             ORDER BY h.tanggal_update DESC"
        );
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }
}

(new PatientInboxLoader($koneksi, new SessionManager()))->render();
