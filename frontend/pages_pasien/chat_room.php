<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : chat_room.php (SISI PASIEN - FOLDER PAGES_PASIEN)
 * DESCRIPTION  : Ruang konsultasi privat pasien dengan Dietisien dan verifikasi pembayaran.
 * ==========================================================================================
 */

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;
use Ncc\Services\FileUploadService;
use Ncc\Services\MessageService;

$sessionManager = new SessionManager();

if (!$sessionManager->isLoggedIn() || $sessionManager->getRole() !== 'pasien') {
    Response::redirect('../login.php');
}

$idPasien = (int) ($_SESSION['id_pasien'] ?? 0);
$namaPasien = (string) ($_SESSION['nama'] ?? 'Pasien');

$messageService = new MessageService(
    $koneksi,
    $sessionManager,
    new FileUploadService(dirname(__DIR__) . '/assets/uploads/chat_payments')
);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'upload_bukti_chat') {
    $nutritionistId = (int) ($_POST['id_ahli_gizi'] ?? 0);

    try {
        $messageService->submitPaymentProof($idPasien, $nutritionistId, $_FILES['bukti_pembayaran'] ?? []);
        Response::alertAndRedirect(
            'Bukti pembayaran berhasil diunggah. Status chat sekarang menunggu verifikasi admin.',
            'chat_room.php?gizi=' . $nutritionistId
        );
    } catch (Throwable $throwable) {
        Response::alertAndRedirect($throwable->getMessage(), 'chat_room.php?gizi=' . $nutritionistId);
    }
}

$activeNutritionistId = isset($_GET['gizi']) ? (int) $_GET['gizi'] : 0;
$nutritionists = $messageService->getNutritionists();
$activeNutritionist = $messageService->getNutritionist($activeNutritionistId);
$chatSession = $messageService->getChatSession($idPasien, $activeNutritionistId);
$chatIsActive = $messageService->canAccessChat($idPasien, $activeNutritionistId);
$chatMessages = $chatIsActive ? $messageService->getConversation($idPasien, $activeNutritionistId) : [];

$chatStatus = (string) ($chatSession['status'] ?? '');
$paymentStatus = (string) ($chatSession['status_pembayaran'] ?? '');
$rejectionReason = trim((string) ($chatSession['alasan_tolak'] ?? ''));
$priceLabel = 'Rp' . number_format($messageService->getChatPrice(), 0, ',', '.');
$paymentMethod = $messageService->getPaymentMethod();
$paymentDestination = $messageService->getPaymentDestination();
$qrisImageUrl = '../assets/img/qris-chat.jpeg';

include '../layouts/header.php';
?>

