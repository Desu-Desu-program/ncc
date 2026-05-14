<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use Ncc\Repositories\UserRepository;
use RuntimeException;

final class PasswordResetService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function requestOtp(string $email): string
    {
        $email = strtolower(trim($email));

        if ($email === '') {
            throw new InvalidArgumentException('Email wajib diisi.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }

        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw new RuntimeException('Email belum terdaftar.');
        }

        $otp = (string) random_int(100000, 999999);

        $_SESSION['email_reset'] = $email;
        $_SESSION['otp_reset_hash'] = password_hash($otp, PASSWORD_DEFAULT);
        $_SESSION['otp_reset_expires_at'] = time() + (15 * 60);

        return $otp;
    }

    public function resetPassword(string $email, string $otp, string $newPassword): void
    {
        $email = strtolower(trim($email));
        $otp = trim($otp);
        $newPassword = trim($newPassword);

        if ($email === '') {
            throw new InvalidArgumentException('Sesi reset sandi tidak ditemukan. Silakan ulangi dari awal.');
        }

        if ($otp === '' || $newPassword === '') {
            throw new InvalidArgumentException('OTP dan kata sandi baru wajib diisi.');
        }

        if (strlen($newPassword) < 8) {
            throw new InvalidArgumentException('Kata sandi baru minimal 8 karakter.');
        }

        $sessionEmail = (string) ($_SESSION['email_reset'] ?? '');
        $otpHash = (string) ($_SESSION['otp_reset_hash'] ?? '');
        $expiresAt = (int) ($_SESSION['otp_reset_expires_at'] ?? 0);

        if ($sessionEmail !== $email || $otpHash === '' || $expiresAt <= 0) {
            throw new RuntimeException('Sesi OTP tidak ditemukan. Silakan minta kode baru.');
        }

        if (time() > $expiresAt) {
            unset($_SESSION['email_reset'], $_SESSION['otp_reset_hash'], $_SESSION['otp_reset_expires_at']);
            throw new RuntimeException('Kode OTP sudah kedaluwarsa. Silakan minta kode baru.');
        }

        if (!password_verify($otp, $otpHash)) {
            throw new RuntimeException('Kode OTP salah atau sudah kedaluwarsa.');
        }

        $updated = $this->userRepository->updatePasswordByEmail($email, password_hash($newPassword, PASSWORD_DEFAULT));

        if (!$updated) {
            throw new RuntimeException('Kata sandi gagal diperbarui.');
        }

        unset($_SESSION['email_reset'], $_SESSION['otp_reset_hash'], $_SESSION['otp_reset_expires_at']);
    }
}
