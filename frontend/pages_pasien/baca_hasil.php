<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class PatientReportReaderPage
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
        $reportId = (int) ($_GET['id_hasil'] ?? $_GET['id'] ?? 0);
        $report = $this->getReport($patientId, $reportId);

        if ($report === null) {
            Response::alertAndRedirect('Dokumen tidak ditemukan.', 'inbox_konsultasi.php');
        }

        $attachment = (string) ($report['file_lampiran'] ?? '');
        $attachmentExt = strtolower((string) pathinfo($attachment, PATHINFO_EXTENSION));
        $isImageAttachment = in_array($attachmentExt, ['jpg', 'jpeg', 'png', 'gif'], true);
        $attachmentUrl = $attachment !== '' ? '../assets/dokumen_hasil/' . rawurlencode($attachment) : '';

        include '../layouts/header.php';
        ?>
        <style>
            body { background-color: #f1f5f9; }
            .top-nav-doc {
                background-color: var(--slate-blue);
                border-bottom: 2px solid rgba(255, 255, 255, 0.1);
                padding: 15px 0;
                position: sticky;
                top: 0;
                z-index: 100;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            .top-nav-doc a { color: #ffffff !important; transition: 0.3s; }
            .top-nav-doc a:hover { color: var(--turquoise) !important; }
            .paper-document {
                background-color: #ffffff;
                max-width: 800px;
                margin: 40px auto;
                padding: 50px 60px;
                border-radius: 8px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.05);
                border: 1px solid #e2e8f0;
                position: relative;
            }
            .paper-document::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 8px;
                background: linear-gradient(90deg, var(--turquoise), var(--slate-blue));
                border-top-left-radius: 8px;
                border-top-right-radius: 8px;
            }
            .doc-kop { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px double #cbd5e1; padding-bottom: 20px; margin-bottom: 30px; }
            .doc-kop-logo { display: flex; align-items: center; gap: 15px; }
            .doc-kop-logo i { font-size: 3rem; color: var(--turquoise); }
            .doc-kop-text h2 { font-size: 1.4rem; font-weight: 800; color: var(--slate-blue); margin: 0; letter-spacing: -0.5px; }
            .doc-kop-text p { font-size: 0.85rem; color: #64748b; margin: 0; }
            .doc-kop-right { text-align: right; font-size: 0.85rem; color: #64748b; }
            .doc-meta-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
            .meta-row { display: flex; flex-direction: column; }
            .meta-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #94a3b8; margin-bottom: 3px; }
            .meta-value { font-size: 0.95rem; font-weight: 600; color: #1e293b; }
            .doc-body-title { font-size: 1.3rem; font-weight: 800; color: #1e293b; margin-bottom: 20px; line-height: 1.4; text-align: center; }
            .doc-body-text { font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 40px; text-align: justify; }
            .doc-body-text p { margin-bottom: 15px; }
            .doc-attachment-area { margin-top: 30px; border-top: 1px dashed #cbd5e1; padding-top: 30px; }
            .attachment-title { font-size: 1rem; font-weight: 700; color: var(--slate-blue); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
            .attachment-img { width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
            .doc-sign { margin-top: 50px; text-align: right; float: right; width: 250px; }
            .doc-sign p { margin-bottom: 5px; color: #475569; font-size: 0.95rem; }
            .sign-space { height: 80px; }
            .sign-name { font-weight: 800; color: #1e293b; text-decoration: underline; }
            .btn-action-float { position: fixed; bottom: 40px; right: 40px; z-index: 99; display: flex; gap: 15px; }
            .btn-print { background: var(--slate-blue); color: white; border: none; padding: 15px 25px; border-radius: 50px; font-weight: 700; box-shadow: 0 10px 20px rgba(50, 75, 92, 0.3); transition: 0.3s; cursor: pointer; display: flex; align-items: center; gap: 8px; }
            .btn-print:hover { background: var(--turquoise); transform: translateY(-3px); }
            @media (max-width: 768px) {
                .paper-document { margin: 20px 15px; padding: 30px 20px; }
                .doc-kop { flex-direction: column; text-align: center; gap: 15px; }
                .doc-kop-right { text-align: center; }
                .doc-meta-info { grid-template-columns: 1fr; }
                .doc-sign { float: none; width: 100%; text-align: left; margin-top: 40px; }
                .btn-action-float { bottom: 20px; right: 20px; }
            }
            @media print {
                body { background: white; margin: 0; padding: 0; }
                .top-nav-doc, .btn-action-float, footer, .navbar-ncc, .top-info-bar { display: none !important; }
                .paper-document { box-shadow: none; border: none; margin: 0; padding: 0; max-width: 100%; }
                .paper-document::before { display: none; }
            }
        </style>

        <div class="top-nav-doc">
            <div class="container d-flex justify-content-between align-items-center">
                <a href="inbox_konsultasi.php" class="text-decoration-none fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left-circle fs-4"></i> Kembali ke Inbox
                </a>
                <span class="badge bg-ice-blue text-turquoise border border-glacier px-3 py-2 rounded-pill shadow">Dokumen Resmi</span>
            </div>
        </div>

        <div class="container pb-5">
            <div class="paper-document">
                <div class="doc-kop">
                    <div class="doc-kop-logo">
                        <i class="bi bi-heart-pulse-fill"></i>
                        <div class="doc-kop-text">
                            <h2>Nutrition Care Center</h2>
                            <p>Politeknik Negeri Jember (NCC Polije)</p>
                        </div>
                    </div>
                    <div class="doc-kop-right">
                        <p class="mb-1"><i class="bi bi-geo-alt-fill"></i> Jl. Mastrip, Sumbersari, Jember</p>
                        <p class="mb-0"><i class="bi bi-telephone-fill"></i> +62 812-3456-7890</p>
                    </div>
                </div>

                <div class="doc-meta-info">
                    <div class="meta-row">
                        <span class="meta-label">Nama Pasien / ID</span>
                        <span class="meta-value"><?= htmlspecialchars((string) $report['nama_lengkap']); ?> (#<?= str_pad((string) $report['id_pasien'], 4, '0', STR_PAD_LEFT); ?>)</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Ahli Gizi Bertugas</span>
                        <span class="meta-value"><?= htmlspecialchars((string) $report['nama_ahli_gizi']); ?></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Tanggal Terbit</span>
                        <span class="meta-value"><?= htmlspecialchars(date('d F Y', strtotime((string) $report['tanggal_update']))); ?></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Kategori Dokumen</span>
                        <span class="meta-value text-turquoise"><i class="bi bi-tag-fill me-1"></i> Hasil Konsultasi Gizi</span>
                    </div>
                </div>

                <h3 class="doc-body-title">RINGKASAN HASIL KONSULTASI & REKOMENDASI GIZI</h3>

                <div class="doc-body-text">
                    <p><strong>Keluhan Awal:</strong></p>
                    <p><?= nl2br(htmlspecialchars((string) $report['keluhan'])); ?></p>
                    <p><strong>Kesimpulan Dietisien:</strong></p>
                    <p><?= nl2br(htmlspecialchars((string) $report['kesimpulan'])); ?></p>
                </div>

                <?php if ($attachment !== '' && $isImageAttachment): ?>
                    <div class="doc-attachment-area">
                        <div class="attachment-title">
                            <i class="bi bi-paperclip fs-5"></i> Lampiran Visual / Dokumen
                        </div>
                        <img src="<?= htmlspecialchars($attachmentUrl); ?>" alt="Lampiran Hasil Gizi" class="attachment-img shadow">
                    </div>
                <?php elseif ($attachment !== ''): ?>
                    <div class="doc-attachment-area">
                        <div class="attachment-title">
                            <i class="bi bi-paperclip fs-5"></i> Lampiran Dokumen
                        </div>
                        <a href="<?= htmlspecialchars($attachmentUrl); ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-file-earmark-arrow-down me-2"></i>Buka Lampiran
                        </a>
                    </div>
                <?php endif; ?>

                <div class="doc-sign">
                    <p>Jember, <?= htmlspecialchars(date('d F Y', strtotime((string) $report['tanggal_update']))); ?></p>
                    <p>Ahli Gizi Penanggung Jawab,</p>
                    <div class="sign-space"></div>
                    <p class="sign-name"><?= htmlspecialchars((string) $report['nama_ahli_gizi']); ?></p>
                </div>

                <div class="clearfix"></div>
            </div>
        </div>

        <div class="btn-action-float">
            <button onclick="window.print()" class="btn-print" title="Cetak atau Simpan sebagai PDF">
                <i class="bi bi-printer-fill fs-5"></i> <span class="d-none d-md-inline">Cetak Dokumen</span>
            </button>
        </div>
        <?php
        include '../layouts/footer.php';
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::redirect('../index.php?pesan=belum_login');
        }
    }

    private function getReport(int $patientId, int $reportId): ?array
    {
        if ($reportId <= 0) {
            return null;
        }

        $statement = $this->connection->prepare(
            "SELECT h.id_hasil, h.kesimpulan, h.file_lampiran, h.tanggal_update,
                    r.id_reservasi, r.id_pasien, r.keluhan, r.tanggal_reservasi,
                    p.nama_lengkap, a.nama_ahli_gizi
             FROM hasil h
             JOIN reservasi r ON r.id_reservasi = h.id_reservasi
             JOIN pasien p ON p.id_pasien = r.id_pasien
             LEFT JOIN ahli_gizi a ON a.id_ahli_gizi = h.id_ahli_gizi
             WHERE h.id_hasil = ?
               AND r.id_pasien = ?
             LIMIT 1"
        );
        $statement->bind_param('ii', $reportId, $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }
}

(new PatientReportReaderPage($koneksi, new SessionManager()))->render();
