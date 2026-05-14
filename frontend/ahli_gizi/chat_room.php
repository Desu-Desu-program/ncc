<?php
declare(strict_types=1);

/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : chat_room.php (SISI AHLI GIZI)
 * DESCRIPTION  : Ruang bagi Dietisien untuk membalas pesan pasien.
 * ==========================================================================================
 */

require_once '../bootstrap.php';

use Ncc\Repositories\NutritionistRepository;
use Ncc\Services\FileUploadService;
use Ncc\Services\NutritionistService;

include '../layouts/header_gizi.php';

$nutritionistService = new NutritionistService(
    new NutritionistRepository($koneksi),
    new FileUploadService(dirname(__DIR__) . '/assets/dokumen_hasil')
);

$id_aktif = isset($_GET['pasien']) ? (int) $_GET['pasien'] : 0;
$chatContacts = $nutritionistService->getChatContacts($id_gizi);
$activePatient = $nutritionistService->getActivePatient($id_aktif);
$chatMessages = $id_aktif > 0 ? $nutritionistService->getChatMessages($id_gizi, $id_aktif) : [];
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-secondary: #324b5c;        
        --chat-bg: #f0f2f5;
    }

    body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }

    /* Main Chat Container */
    .chat-wrapper {
        height: calc(100vh - 180px);
        background: white;
        border-radius: 24px;
        display: flex;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    /* Sidebar Styling */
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
        width: 50px; height: 50px; border-radius: 50%;
        background: var(--ncc-secondary); color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.2rem; flex-shrink: 0;
    }

    /* Main Chat Area */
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
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02); z-index: 5;
    }

    .chat-messages {
        flex: 1; padding: 30px; overflow-y: auto;
        display: flex; flex-direction: column; gap: 10px;
    }

    /* Bubbles */
    .msg {
        max-width: 70%; padding: 12px 18px;
        font-size: 0.95rem; line-height: 1.5; position: relative;
    }

    .msg-in {
        align-self: flex-start; background: white; color: #334155;
        border-radius: 0 18px 18px 18px; box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }

    /* Pesan keluar dari Ahli Gizi berwarna biru secondary agar beda */
    .msg-out {
        align-self: flex-end; background: var(--ncc-secondary); color: white;
        border-radius: 18px 18px 0 18px; box-shadow: 0 4px 12px rgba(50, 75, 92, 0.2);
    }

    .msg-time {
        font-size: 0.65rem; margin-top: 5px; display: block;
        opacity: 0.7; text-align: right;
    }

    /* Input Area */
    .chat-footer { padding: 20px 30px; background: white; border-top: 1px solid #e2e8f0; }

    .input-pill {
        background: #f0f2f5; border: none;
        padding: 12px 25px; border-radius: 30px; font-size: 0.95rem;
    }

    .btn-send {
        width: 48px; height: 48px; border-radius: 50%;
        background: var(--ncc-secondary); color: white; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; box-shadow: 0 4px 10px rgba(50, 75, 92, 0.3);
    }

    .btn-send:hover { transform: scale(1.1); background: var(--ncc-primary); }

    .empty-chat {
        height: 100%; display: flex; flex-direction: column;
        align-items: center; justify-content: center; background: white;
        text-align: center; padding: 40px;
    }

    @media (max-width: 991px) {
        .chat-sidebar { width: 100px; }
        .sidebar-header, .contact-item .overflow-hidden { display: none; }
        .contact-item { justify-content: center; padding: 15px; }
    }
</style>

<div class="container-fluid mt-4 px-4">
    <div class="d-flex align-items-center mb-4">
        <a href="dashboard.php" class="btn btn-white shadow-sm rounded-circle me-3 border">
            <i class="bi bi-chevron-left"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-0">Ruang Pesan Pasien</h4>
            <p class="text-muted small mb-0">Kelola dan balas pertanyaan gizi dari pasien Anda.</p>
        </div>
    </div>

    <div class="chat-wrapper">
        <div class="chat-sidebar">
            <div class="sidebar-header">
                <h6 class="fw-bold text-secondary mb-0">KOTAK MASUK PASIEN</h6>
            </div>
            <div class="contact-list">
                <?php if(count($chatContacts) === 0): ?>
                    <div class="text-center p-4 text-muted small">Belum ada pasien yang mengirim pesan.</div>
                <?php endif; ?>
                
                <?php foreach($chatContacts as $k): ?>
                    <a href="?pasien=<?= $k['id_pasien'] ?>" class="contact-item <?= ($id_aktif == $k['id_pasien']) ? 'active' : '' ?>">
                        <div class="avatar-circle">
                            <?= strtoupper(substr($k['nama_lengkap'], 0, 1)) ?>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark text-truncate"><?= htmlspecialchars($k['nama_lengkap']) ?></div>
                            <small class="text-secondary fw-bold">Menunggu Balasan</small>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="chat-main">
            <?php if($id_aktif && $activePatient): ?>
                <div class="chat-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 1rem;">
                            <?= strtoupper(substr($activePatient['nama_lengkap'], 0, 1)) ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($activePatient['nama_lengkap']) ?></h6>
                            <small class="text-muted" style="font-size: 0.7rem;">Pasien NCC</small>
                        </div>
                    </div>
                </div>

                <div class="chat-messages" id="chatBox">
                    <?php if(count($chatMessages) === 0): ?>
                        <div class="text-center my-4 opacity-50">
                            <p class="small">Belum ada percakapan.</p>
                        </div>
                    <?php endif;

                    foreach($chatMessages as $chat):
                        // Jika pengirim adalah ahli gizi, maka is_me bernilai true
                        $is_me = ($chat['role_pengirim'] == 'ahli_gizi');
                    ?>
                        <div class="msg <?= $is_me ? 'msg-out' : 'msg-in' ?>">
                            <?= nl2br(htmlspecialchars($chat['isi_pesan'])) ?>
                            <span class="msg-time"><?= date('H:i', strtotime($chat['waktu_kirim'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="chat-footer">
                    <form action="../kirim_pesan.php" method="POST" class="d-flex gap-3 align-items-center">
                        <input type="hidden" name="id_penerima" value="<?= $id_aktif ?>">
                        <input type="hidden" name="role_pengirim" value="ahli_gizi">
                        <input type="hidden" name="kembali_ke" value="ahli_gizi/chat_room.php?pasien=<?= $id_aktif ?>">
                        
                        <input type="text" name="isi_pesan" class="form-control input-pill shadow-none" placeholder="Tulis balasan untuk pasien..." required autocomplete="off">
                        <button type="submit" class="btn-send">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <div class="empty-chat">
                    <div class="bg-secondary bg-opacity-10 p-5 rounded-circle mb-4">
                        <i class="bi bi-inbox-fill text-secondary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Kotak Masuk</h4>
                    <p class="text-muted mx-auto" style="max-width: 400px;">
                        Pilih nama pasien di sebelah kiri untuk membaca dan membalas keluhan atau pertanyaan mereka.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Auto Scroll ke pesan terbaru (bawah)
    const chatBox = document.getElementById("chatBox");
    if(chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>

<?php include '../layouts/footer_gizi.php'; ?>
