<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Repositories\AdminRepository;
use Ncc\Services\AdminService;

include '../layouts/header_admin.php';

$adminService = new AdminService(new AdminRepository($koneksi));
$adminId = (int) ($_SESSION['id_admin'] ?? 0);

try {
    // Aksi ACC Pembayaran Chat
    if (isset($_GET['aksi']) && $_GET['aksi'] === 'acc_chat') {
        $adminService->approveChatPayment((int) ($_GET['id'] ?? 0), $adminId);
        echo "<script>alert('Pembayaran chat berhasil diverifikasi. Akses chat pasien kini aktif.'); window.location.href='validasi_chat.php';</script>";
        exit();
    }

    // Aksi Tolak Pembayaran Chat
    if (isset($_POST['proses_tolak_chat'])) {
        $adminService->rejectChatPayment(
            (int) ($_POST['id_reservasi'] ?? 0),
            $adminId,
            (string) ($_POST['alasan_tolak_chat'] ?? '')
        );
        echo "<script>alert('Pembayaran chat ditolak. Pasien dapat mengunggah bukti baru.'); window.location.href='validasi_chat.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='validasi_chat.php';</script>";
    exit();
}

$reservationData = $adminService->getReservationManagementData();
// Kita hanya mengambil array yang relevan untuk halaman chat
$pendingChatPayments = $reservationData['pending_chat'];
$chatPaymentHistory = $reservationData['chat_history'];
?>

<div class="container-fluid p-0">
    
    <!-- HEADER TITLE & DESKRIPSI -->
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Validasi Chat Berbayar</h3>
        <p class="text-secondary">Halaman ini digunakan untuk memverifikasi bukti pembayaran pasien untuk layanan konsultasi chat, serta meninjau riwayat persetujuan atau penolakan pembayaran.</p>
    </div>

    <!-- TABEL MENUNGGU VERIFIKASI CHAT -->
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-credit-card-2-front me-2 text-success"></i>Verifikasi Pembayaran Chat</h5>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">PASIEN</th>
                            <th class="py-3 text-muted small fw-bold">LAYANAN</th>
                            <th class="py-3 text-muted small fw-bold">BUKTI BAYAR</th>
                            <th class="pe-4 py-3 text-muted small fw-bold text-center">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($pendingChatPayments) === 0): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada bukti pembayaran chat yang menunggu verifikasi.</td></tr>
                        <?php else: ?>
                            <?php foreach($pendingChatPayments as $row): ?>
                            <?php $buktiUrl = '../assets/uploads/chat_payments/' . rawurlencode((string) $row['bukti_pembayaran']); ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap']); ?></div>
                                    <div class="small text-muted">Dietisien: <?= htmlspecialchars($row['nama_ahli_gizi']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Chat Berbayar</div>
                                    <div class="small text-muted">QRIS • Rp<?= number_format((int) ($row['harga_layanan'] ?? 25000), 0, ',', '.'); ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars((string) ($row['nomor_tujuan_pembayaran'] ?? 'DANA: 0882003706964')); ?></div>
                                </td>
                                <td>
                                    <?php if(!empty($row['bukti_pembayaran'])): ?>
                                        <a href="<?= $buktiUrl; ?>" target="_blank" class="btn btn-light btn-sm border rounded-pill px-3">
                                            <i class="bi bi-paperclip me-1"></i> Lihat Bukti
                                        </a>
                                        <div class="small text-muted mt-2"><?= date('d/m/Y H:i', strtotime((string) $row['tanggal_pembayaran'])); ?></div>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum ada file</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-center">
                                    <a href="?aksi=acc_chat&id=<?= $row['id_reservasi']; ?>" class="btn btn-success btn-sm rounded-pill px-3 fw-bold" onclick="return confirm('Aktifkan chat pasien ini?')">Verifikasi</a>
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTolakChat<?= $row['id_reservasi']; ?>">Tolak</button>
                                </td>
                            </tr>

                            <!-- MODAL TOLAK CHAT -->
                            <div class="modal fade" id="modalTolakChat<?= $row['id_reservasi']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <form action="" method="POST">
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="fw-bold mb-0 text-danger">Tolak Bukti Pembayaran Chat</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id_reservasi" value="<?= $row['id_reservasi']; ?>">
                                                <textarea name="alasan_tolak_chat" class="form-control rounded-3" rows="4" placeholder="Tulis alasan penolakan bukti pembayaran..." required></textarea>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" name="proses_tolak_chat" class="btn btn-danger w-100 rounded-pill fw-bold">Tolak Pembayaran</button>
                                            </div>
                                        </form>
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

    <!-- TABEL RIWAYAT CHAT -->
    <div class="mt-5">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-left-dots me-2 text-primary"></i>Riwayat Verifikasi Chat Berbayar</h5>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">PASIEN</th>
                        <th class="py-3 text-muted small fw-bold">STATUS</th>
                        <th class="pe-4 py-3 text-muted small fw-bold">CATATAN ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($chatPaymentHistory) === 0): ?>
                        <tr><td colspan="3" class="text-center py-4 text-muted small">Belum ada riwayat pembayaran chat.</td></tr>
                    <?php else: ?>
                        <?php foreach($chatPaymentHistory as $his): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold small text-dark"><?= htmlspecialchars($his['nama_lengkap']); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($his['nama_ahli_gizi']); ?> • <?= date('d/m/Y', strtotime((string) $his['tanggal_reservasi'])); ?></div>
                            </td>
                            <td>
                                <?php if($his['status'] === 'Chat Aktif'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 small text-muted italic">
                                <?= ($his['status'] === 'Pembayaran Ditolak') ? 'Alasan: ' . htmlspecialchars((string) $his['alasan_tolak']) : 'Pembayaran valid dan chat telah dibuka.'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include '../layouts/footer_admin.php'; ?>