<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;
use Ncc\Services\MessageService;

final class ProsesKirimPesanController
{
    public function __construct(private MessageService $messageService)
    {
    }

    public function handle(array $request): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            Response::redirect('index.php');
        }

        $returnUrl = $this->sanitizeReturnUrl((string) ($request['kembali_ke'] ?? 'index.php'));
        $receiverId = (int) ($request['id_ahli_gizi'] ?? $request['id_pasien'] ?? $request['id_penerima'] ?? 0);

        try {
            $this->messageService->send((string) ($request['isi_pesan'] ?? ''), $receiverId);
        } catch (Throwable $exception) {
            Response::alertAndRedirect($exception->getMessage(), $returnUrl);
        }

        Response::redirect($returnUrl);
    }

    private function sanitizeReturnUrl(string $returnUrl): string
    {
        $returnUrl = trim($returnUrl);
        $returnUrl = $returnUrl !== '' ? $returnUrl : 'index.php';

        if (preg_match('/^(https?:)?\/\//i', $returnUrl)) {
            return 'index.php';
        }

        return $returnUrl;
    }
}

$controller = new ProsesKirimPesanController(new MessageService($koneksi, new SessionManager()));
$controller->handle($_POST);
