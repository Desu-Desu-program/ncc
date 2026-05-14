<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class HalamanIndex
{
    public function __construct(private SessionManager $sessionManager)
    {
    }

    public function handle(): void
    {
        if ($this->sessionManager->isLoggedIn()) {
            Response::redirect($this->sessionManager->getRedirectByRole());
        }

        Response::redirect('pages_pengunjung/beranda.php');
    }
}

$page = new HalamanIndex(new SessionManager());
$page->handle();