<style>
    :root {
        --ncc-primary: #447f98;
        --ncc-secondary: #324b5c;
        --chat-bg: #f0f2f5;
        --chat-warning: #f59e0b;
        --chat-danger: #dc2626;
        --chat-success: #16a34a;
    }

    body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }

    .chat-wrapper {
        min-height: calc(100vh - 180px);
        background: white;
        border-radius: 24px;
        display: flex;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    .chat-sidebar {
        width: 350px;
        background: white;
        border-right: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 25px;
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
    }

    .contact-list {
        flex: 1;
        overflow-y: auto;
    }

    .contact-item {
        padding: 18px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f8fafc;
    }

    .contact-item:hover { background: #f8fafc; }

    .contact-item.active {
        background: rgba(68, 127, 152, 0.08);
        border-left: 5px solid var(--ncc-primary);
    }

    .avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--ncc-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(68,127,152,0.2);
    }

    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: var(--chat-bg);
        background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
    }

    .chat-header {
        padding: 15px 30px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        z-index: 5;
    }

    .chat-messages {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .msg {
        max-width: 70%;
        padding: 12px 18px;
        font-size: 0.95rem;
        line-height: 1.5;
        position: relative;
    }

    .msg-in {
        align-self: flex-start;
        background: white;
        color: #334155;
        border-radius: 0 18px 18px 18px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }

    .msg-out {
        align-self: flex-end;
        background: var(--ncc-primary);
        color: white;
        border-radius: 18px 18px 0 18px;
        box-shadow: 0 4px 12px rgba(68,127,152,0.2);
    }

    .msg-time {
        font-size: 0.65rem;
        margin-top: 5px;
        display: block;
        opacity: 0.7;
        text-align: right;
    }

    .chat-footer {
        padding: 20px 30px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }

    .input-pill {
        background: #f0f2f5;
        border: none;
        padding: 12px 25px;
        border-radius: 30px;
        font-size: 0.95rem;
    }

    .btn-send {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--ncc-primary);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(68,127,152,0.3);
    }

    .btn-send:hover { transform: scale(1.05); background: var(--ncc-secondary); }

    .empty-chat,
    .locked-chat {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: white;
        text-align: center;
        padding: 40px;
    }

    .locked-card {
        width: min(760px, 100%);
        background: linear-gradient(180deg, #ffffff 0%, #f7fbfd 100%);
        border: 1px solid #dbe9ef;
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 24px 48px rgba(68,127,152,0.1);
        text-align: left;
    }

    .locked-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .pill-warning { background: rgba(245, 158, 11, 0.12); color: #b45309; }
    .pill-danger { background: rgba(220, 38, 38, 0.12); color: var(--chat-danger); }
    .pill-info { background: rgba(68, 127, 152, 0.12); color: var(--ncc-primary); }
    .pill-success { background: rgba(22, 163, 74, 0.12); color: var(--chat-success); }

    .payment-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin: 24px 0;
    }

    .payment-box {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 20px;
    }

    .payment-box small {
        display: block;
        color: #64748b;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .payment-box strong {
        color: #0f172a;
        font-size: 1.05rem;
    }

    .qris-panel {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfc 100%);
        border: 1px solid #d6e6ed;
        border-radius: 24px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .qris-frame {
        background: white;
        border-radius: 24px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 18px 36px rgba(68,127,152,0.08);
        max-width: 320px;
        margin: 18px auto 0;
    }

    .qris-frame img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 18px;
    }

    .locked-list {
        margin: 0;
        padding-left: 18px;
        color: #475569;
        line-height: 1.8;
    }

    .upload-card {
        background: #fff;
        border: 1px dashed #bfd8e3;
        border-radius: 20px;
        padding: 22px;
        margin-top: 22px;
    }

    .status-copy {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px;
        color: #475569;
        line-height: 1.75;
    }

    @media (max-width: 991px) {
        .chat-wrapper { flex-direction: column; }
        .chat-sidebar { width: 100%; }
        .payment-grid { grid-template-columns: 1fr; }
        .chat-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="container mt-4">
    <div class="d-flex align-items-center mb-4">
        <a href="beranda.php" class="btn btn-white shadow-sm rounded-circle me-3 border">
            <i class="bi bi-chevron-left"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-0">Ruang Konsultasi</h4>
            <p class="text-muted small mb-0">Layanan chat privat berbayar bersama Ahli Gizi NCC</p>
        </div>
    </div>

    <div class="chat-wrapper">
        <div class="chat-sidebar">
            <div class="sidebar-header">
                <h6 class="fw-bold text-secondary mb-0">DIETISIEN</h6>
            </div>
            <div class="contact-list">
                <?php foreach ($nutritionists as $nutritionist): ?>
                    <a href="?gizi=<?= (int) $nutritionist['id_ahli_gizi']; ?>" class="contact-item <?= ($activeNutritionistId === (int) $nutritionist['id_ahli_gizi']) ? 'active' : ''; ?>">
                        <div class="avatar-circle">
                            <?= strtoupper(substr((string) $nutritionist['nama_ahli_gizi'], 0, 1)); ?>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark text-truncate"><?= htmlspecialchars((string) $nutritionist['nama_ahli_gizi']); ?></div>
                            <small class="text-muted">Chat privat <?= $priceLabel; ?> per sesi</small>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="chat-main">
            <?php if ($activeNutritionistId <= 0): ?>
                <div class="empty-chat">
                    <div class="bg-primary bg-opacity-10 p-5 rounded-circle mb-4">
                        <i class="bi bi-chat-dots-fill text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Halo, <?= htmlspecialchars(explode(' ', $namaPasien)[0]); ?>!</h4>
                    <p class="text-muted mx-auto" style="max-width: 420px;">
                        Pilih salah satu Dietisien di sisi kiri untuk membuka detail layanan chat berbayar dan memulai sesi konsultasi privat.
                    </p>
                </div>
            <?php elseif ($activeNutritionist === null): ?>
                <div class="locked-chat">
                    <div class="locked-card">
                        <span class="locked-pill pill-danger"><i class="bi bi-exclamation-triangle-fill"></i> Data ahli gizi tidak ditemukan</span>
                        <p class="mb-0 text-muted">Silakan kembali dan pilih ahli gizi lain yang tersedia.</p>
                    </div>
                </div>
            <?php elseif ($chatIsActive): ?>
                <div class="chat-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 1rem;">
                            <?= strtoupper(substr((string) $activeNutritionist['nama_ahli_gizi'], 0, 1)); ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars((string) $activeNutritionist['nama_ahli_gizi']); ?></h6>
                            <small class="text-success fw-bold">Chat aktif | Pembayaran terverifikasi</small>
                        </div>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Akses Terbuka</span>
                </div>

                <div class="chat-messages" id="chatBox">
                    <?php if ($chatMessages === []): ?>
                        <div class="text-center my-4 opacity-50">
                            <p class="small">Sesi chat sudah aktif. Kirim pesan pertama Anda untuk memulai konsultasi.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($chatMessages as $chat): ?>
                        <?php $isMe = ($chat['pengirim'] ?? '') === 'pasien'; ?>
                        <div class="msg <?= $isMe ? 'msg-out' : 'msg-in'; ?>">
                            <?= nl2br(htmlspecialchars((string) ($chat['isi_pesan'] ?? ''))); ?>
                            <span class="msg-time"><?= date('H:i', strtotime((string) $chat['waktu_kirim'])); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="chat-footer">
                    <form action="../kirim_pesan.php" method="POST" class="d-flex gap-3 align-items-center">
                        <input type="hidden" name="id_ahli_gizi" value="<?= $activeNutritionistId; ?>">
                        <input type="hidden" name="kembali_ke" value="pages_pasien/chat_room.php?gizi=<?= $activeNutritionistId; ?>">
                        <input type="text" name="isi_pesan" class="form-control input-pill shadow-none" placeholder="Tulis pesan untuk Dietisien..." required autocomplete="off">
                        <button type="submit" class="btn-send">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="locked-chat">
                    <div class="locked-card">
                        <?php if ($chatStatus === 'Menunggu Verifikasi Pembayaran' || $paymentStatus === 'Menunggu Verifikasi'): ?>
                            <span class="locked-pill pill-warning"><i class="bi bi-hourglass-split"></i> Menunggu verifikasi admin</span>
                        <?php elseif ($chatStatus === 'Pembayaran Ditolak' || $paymentStatus === 'Ditolak'): ?>
                            <span class="locked-pill pill-danger"><i class="bi bi-x-circle-fill"></i> Bukti pembayaran ditolak</span>
                        <?php else: ?>
                            <span class="locked-pill pill-info"><i class="bi bi-lock-fill"></i> Chat masih terkunci</span>
                        <?php endif; ?>

                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                            <div>
                                <h4 class="fw-bold text-dark mb-2">Aktifkan chat dengan <?= htmlspecialchars((string) $activeNutritionist['nama_ahli_gizi']); ?></h4>
                                <p class="text-muted mb-0" style="max-width: 560px;">
                                    Akses chat dibuka setelah pembayaran diverifikasi. Upload bukti pembayaran yang valid untuk mengaktifkan sesi konsultasi privat ini.
                                </p>
                            </div>
                            <span class="locked-pill pill-success mb-0"><i class="bi bi-cash-coin"></i> <?= $priceLabel; ?> / sesi</span>
                        </div>

                        <div class="payment-grid">
                            <div class="payment-box">
                                <small>Metode Pembayaran</small>
                                <strong><?= htmlspecialchars($paymentMethod); ?></strong>
                            </div>
                            <div class="payment-box">
                                <small>Tujuan Pembayaran</small>
                                <strong><?= htmlspecialchars($paymentDestination); ?></strong>
                            </div>
                        </div>

                        <div class="qris-panel text-center">
                            <span class="locked-pill pill-info mb-2"><i class="bi bi-qr-code-scan"></i> Scan QRIS untuk pembayaran</span>
                            <p class="text-muted small mb-0">
                                Gunakan aplikasi e-wallet atau mobile banking Anda, lalu upload bukti pembayarannya setelah transaksi berhasil.
                            </p>
                            <div class="qris-frame">
                                <img src="<?= htmlspecialchars($qrisImageUrl); ?>" alt="QRIS pembayaran chat NCC">
                            </div>
                            <a href="<?= htmlspecialchars($qrisImageUrl); ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 mt-3 fw-bold">
                                <i class="bi bi-arrows-fullscreen me-2"></i> Lihat QRIS Lebih Besar
                            </a>
                        </div>

                        <div class="status-copy">
                            <strong class="d-block text-dark mb-2">Alur layanan</strong>
                            <ol class="mb-0 ps-3">
                                <li>Pilih Dietisien lalu lakukan pembayaran QRIS sesuai nominal.</li>
                                <li>Upload bukti pembayaran dengan format JPG, JPEG, PNG, atau PDF.</li>
                                <li>Status berubah menjadi menunggu verifikasi admin.</li>
                                <li>Setelah valid, chat otomatis terbuka dan bisa digunakan dua arah.</li>
                            </ol>
                        </div>

                        <?php if ($rejectionReason !== ''): ?>
                            <div class="alert alert-danger border-0 rounded-4 mt-4 mb-0">
                                <strong>Catatan admin:</strong> <?= nl2br(htmlspecialchars($rejectionReason)); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($chatStatus === 'Menunggu Verifikasi Pembayaran' || $paymentStatus === 'Menunggu Verifikasi'): ?>
                            <div class="alert alert-warning border-0 rounded-4 mt-4 mb-0">
                                Bukti pembayaran terakhir sudah kami terima. Jika diperlukan, Anda tetap bisa mengunggah ulang file yang lebih jelas.
                            </div>
                        <?php endif; ?>

                        <div class="upload-card">
                            <h6 class="fw-bold text-dark mb-2">Upload Bukti Pembayaran</h6>
                            <p class="text-muted small mb-3">Ukuran maksimal 2 MB. File akan disimpan aman di server dan dicek admin sebelum chat dibuka.</p>

                            <form action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="aksi" value="upload_bukti_chat">
                                <input type="hidden" name="id_ahli_gizi" value="<?= $activeNutritionistId; ?>">
                                <div class="mb-3">
                                    <input type="file" name="bukti_pembayaran" class="form-control rounded-4" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload & Ajukan Verifikasi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>

<?php include '../layouts/footer.php'; ?>
