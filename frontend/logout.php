<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class ProsesLogoutController
{
    public function __construct(private SessionManager $sessionManager)
    {
    }

    public function handle(): void
    {
        $this->sessionManager->logout();
        Response::redirect('index.php');
    }
}

$controller = new ProsesLogoutController(new SessionManager());
$controller->handle();
