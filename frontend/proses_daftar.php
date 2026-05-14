<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Repositories\UserRepository;
use Ncc\Services\RegistrationService;

final class ProsesDaftarController
{
    public function __construct(
        private RegistrationService $registrationService
    ) {
    }

    public function handle(array $request): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            Response::redirect('login.php');
        }

        $namaLengkap = $this->registrationService->registerPatient($request);
        Response::alertAndRedirect('Pendaftaran berhasil. Halo ' . $namaLengkap . ', silakan login.', 'login.php');
    }
}

try {
    $controller = new ProsesDaftarController(new RegistrationService(new UserRepository($koneksi)));
    $controller->handle($_POST);
} catch (Throwable $exception) {
    Response::alertAndBack($exception->getMessage());
}
