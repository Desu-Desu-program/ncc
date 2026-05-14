<?php
declare(strict_types=1);

namespace Ncc\Core;

final class SessionManager
{
    public function isLoggedIn(): bool
    {
        return isset($_SESSION['status']) && $_SESSION['status'] === 'login';
    }

    public function getRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public function login(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }

        $_SESSION[$user['session_id_key']] = $user['id'];
        $_SESSION['nama'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['status'] = 'login';
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function getRedirectByRole(?string $role = null): string
    {
        return match ($role ?? $this->getRole()) {
            'admin' => 'admin/dashboard.php',
            'ahli_gizi' => 'ahli_gizi/dashboard.php',
            'pasien' => 'pages_pasien/beranda.php',
            default => 'pages_pengunjung/beranda.php',
        };
    }

    public function getCurrentUserId(): int
    {
        return match ($this->getRole()) {
            'pasien' => (int) ($_SESSION['id_pasien'] ?? 0),
            'ahli_gizi' => (int) ($_SESSION['id_ahli_gizi'] ?? 0),
            'admin' => (int) ($_SESSION['id_admin'] ?? 0),
            default => 0,
        };
    }
}
