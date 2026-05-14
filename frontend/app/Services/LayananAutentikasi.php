<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use Ncc\Core\SessionManager;
use Ncc\Repositories\UserRepository;
use RuntimeException;

final class AuthService
{
    private UserRepository $userRepository;
    private SessionManager $sessionManager;

    public function __construct(UserRepository $userRepository, SessionManager $sessionManager)
    {
        $this->userRepository = $userRepository;
        $this->sessionManager = $sessionManager;
    }

    public function login(string $email, string $password): string
    {
        $email = strtolower(trim($email));
        $password = trim($password);

        if ($email === '' || $password === '') {
            throw new InvalidArgumentException('Email dan kata sandi wajib diisi.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }

        $user = $this->userRepository->findByEmail($email);

        if ($user === null || !$this->isValidPassword($password, $user['password'])) {
            throw new RuntimeException('Email atau kata sandi salah.');
        }

        $this->upgradeLegacyPasswordIfNeeded($email, $password, $user['password']);
        $this->sessionManager->login($user);

        return $user['redirect'];
    }

    private function isValidPassword(string $password, string $storedPassword): bool
    {
        if (password_verify($password, $storedPassword)) {
            return true;
        }

        return hash_equals($storedPassword, $password);
    }

    private function upgradeLegacyPasswordIfNeeded(string $email, string $password, string $storedPassword): void
    {
        $shouldUpgrade = hash_equals($storedPassword, $password)
            || password_needs_rehash($storedPassword, PASSWORD_DEFAULT);

        if ($shouldUpgrade) {
            $this->userRepository->updatePasswordByEmail($email, password_hash($password, PASSWORD_DEFAULT));
        }
    }
}
