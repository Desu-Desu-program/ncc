<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\SessionManager;
use Ncc\Services\MessageService;

final class PatientChatApiController
{
    public function __construct(
        private MessageService $messageService,
        private SessionManager $sessionManager
    ) {
    }

    public function handle(): void
    {
        header('Content-Type: text/html; charset=utf-8');

        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            http_response_code(401);
            echo "<div class='text-danger small'>Sesi Anda telah berakhir. Silakan login ulang.</div>";
            return;
        }

        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $nutritionistId = (int) ($_GET['gizi'] ?? $_POST['gizi'] ?? 0);
        $action = trim((string) ($_GET['action'] ?? $_POST['action'] ?? 'ambil'));

        if ($nutritionistId <= 0) {
            http_response_code(400);
            echo "<div class='text-danger small'>Ahli gizi belum dipilih.</div>";
            return;
        }

        try {
            if ($action === 'kirim') {
                $message = trim((string) ($_POST['pesan'] ?? ''));
                $this->messageService->send($message, $nutritionistId);
            }

            echo $this->renderMessages($patientId, $nutritionistId);
        } catch (Throwable $throwable) {
            http_response_code(422);
            echo "<div class='text-danger small'>" . htmlspecialchars($throwable->getMessage()) . "</div>";
        }
    }

    private function renderMessages(int $patientId, int $nutritionistId): string
    {
        if (!$this->messageService->canAccessChat($patientId, $nutritionistId)) {
            return "<div class='text-muted small'>Chat masih terkunci. Silakan selesaikan pembayaran dan verifikasi admin.</div>";
        }

        $messages = $this->messageService->getConversation($patientId, $nutritionistId);
        if ($messages === []) {
            return "<div class='text-muted small'>Belum ada percakapan. Kirim pesan pertama Anda untuk memulai konsultasi.</div>";
        }

        $html = '';
        foreach ($messages as $message) {
            $isPatient = ($message['pengirim'] ?? '') === 'pasien';
            $messageClass = $isPatient ? 'msg-out' : 'msg-in';
            $time = date('H:i', strtotime((string) $message['waktu_kirim']));
            $html .= '<div class="msg ' . $messageClass . '">';
            $html .= nl2br(htmlspecialchars((string) ($message['isi_pesan'] ?? '')));
            $html .= '<span class="msg-time">' . htmlspecialchars($time) . '</span>';
            $html .= '</div>';
        }

        return $html;
    }
}

$sessionManager = new SessionManager();
$messageService = new MessageService(
    $koneksi,
    $sessionManager,
    new \Ncc\Services\FileUploadService(dirname(__DIR__) . '/assets/uploads/chat_payments')
);

(new PatientChatApiController($messageService, $sessionManager))->handle();
