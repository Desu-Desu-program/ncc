<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

// ===============================
// CLASS AUTH
// ===============================
final class Auth {
    public function __construct(private SessionManager $sessionManager)
    {
    }

    public function checkPasien(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::redirect('../login.php');
        }
    }

    public function user(): array
    {
        return [
            'id' => (int) ($_SESSION['id_pasien'] ?? 0),
            'nama' => (string) ($_SESSION['nama'] ?? 'Pasien'),
        ];
    }
}

// ===============================
// CLASS PASIEN
// ===============================
final class Pasien {
    public function __construct(private mysqli $koneksi)
    {
    }

    public function getProfil(int $id_user): ?array
    {
        $statement = $this->koneksi->prepare('SELECT * FROM pasien WHERE id_pasien = ? LIMIT 1');
        $statement->bind_param('i', $id_user);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }

    public function hitungBMI(?array $user): array
    {
        $result = [
            'bmi' => 0,
            'kategori' => '-',
            'bg' => 'bg-secondary',
            'tdee' => 0
        ];

        if ($user !== null && !empty($user['berat_badan']) && !empty($user['tinggi_badan'])) {
            $bb = (float) $user['berat_badan'];
            $tb = (float) $user['tinggi_badan'] / 100;

            $bmi = $bb / ($tb * $tb);

            if ($bmi < 18.5) {
                $kategori = 'Kurus'; $bg = 'bg-warning text-dark';
            } elseif ($bmi < 25) {
                $kategori = 'Normal'; $bg = 'bg-success';
            } elseif ($bmi < 30) {
                $kategori = 'Kelebihan Berat Badan'; $bg = 'bg-warning text-dark';
            } else {
                $kategori = 'Obesitas'; $bg = 'bg-danger';
            }

            $tdee = (($user['jenis_kelamin'] ?? '') === 'Laki-laki')
                ? (10 * $bb) + (6.25 * ($tb*100)) - (5 * 20) + 5
                : (10 * $bb) + (6.25 * ($tb*100)) - (5 * 20) - 161;

            $tdee = $tdee * 1.2;

            $result = [
                'bmi' => $bmi,
                'kategori' => $kategori,
                'bg' => $bg,
                'tdee' => $tdee
            ];
        }

        return $result;
    }
}

// ===============================
// CLASS RESERVASI
// ===============================
final class Reservasi {
    public function __construct(private mysqli $koneksi)
    {
    }

    public function getTerakhir(int $id_user): ?array
    {
        $statement = $this->koneksi->prepare(
            "SELECT r.*, pb.status, pb.alasan_tolak
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             WHERE r.id_pasien = ?
               AND pb.jenis_layanan = 'reservasi'
             ORDER BY r.id_reservasi DESC
             LIMIT 1"
        );
        $statement->bind_param('i', $id_user);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }
}

// ===============================
// CLASS ARTIKEL
// ===============================
final class Artikel {
    public static function getBeranda(): array
    {
        return [
            ["id" => 1, "kat" => "Edukasi", "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus", "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400", "tgl" => "05 Mar 2026"],
            ["id" => 2, "kat" => "Gizi", "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang", "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400", "tgl" => "01 Mar 2026"],
            ["id" => 3, "kat" => "Fakta", "judul" => "5 Mitos Seputar Diet Karbo yang Sering Salah Paham", "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400", "tgl" => "26 Feb 2026"],
            ["id" => 4, "kat" => "Gaya Hidup", "judul" => "Pentingnya Hidrasi: Berapa Liter Air yang Anda Butuhkan?", "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400", "tgl" => "20 Feb 2026"]
        ];
    }
}

// ===============================
// CONTROLLER
// ===============================
$auth = new Auth(new SessionManager());
$auth->checkPasien();
$user_session = $auth->user();

$id_user   = $user_session['id'];
$nama_user = $user_session['nama'];

$pasien = new Pasien($koneksi);
$user   = $pasien->getProfil($id_user);

$bmi_data = $pasien->hitungBMI($user);

