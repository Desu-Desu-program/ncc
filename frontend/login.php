<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class HalamanLogin
{
    public function __construct(private SessionManager $sessionManager)
    {
    }

    public function redirectIfAuthenticated(): void
    {
        if ($this->sessionManager->isLoggedIn()) {
            Response::redirect($this->sessionManager->getRedirectByRole());
        }
    }
}

$page = new HalamanLogin(new SessionManager());
$page->redirectIfAuthenticated();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Masuk - NCC Polije</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --turquoise: #447f98;
            --slate-blue: #324b5c;
            --ice-blue: #e4f1f7;
            --glacier: #bad6e3;
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--ice-blue); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px 0; }
        
        /* Container dibuat fleksibel tingginya agar tidak terpotong */
        .auth-container { background: white; border-radius: 24px; box-shadow: 0 20px 40px rgba(50, 75, 92, 0.15); overflow: hidden; width: 1000px; max-width: 95%; min-height: 650px; display: flex; position: relative; }
        
        .auth-sidebar { background: linear-gradient(135deg, var(--turquoise) 0%, var(--slate-blue) 100%); width: 45%; padding: 50px; display: flex; flex-direction: column; justify-content: space-between; color: white; position: relative; overflow: hidden; }
        .auth-sidebar::before { content: ''; position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .auth-sidebar h2 { font-weight: 800; letter-spacing: 1px; font-size: 2.2rem; }
        
        .auth-form-section { width: 55%; padding: 40px 60px; display: flex; flex-direction: column; justify-content: center; position: relative; }
        
        .form-floating > .form-control { border-radius: 12px; border: 1.5px solid var(--glacier); padding-right: 45px; }
        .form-floating > .form-control:focus { border-color: var(--turquoise); box-shadow: 0 0 0 4px rgba(68, 127, 152, 0.1); }
        .form-floating label { color: #64748b; font-size: 0.9rem; }
        
        .btn-auth { background-color: var(--turquoise); color: white; padding: 14px; border-radius: 12px; font-weight: 600; width: 100%; border: none; transition: all 0.3s; margin-top: 10px; font-size: 1.05rem; }
        .btn-auth:hover { background-color: var(--slate-blue); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(50, 75, 92, 0.2); }
        
        .toggle-password { position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #64748b; font-size: 1.2rem; transition: 0.2s; z-index: 10; }
        .toggle-password:hover { color: var(--turquoise); }
        
        .toggle-link { color: var(--turquoise); text-decoration: none; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .toggle-link:hover { color: var(--slate-blue); }
        
        .hidden-form { display: none; }
        .password-hint { font-size: 0.75rem; color: #94a3b8; margin-top: 5px; margin-left: 5px; }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .auth-container { flex-direction: column; width: 100%; }
            .auth-sidebar { width: 100%; padding: 30px; min-height: 200px; }
            .auth-form-section { width: 100%; padding: 30px; }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-sidebar">
        <div>
            <i class="bi bi-heart-pulse-fill mb-3 d-block" style="font-size: 3.5rem; color: #f8fafc;"></i>
            <h2>Portal Login<br>Nutrition Care Center</h2>
            <p style="opacity: 0.85; line-height: 1.7; font-size: 0.95rem; margin-top: 20px;">
                Sistem Informasi Terpadu Nutrition Care Center. Silakan masuk sesuai dengan kewenangan Anda.
            </p>
        </div>
        <div class="border-top border-white border-opacity-25 pt-4">
            <a href="pages_pengunjung/beranda.php" class="text-white text-decoration-none small fw-medium btn btn-outline-light rounded-pill px-4 border-0" style="background: rgba(255,255,255,0.1);">
                <i class="bi bi-arrow-left me-2"></i> Halaman Publik
            </a>
        </div>
    </div>

    <div class="auth-form-section">
        
        <!-- FORM LOGIN -->
        <div id="login-form">
            <h3 class="fw-bold text-dark mb-1">Selamat Datang Kembali!</h3>
            <p class="text-muted small mb-4">Masukkan email dan kata sandi Anda.</p>
            
            <form action="cek_login.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="logEmail" placeholder="name@example.com" required>
                    <label for="logEmail"><i class="bi bi-envelope me-2"></i>Alamat Email</label>
                </div>
                
                <div class="form-floating mb-3 position-relative">
                    <input type="password" name="password" class="form-control" id="logPass" placeholder="Password" required minlength="8">
                    <label for="logPass"><i class="bi bi-lock me-2"></i>Kata Sandi</label>
                    <i class="bi bi-eye-slash toggle-password" onclick="togglePass('logPass', this)"></i>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                    <div class="form-check">
                        
                        <label class="form-check-label small text-muted" for="remember"></label>
                    </div>
                    <a href="lupa_sandi.php" class="small toggle-link">Lupa Sandi?</a>
                </div>
                
                <button type="submit" class="btn-auth"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sistem</button>
                
                <p class="text-center small text-muted mt-4">
                    Pasien baru? <span class="toggle-link" onclick="toggleAuth()">Buat Akun Sekarang</span>
                </p>
            </form>
        </div>

        <!-- FORM DAFTAR (UPDATE) -->
        <div id="register-form" class="hidden-form">
            <h3 class="fw-bold text-dark mb-1">Daftar Pasien Baru</h3>
            <p class="text-muted small mb-4">Lengkapi data diri Anda untuk mulai reservasi.</p>
            
            <form action="proses_daftar.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" name="nama_pasien" class="form-control" id="regNama" placeholder="Nama Lengkap" required>
                    <label for="regNama"><i class="bi bi-person me-2"></i>Nama Lengkap</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="regEmail" placeholder="pasien@gmail.com" required>
                    <label for="regEmail"><i class="bi bi-envelope me-2"></i>Email (Gunakan @gmail.com)</label>
                </div>

                <!-- NOMOR WHATSAPP (WAJIB) -->
                <div class="form-floating mb-3">
                    <input type="number" name="no_telp" class="form-control" id="regWA" placeholder="08123" required>
                    <label for="regWA"><i class="bi bi-whatsapp me-2"></i>Nomor WhatsApp (Aktif)</label>
                </div>

                <!-- ALAMAT LENGKAP (OPSIONAL) -->
                <div class="form-floating mb-3">
                    <input type="text" name="alamat" class="form-control" id="regAlamat" placeholder="Alamat">
                    <label for="regAlamat"><i class="bi bi-geo-alt me-2"></i>Alamat Lengkap (Opsional)</label>
                </div>
                
                <div class="row g-2 mb-2">
                    <div class="col-md-6 position-relative">
                        <div class="form-floating">
                            <input type="password" name="password" class="form-control" id="regPass" placeholder="Password" required minlength="8">
                            <label for="regPass">Kata Sandi</label>
                            <i class="bi bi-eye-slash toggle-password" onclick="togglePass('regPass', this)"></i>
                        </div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <div class="form-floating">
                            <input type="password" name="konfirmasi_password" class="form-control" id="regPassConf" placeholder="Konfirmasi" required minlength="8">
                            <label for="regPassConf">Konfirmasi Sandi</label>
                            <i class="bi bi-eye-slash toggle-password" onclick="togglePass('regPassConf', this)"></i>
                        </div>
                    </div>
                </div>
                <div class="password-hint mb-4"><i class="bi bi-info-circle me-1"></i>Kata sandi minimal 8 karakter.</div>
                
                <button type="submit" class="btn-auth"><i class="bi bi-person-plus me-2"></i>Daftarkan Akun</button>
                
                <p class="text-center small text-muted mt-4">
                    Sudah terdaftar? <span class="toggle-link" onclick="toggleAuth()">Kembali ke Login</span>
                </p>
            </form>
        </div>

    </div>
</div>

<script>
    function toggleAuth() {
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        
        if (loginForm.style.display === 'none') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
        } else {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
        }
    }

    function togglePass(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye", "text-primary");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye", "text-primary");
            icon.classList.add("bi-eye-slash");
        }
    }
</script>

</body>
</html>
