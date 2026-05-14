<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;
use Ncc\Repositories\UserRepository;
use Ncc\Services\AuthService;

final class ProsesLoginController
{
    public function __construct(
        private AuthService $authService
    ) {
    }

    public function handle(array $request): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            Response::redirect('login.php');
        }

        $redirectTo = $this->authService->login(
            (string) ($request['email'] ?? ''),
            (string) ($request['password'] ?? '')
        );

        Response::redirect($redirectTo);
    }
}

try {
    $controller = new ProsesLoginController(
        new AuthService(new UserRepository($koneksi), new SessionManager())
    );
    $controller->handle($_POST);
} catch (Throwable $exception) {
    Response::alertAndRedirect($exception->getMessage(), 'login.php');
}
