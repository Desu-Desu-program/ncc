<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use Ncc\Repositories\UserRepository;
use RuntimeException;

final class RegistrationService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function registerPatient(array $input): string
    {
        $namaLengkap = trim((string) ($input['nama_pasien'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $noTelp = trim((string) ($input['no_telp'] ?? ''));
        $alamat = trim((string) ($input['alamat'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $konfirmasiPassword = (string) ($input['konfirmasi_password'] ?? '');

        if ($namaLengkap === '' || $email === '' || $noTelp === '' || $password === '' || $konfirmasiPassword === '') {
            throw new InvalidArgumentException('Nama, email, nomor WhatsApp, kata sandi, dan konfirmasi sandi wajib diisi.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }

        $domain = substr((string) strrchr($email, '@'), 1);
        if ($domain !== 'gmail.com') {
            throw new InvalidArgumentException('Pasien wajib mendaftar menggunakan email @gmail.com.');
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Kata sandi minimal 8 karakter.');
        }

        if ($password !== $konfirmasiPassword) {
            throw new InvalidArgumentException('Konfirmasi kata sandi tidak cocok.');
        }

        if ($this->userRepository->emailExistsForPatient($email)) {
            throw new InvalidArgumentException('Email sudah terdaftar.');
        }

        $username = $this->generateUniqueUsername($email);
        $saved = $this->userRepository->createPatient([
            'username' => $username,
            'nama_lengkap' => $namaLengkap,
            'email' => $email,
            'no_telp' => $noTelp,
            'alamat' => $alamat,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if (!$saved) {
            throw new RuntimeException('Pendaftaran gagal diproses. Silakan coba lagi.');
        }

        return $namaLengkap;
    }

    private function generateUniqueUsername(string $email): string
    {
        $baseUsername = preg_replace('/[^a-z0-9_]/', '', strtolower((string) strstr($email, '@', true)));
        $baseUsername = $baseUsername !== '' ? $baseUsername : 'pasien';
        $candidate = $baseUsername;
        $counter = 1;

        while ($this->userRepository->usernameExists($candidate)) {
            $candidate = $baseUsername . $counter;
            $counter++;
        }

        return $candidate;
    }
}
