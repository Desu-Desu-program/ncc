<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Repositories\UserRepository;
use Ncc\Services\PasswordResetService;

final class ProsesKirimOtpController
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

        $otp = $this->passwordResetService->requestOtp((string) ($request['email'] ?? ''));
        $message = "SIMULASI KOTAK MASUK EMAIL:\n\nKode OTP Anda adalah: {$otp}\n\nJangan berikan kode ini kepada siapa pun!";

        Response::alertAndRedirect($message, 'input_otp.php');
    }
}

try {
    $controller = new ProsesKirimOtpController(new PasswordResetService(new UserRepository($koneksi)));
    $controller->handle($_POST);
} catch (Throwable $exception) {
    Response::alertAndBack($exception->getMessage());
}
