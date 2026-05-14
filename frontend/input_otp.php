<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;

final class HalamanVerifikasiOtp
{
    public function getEmailReset(): string
    {
        if (!isset($_SESSION['email_reset'])) {
            Response::redirect('lupa_sandi.php');
        }

        return htmlspecialchars((string) $_SESSION['email_reset'], ENT_QUOTES, 'UTF-8');
    }
}

$page = new HalamanVerifikasiOtp();
$emailReset = $page->getEmailReset();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP - NCC Polije</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #e4f1f7; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .reset-box { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 40px; width: 450px; }
        .btn-auth { background-color: #447f98; color: white; padding: 12px; border-radius: 10px; width: 100%; border: none; font-weight: 600;}
        .otp-input { letter-spacing: 10px; font-size: 1.5rem; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="reset-box text-center">
    <h4 class="fw-bold">Verifikasi OTP</h4>
    <p class="text-muted small mb-4">Kode telah dikirim ke <b><?= $emailReset; ?></b></p>

    <form action="proses_reset_sandi.php" method="POST">
        <div class="mb-4">
            <input type="text" name="otp" class="form-control otp-input" placeholder="000000" maxlength="6" required autocomplete="off">
        </div>
        
        <div class="form-floating mb-3 text-start">
            <input type="password" name="pass_baru" class="form-control" id="newPass" placeholder="Sandi Baru" required minlength="8">
            <label for="newPass">Kata Sandi Baru</label>
        </div>

        <button type="submit" class="btn-auth">Validasi & Ganti Sandi</button>
    </form>
</div>

</body>
</html>