$bmi          = $bmi_data['bmi'];
$kategori_bmi = $bmi_data['kategori'];
$bg_bmi       = $bmi_data['bg'];
$tdee         = $bmi_data['tdee'];

$reservasi = new Reservasi($koneksi);
$jadwal    = $reservasi->getTerakhir($id_user);

$artikel_beranda = Artikel::getBeranda();

include '../layouts/header.php';
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-primary-light: #bad6e3;    
        --ncc-secondary: #324b5c;        
        --ncc-bg-body: #f8fafc;          
    }

    body { background-color: var(--ncc-bg-body); color: #475569; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
    h1, h2, h3, h4, h5, h6 { color: var(--ncc-secondary); font-weight: 800; letter-spacing: -0.5px; }
    a { text-decoration: none; }

    /* HERO SECTION */
    .hero-curved {
        background: linear-gradient(135deg, #e4f1f7 0%, var(--ncc-primary-light) 100%);
        border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;
        padding: 50px 0 120px 0; margin-bottom: -70px; position: relative; z-index: 1;
    }
    .hero-card {
        background: white; border-radius: 24px; padding: 40px 50px;
        box-shadow: 0 15px 35px rgba(68,127,152,0.1); display: flex; align-items: center; justify-content: space-between;
    }
    .hero-brand-mark {
        width: 138px;
        height: 138px;
        border-radius: 30px;
        background: linear-gradient(180deg, #ffffff 0%, #f3fafc 100%);
        border: 1px solid rgba(68,127,152,0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 10px 20px rgba(255,255,255,0.8), 0 18px 34px rgba(68,127,152,0.14);
    }
    .hero-brand-mark img {
        width: 98px;
        height: 98px;
        object-fit: contain;
    }
    .hero-icon-right {
        width: 150px; height: 150px; border-radius: 34px; background: var(--ncc-bg-body);
        display: flex; align-items: center; justify-content: center; border: 8px solid white;
        box-shadow: inset 0 10px 20px rgba(0,0,0,0.05), 0 15px 30px rgba(68,127,152,0.15);
        flex-shrink: 0;
    }

    /* MENU SECTION */
    .menu-section { position: relative; z-index: 2; margin-bottom: 50px; }
    .menu-container {
        background: white; border-radius: 24px; padding: 40px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;
    }
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; justify-items: center; }
    .menu-item {
        display: flex; flex-direction: column; align-items: center; text-align: center;
        width: 100%; padding: 15px; border-radius: 16px; transition: 0.3s; cursor: pointer; color: var(--ncc-secondary); border: none; background: transparent;
    }
    .menu-item:hover { background: var(--ncc-bg-body); transform: translateY(-5px); color: var(--ncc-primary); }
    .menu-icon {
        width: 70px; height: 70px; border-radius: 50%; border: 2px solid var(--ncc-primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--ncc-secondary);
        margin-bottom: 10px; background: white; transition: 0.3s;
    }
    .menu-item:hover .menu-icon { background: var(--ncc-primary); color: white; }
    
    .menu-divider { display: flex; align-items: center; margin: 30px 0; }
    .menu-divider::before, .menu-divider::after { content: ''; flex: 1; border-bottom: 2px dashed #e2e8f0; }
    .menu-badge { background: var(--ncc-bg-body); padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; font-weight: 800; color: var(--ncc-secondary); margin: 0 15px; border: 1px solid #e2e8f0; }

    /* APPOINTMENT CARD */
    .appointment-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; margin-bottom: 40px; overflow: hidden; }
    .card-accent { width: 10px; background-color: #10b981; }
    .card-main { padding: 30px; flex: 1; border-right: 2px dashed #f1f5f9; }
    .card-side { padding: 30px; background: #fcfdfe; display: flex; flex-direction: column; justify-content: center; align-items: center; min-width: 180px; }
    .label-small { font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
    .val-bold { font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
    
    /* GIZI OVERVIEW */
    .gizi-section {
        background: linear-gradient(180deg, #ffffff 0%, #f6fafc 100%);
        border: 1px solid #deeaef;
        border-radius: 32px;
        padding: 34px;
        box-shadow: 0 22px 45px rgba(68,127,152,0.08);
        margin-bottom: 56px;
    }
    .gizi-heading-card {
        background: linear-gradient(145deg, rgba(68,127,152,0.08) 0%, rgba(255,255,255,0.95) 100%);
        border: 1px solid #d7e7ee;
        border-radius: 26px;
        padding: 28px;
        height: 100%;
    }
    .gizi-heading-card p {
        line-height: 1.85;
    }
    .gizi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .gizi-card {
        background: white;
        border-radius: 22px;
        padding: 26px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 30px rgba(68,127,152,0.06);
        height: 100%;
    }
    .g-card-val {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--ncc-secondary);
        line-height: 1.05;
        margin: 16px 0 12px;
    }
    .gizi-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--ncc-primary);
        background: rgba(68,127,152,0.08);
        border-radius: 999px;
        padding: 9px 14px;
    }

    /* PROFIL DIETISIEN */
    .expert-showcase {
        background: linear-gradient(135deg, #ffffff 0%, #f7fbfd 100%);
        border: 1px solid #dbe7ef;
        border-radius: 32px;
        padding: 18px;
        box-shadow: 0 24px 50px rgba(68,127,152,0.08);
        margin-bottom: 56px;
    }
    .expert-card {
        background: transparent;
        border-radius: 28px;
        padding: 20px;
        border: none;
    }
    .expert-photo-side {
        background: linear-gradient(180deg, rgba(68,127,152,0.10) 0%, rgba(255,255,255,0.96) 100%);
        border: 1px solid #d7e7ee;
        border-radius: 26px;
        padding: 24px;
        text-align: center;
        height: 100%;
    }
    .expert-photo-wrapper {
        width: 240px;
        height: 300px;
        border-radius: 28px;
        margin: 0 auto;
        background: white;
        padding: 8px;
        box-shadow: 0 16px 34px rgba(68,127,152,0.14);
    }
    .expert-photo {
        width: 100%;
        height: 100%;
        border-radius: 22px;
        object-fit: cover;
        object-position: center top;
    }
    .expert-detail-side {
        padding: 14px 12px 14px 18px;
    }
    .expert-feature-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 24px;
    }
    .expert-feature-item {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 18px;
        box-shadow: 0 10px 24px rgba(68,127,152,0.05);
    }
    .expert-badge-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    @media (max-width: 991px) {
        .hero-card { flex-direction: column; text-align: center; padding: 30px; }
        .hero-icon-right { display: none; }
        .gizi-section { padding: 26px; }
        .gizi-grid { grid-template-columns: 1fr; }
        .expert-feature-list { grid-template-columns: 1fr; }
        .expert-photo-wrapper { width: 210px; height: 270px; }
        .appointment-card { flex-direction: column; }
        .card-main { border-right: none; border-bottom: 2px dashed #f1f5f9; }
    }
</style>

<section class="hero-curved">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-card">
                    <div>
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ncc-primary); font-size: 0.8rem;">
                            <i class="bi bi-shield-check me-1"></i> DASHBOARD PASIEN
                        </span>
                        <h1 style="font-size: 2.5rem; line-height: 1.2; margin-bottom: 5px;">Selamat Datang,</h1>
                        <h3 style="color: var(--ncc-primary); font-size: 1.8rem; margin-bottom: 10px;"><?= htmlspecialchars($nama_user); ?></h3>
                        
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-person-check text-success me-2"></i>Pasien Terdaftar</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-shield-lock text-primary me-2"></i>Akses Penuh</span>
                        </div>
                    </div>
                    <div class="hero-icon-right">
                        <div class="hero-brand-mark">
                            <img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo NCC Polije">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="menu-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="menu-container">
                    <div class="menu-grid">
                        <a href="../pages_pasien/kalkulator_publik.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-calculator"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Cek Kalori</span>
                        </a>
                        <a href="../pages_pasien/bb_ideal.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-person-check"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">BB Ideal</span>
                        </a>
                        <a href="../pages_pasien/artikel.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-journal-text"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Edukasi</span>
                        </a>
                    </div>
                    
                    <div class="menu-divider"><span class="menu-badge">FITUR KHUSUS PASIEN</span></div>
                    
                    <div class="menu-grid">
                        <a href="inbox_konsultasi.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-envelope-paper"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Inbox Hasil</span>
                        </a>
                        <a href="chat_room.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-chat-dots"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Tanya Ahli</span>
                        </a>
                        <a href="reservasi.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-calendar-plus"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Reservasi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    
    <?php if($jadwal): ?>
        
        <?php if(strtolower($jadwal['status']) == 'acc'): ?>
            <div class="appointment-card">
                <div class="card-accent"></div>
                <div class="card-main">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark m-0">Kartu Kunjungan Konsultasi</h5>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> TERKONFIRMASI</span>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <p class="label-small mb-1">Nama Pasien</p>
                            <p class="val-bold"><?= strtoupper($nama_user) ?></p>
                            <p class="label-small mb-1">Poliklinik</p>
                            <p class="val-bold">Gizi Klinik NCC Polije</p>
                        </div>
                        <div class="col-6">
                            <p class="label-small mb-1">Tanggal Kedatangan</p>
                            <p class="val-bold"><?= date('l, d M Y', strtotime($jadwal['tanggal_reservasi'])) ?></p>
                            <p class="label-small mb-1">Sesi Waktu</p>
                            <p class="val-bold text-primary"><?= htmlspecialchars($jadwal['waktu_reservasi']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="card-side text-center">
                    <p class="label-small mb-1">ID Reservasi</p>
                    <h3 class="fw-bold text-dark mb-0">#<?= $jadwal['id_reservasi'] ?></h3>
                    <hr class="w-100 my-3 opacity-25">
                    <p class="text-muted small mb-0" style="line-height: 1.4;">Harap datang 10 menit lebih awal.</p>
                </div>
            </div>

        <?php elseif(strtolower($jadwal['status']) == 'ditolak'): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-5" style="border-left: 5px solid #ef4444 !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-danger bg-opacity-10 p-2 rounded-circle">
                            <i class="bi bi-x-circle text-danger fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Reservasi Tidak Dapat Disetujui</h5>
                    </div>
                    <p class="text-muted small mb-3">Mohon maaf, pengajuan jadwal Anda pada <strong><?= date('d M Y', strtotime($jadwal['tanggal_reservasi'])) ?></strong> telah ditolak dengan alasan:</p>
                    <div class="p-3 bg-light rounded-3 border-start border-danger border-4 mb-3">
                        <p class="mb-0 fw-bold text-secondary italic">"<?= !empty($jadwal['alasan_tolak']) ? htmlspecialchars($jadwal['alasan_tolak']) : 'Jadwal penuh atau kendala teknis dari Admin.' ?>"</p>
                    </div>
                    <a href="reservasi.php" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow-sm">Pilih Jadwal Lain</a>
                </div>
            </div>

        <?php elseif(strtolower($jadwal['status']) == 'menunggu validasi'): ?>
            <div class="p-4 bg-white border rounded-4 shadow-sm mb-5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-clock-history text-warning fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Reservasi Sedang Diverifikasi</h6>
                        <p class="text-muted small mb-0">Admin sedang memvalidasi jadwal Anda. Silakan cek kembali beberapa saat lagi.</p>
                    </div>
                </div>
                <span class="badge bg-light text-warning border px-3 py-2 rounded-pill small">Pending Validasi</span>
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <section class="gizi-section">
        <div class="row align-items-center g-4 mb-4">
            <div class="col-lg-5">
                <div class="gizi-heading-card">
                    <span class="gizi-note mb-3"><i class="bi bi-heart-pulse"></i> Ringkasan Kesehatan Pribadi</span>
                    <h3 class="mb-3" style="font-size: 1.75rem;">Status Gizi & Kebutuhan Harian</h3>
                    <p class="text-muted mb-4">Ringkasan ini disusun dari data profil fisik terakhir Anda untuk membantu memantau kondisi tubuh dan kebutuhan energi harian secara lebih nyaman.</p>
                    <a href="profil.php" class="btn btn-outline-secondary rounded-pill fw-bold px-4"><i class="bi bi-pencil-square me-2"></i>Update Data Fisik</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="gizi-grid">
                    <div class="gizi-card">
                        <h6 class="fw-bold text-dark"><i class="bi bi-activity text-secondary me-2"></i> Indeks Massa Tubuh</h6>
                        <div class="g-card-val"><?= ($bmi > 0) ? number_format($bmi, 1) : '0.0' ?> <span style="font-size: 0.9rem; color: #94a3b8;">Skor BMI</span></div>
                        <span class="badge <?= $bg_bmi ?> rounded-pill mb-3 px-3 py-2"><?= $kategori_bmi ?></span>
                        <p class="small text-muted mb-0">Rasio standar medis antara berat badan dan tinggi badan Anda saat ini.</p>
                    </div>

                   <div class="gizi-card">
    <h6 class="fw-bold text-dark"><i class="bi bi-rulers text-secondary me-2"></i> Berat & Tinggi Badan</h6>
    <div class="g-card-val mb-2">
        <?= !empty($user['berat_badan']) ? number_format((float)$user['berat_badan'], 0) : '0' ?>
        <span style="font-size: 1rem;">kg</span>
    </div>
    <div class="fw-bold text-dark mb-3">
        Tinggi: <?= !empty($user['tinggi_badan']) ? number_format((float)$user['tinggi_badan'], 0) : '0' ?> cm
    </div>
    <p class="small text-muted mb-0">Data fisik dasar yang menjadi acuan dalam analisis dan pemantauan gizi.</p>
</div>

                    <div class="gizi-card">
                        <h6 class="fw-bold text-danger"><i class="bi bi-lightning-charge-fill me-2"></i> Target Kalori Harian</h6>
                        <div class="g-card-val"><?= ($tdee > 0) ? number_format($tdee, 0, ',', '.') : '0' ?> <span style="font-size: 1rem; color: #94a3b8;">Kkal / hari</span></div>
                        <p class="small text-muted mb-0">Estimasi kebutuhan energi harian untuk membantu menjaga fungsi tubuh tetap optimal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="expert-showcase">
        <div class="expert-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <div class="expert-photo-side">
                        <span class="badge bg-light text-primary border rounded-pill px-3 py-2 mb-3">Ahli Gizi</span>
                        <div class="expert-photo-wrapper">
                            <img src="../assets/img/dr-erwin-christianto.jpg" alt="Dietisien Pendamping" class="expert-photo" onerror="this.src='../assets/img/2.jpg'">
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="expert-detail-side">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">Kepala Dietisien NCC</span>
                        <h3 class="mb-2" style="font-size: 1.9rem;">M Rizal Permadi, S.Gz.</h3>
                        <p class="text-muted mb-4" style="line-height: 1.85;">Pendampingan gizi diberikan dengan pendekatan yang profesional, komunikatif, dan lebih nyaman untuk membantu pasien memahami kondisi tubuh serta langkah perbaikan nutrisi secara bertahap.</p>
                     
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="p-5 text-center text-white rounded-4 shadow-lg mb-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--ncc-primary) 0%, var(--ncc-secondary) 100%);">
        <i class="bi bi-clipboard2-data position-absolute" style="font-size: 12rem; color: white; opacity: 0.05; left: -2%; top: -10%;"></i>
        <div class="position-relative z-index-1">
            <h2 class="text-white mb-3 fw-bold">Pantau Terus Progres Anda!</h2>
            <p class="mb-4 mx-auto" style="opacity: 0.9; max-width: 600px;">Update data fisik Anda secara berkala agar sistem dapat menghitung kebutuhan gizi Anda dengan tingkat akurasi yang lebih tinggi.</p>
            <a href="profil.php" class="btn btn-light text-primary fw-bold rounded-pill px-5 py-3 shadow-sm"><i class="bi bi-person-lines-fill me-2"></i>Update Profil Gizi</a>
        </div>
    </div>

</div>

<?php include '../layouts/footer.php'; ?>
