<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Repositories\UserRepository;
use Ncc\Services\PasswordResetService;

final class ProsesResetSandiController
{
    public function __construct(
        private PasswordResetService $passwordResetService
    ) {
    }

    public function handle(array $request): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            Response::redirect('lupa_sandi.php');
        }

        $this->passwordResetService->resetPassword(
            (string) ($_SESSION['email_reset'] ?? ''),
            (string) ($request['otp'] ?? ''),
            (string) ($request['pass_baru'] ?? '')
        );

        Response::alertAndRedirect('Kata sandi berhasil diubah. Silakan login dengan kata sandi baru Anda.', 'login.php');
    }
}

try {
    $controller = new ProsesResetSandiController(new PasswordResetService(new UserRepository($koneksi)));
    $controller->handle($_POST);
} catch (Throwable $exception) {
    Response::alertAndBack($exception->getMessage());
}
