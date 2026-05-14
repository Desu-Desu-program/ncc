<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

final class HalamanLupaSandi
{
    public function getFormAction(): string
    {
        return 'proses_kirim_otp.php';
    }

    public function getLoginLink(): string
    {
        return 'login.php';
    }
}

$page = new HalamanLupaSandi();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Sandi - NCC Polije</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #e4f1f7; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .reset-box { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(50, 75, 92, 0.1); padding: 40px; width: 450px; text-align: center; }
        .btn-auth { background-color: #447f98; color: white; padding: 12px; border-radius: 10px; font-weight: 600; width: 100%; border: none; }
    </style>
</head>
<body>

<div class="reset-box">
    <i class="bi bi-envelope-paper text-primary mb-3" style="font-size: 3.5rem; color: #447f98 !important;"></i>
    <h4 class="fw-bold">Lupa Kata Sandi?</h4>
    <p class="text-muted small mb-4">Masukkan email terdaftar Anda. Kami akan mengirimkan 6-digit kode OTP untuk memulihkan akun.</p>

    <form action="<?= htmlspecialchars($page->getFormAction(), ENT_QUOTES, 'UTF-8'); ?>" method="POST">
        <div class="form-floating mb-4 text-start">
            <input type="email" name="email" class="form-control" id="resetEmail" placeholder="name@example.com" required>
            <label for="resetEmail">Email Akun Anda</label>
        </div>
        <button type="submit" class="btn-auth mb-3">Kirim Kode OTP</button>
        <a href="<?= htmlspecialchars($page->getLoginLink(), ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none small" style="color: #447f98; font-weight: 600;"><i class="bi bi-arrow-left me-1"></i> Kembali ke Login</a>
    </form>
</div>

</body>
</html>
