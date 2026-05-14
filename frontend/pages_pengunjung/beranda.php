<?php
declare(strict_types=1);

require_once '../bootstrap.php';

final class BerandaPublikPage
{
    public function getArtikelUnggulan(): array
    {
        return [
            [
                "id" => 1, "kat" => "Edukasi Medis", "tgl" => "05 Mar 2026",
                "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400",
                "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus"
            ],
            [
                "id" => 2, "kat" => "Inovasi Gizi", "tgl" => "01 Mar 2026",
                "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400",
                "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang"
            ],
            [
                "id" => 3, "kat" => "Mitos & Fakta", "tgl" => "26 Feb 2026",
                "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400",
                "judul" => "5 Mitos Seputar Diet Karbo yang Sering Salah Paham"
            ],
            [
                "id" => 4, "kat" => "Gaya Hidup", "tgl" => "20 Feb 2026",
                "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400",
                "judul" => "Pentingnya Hidrasi: Berapa Liter Air yang Anda Butuhkan?"
            ]
        ];
    }
}

$page = new BerandaPublikPage();
$artikel_beranda = $page->getArtikelUnggulan();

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

    /* 1. HERO SECTION */
    .hero-curved {
        background: linear-gradient(135deg, #e4f1f7 0%, var(--ncc-primary-light) 100%);
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
        padding: 50px 0 120px 0;
        margin-bottom: -70px;
        position: relative;
        z-index: 1;
    }
    .hero-card {
        background: white; border-radius: 24px; padding: 40px 50px;
        box-shadow: 0 15px 35px rgba(68,127,152,0.1); display: flex; align-items: center; justify-content: space-between;
    }
    .hero-icon-right {
        width: 160px; height: 160px; border-radius: 36px; background: linear-gradient(180deg, #ffffff 0%, #eef7fb 100%);
        display: flex; align-items: center; justify-content: center; border: 8px solid white;
        box-shadow: inset 0 10px 20px rgba(0,0,0,0.05), 0 15px 30px rgba(68,127,152,0.15);
    }
    .hero-icon-right img {
        width: 108px;
        height: 108px;
        object-fit: contain;
    }

    /* 2. MENU 3x3 SECTION */
    .menu-section { position: relative; z-index: 2; margin-bottom: 80px; }
    .menu-container {
        background: white; border-radius: 24px; padding: 40px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;
    }
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; justify-items: center; }
    .menu-item {
        display: flex; flex-direction: column; align-items: center; text-align: center;
        width: 100%; padding: 15px; border-radius: 16px; transition: 0.3s; cursor: pointer;
        background: transparent; border: none;
    }
    .menu-item:hover { background: var(--ncc-bg-body); transform: translateY(-5px); }
    .menu-icon {
        width: 70px; height: 70px; border-radius: 50%; border: 2px solid var(--ncc-primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--ncc-secondary);
        margin-bottom: 10px; background: white; transition: 0.3s; position: relative;
    }
    .menu-item:hover .menu-icon { background: var(--ncc-primary); color: white; }
    
    .menu-divider { display: flex; align-items: center; margin: 30px 0; }
    .menu-divider::before, .menu-divider::after { content: ''; flex: 1; border-bottom: 2px dashed #e2e8f0; }
    .menu-badge { background: var(--ncc-bg-body); padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; font-weight: 800; color: var(--ncc-secondary); margin: 0 15px; border: 1px solid #e2e8f0; }

    /* 3. ARTIKEL & EDUKASI GRID (Diperbarui) */
    .edu-card {
        background: white; border-radius: 20px; border: none; overflow: hidden; 
        transition: all 0.3s ease; display: flex; flex-direction: column; height: 100%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .edu-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(68,127,152,0.1); }
    .edu-img-wrapper { position: relative; height: 180px; overflow: hidden; }
    .edu-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .edu-card:hover .edu-img { transform: scale(1.05); }
    .edu-badge { position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.9); color: var(--ncc-primary); font-weight: 700; padding: 5px 12px; border-radius: 30px; font-size: 0.75rem; backdrop-filter: blur(5px); }

    .section-shell {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border: 1px solid #e2e8f0;
        border-radius: 32px;
        box-shadow: 0 24px 45px rgba(50,75,92,0.08);
    }
    .about-point {
        background: rgba(255,255,255,0.88);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 18px;
        height: 100%;
    }

    /* 4. EDUKASI GIZI */
    .news-shell {
        background: linear-gradient(180deg, #ffffff 0%, #f5f9fc 100%);
        border-radius: 32px;
        border: 1px solid #dbe7ef;
        padding: 40px;
        box-shadow: 0 24px 50px rgba(68,127,152,0.08);
    }
    .news-heading {
        max-width: 620px;
    }
    .news-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        font-size: 0.78rem;
        color: var(--ncc-primary);
    }
    .news-kicker::before {
        content: '';
        width: 38px;
        height: 2px;
        background: linear-gradient(90deg, var(--ncc-primary), transparent);
    }
    .education-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.9fr);
        gap: 24px;
    }
    .news-stack {
        display: grid;
        gap: 18px;
    }
    .edu-card.featured .edu-img-wrapper {
        height: 320px;
    }
    .edu-card.featured .p-4 {
        padding: 28px !important;
    }
    .edu-card.featured h6 {
        font-size: 1.3rem !important;
    }
    .news-mini-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 16px;
        display: grid;
        grid-template-columns: 116px minmax(0, 1fr);
        gap: 16px;
        align-items: center;
        height: 100%;
        box-shadow: 0 10px 30px rgba(68,127,152,0.06);
        transition: all 0.3s ease;
    }
    .news-mini-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px rgba(68,127,152,0.12);
    }
    .news-mini-thumb {
        width: 100%;
        height: 108px;
        border-radius: 18px;
        object-fit: cover;
    }
    .news-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .news-meta span,
    .news-mini-meta span {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
    }
    .news-mini-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    /* 5. PROFESIONAL KAMI */
    .medical-showcase {
        position: relative;
        overflow: hidden;
    }
    .medical-showcase::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(68,127,152,0.16) 0%, rgba(68,127,152,0) 70%);
        top: -80px;
        right: -60px;
    }
    .expert-card {
        background: linear-gradient(140deg, #ffffff 0%, #f7fbfd 100%);
        border-radius: 30px;
        padding: 18px;
        border: 1px solid #d9e8ef;
        box-shadow: 0 25px 50px rgba(50,75,92,0.10);
    }
    .expert-photo-panel {
        background: linear-gradient(180deg, rgba(186,214,227,0.5) 0%, rgba(255,255,255,0.95) 100%);
        border-radius: 26px;
        padding: 26px 22px;
        min-height: 100%;
    }
    .expert-photo-wrapper {
        width: 210px;
        height: 210px;
        border-radius: 28px;
        padding: 7px;
        margin: 0 auto;
        background: white;
        box-shadow: 0 18px 35px rgba(68,127,152,0.15);
    }
    .expert-photo {
        width: 100%;
        height: 100%;
        border-radius: 22px;
        object-fit: cover;
    }
    .expert-feature {
        border-top: 1px dashed #cbd5e1;
        padding-top: 16px;
        margin-top: 16px;
    }
    .expert-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(68,127,152,0.1);
        color: var(--ncc-secondary);
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    @media (max-width: 991px) {
        .hero-card { flex-direction: column; text-align: center; padding: 30px; }
        .hero-icon-right { display: none; }
        .education-grid { grid-template-columns: 1fr; }
        .expert-photo-wrapper { width: 180px; height: 180px; }
    }
    @media (max-width: 767px) {
        .menu-icon { width: 60px; height: 60px; font-size: 1.5rem; }
        .menu-grid { gap: 10px; }
        .news-shell,
        .section-shell { padding: 26px !important; }
        .news-mini-card { grid-template-columns: 1fr; }
        .news-mini-thumb { height: 170px; }
        .edu-card.featured .edu-img-wrapper { height: 220px; }
    }
</style>

<section class="hero-curved">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-card">
                    <div>
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ncc-primary); font-size: 0.8rem;">
                            <i class="bi bi-shield-check me-1"></i> LAYANAN GIZI TERPADU
                        </span>
                        <h1 style="font-size: 2.8rem; line-height: 1.1; margin-bottom: 5px;">Nutrition Care Center</h1>
                        <h3 style="color: var(--ncc-primary); font-size: 1.4rem; margin-bottom: 25px;">Politeknik Negeri Jember</h3>
                        
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-chat-heart text-primary me-2"></i>Konsultasi Gizi</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-people text-primary me-2"></i>Konseling Diet</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Manajemen Nutrisi</span>
                        </div>
                    </div>
                    <div class="hero-icon-right">
                        <img src="../assets/img/logo-ncc-polije.jpeg" alt="Logo NCC Polije">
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
                        <a href="kalkulator_publik.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-calculator"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Cek Kalori</span>
                        </a>
                        <a href="bb_ideal.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-person-check"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">BB Ideal</span>
                        </a>
                        <a href="artikel.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-journal-text"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Edukasi</span>
                        </a>
                    </div>

                    <div class="menu-divider">
                        <span class="menu-badge">FITUR KHUSUS PASIEN</span>
                    </div>

                    <div class="menu-grid">
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-envelope-paper"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Inbox</span>
                        </button>
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-chat-dots"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Tanya Ahli</span>
                        </button>
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-calendar-plus"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Reservasi</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="section-shell p-4 p-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <img src="../assets/img/1.jpg" alt="NCC Lab" class="img-fluid rounded-4 shadow-sm" style="border: 1px solid #e2e8f0;">
            </div>
            <div class="col-lg-7">
                <span class="badge bg-light text-primary border rounded-pill px-3 py-2 mb-3">Tentang Klinik Kami</span>
                <h2 class="mb-4">Mengenal Tefa NCC Politeknik Negeri Jember</h2>
                <p class="text-muted" style="text-align: justify; line-height: 1.8;">
                    Nutrition Care Center (NCC) merupakan unit pelayanan unggulan berstandar klinis di bawah program studi Gizi Politeknik Negeri Jember. Kami hadir menyediakan fasilitas edukasi dan konsultasi gizi terpadu yang dapat diakses oleh masyarakat umum guna mewujudkan pola hidup yang lebih sehat.
                </p>
                <div class="row mt-4 g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3 about-point">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Konsultasi Diet</h6><p class="small text-muted mb-0">Pendampingan medis spesifik.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3 about-point">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Analisis Tubuh BIA</h6><p class="small text-muted mb-0">Deteksi lemak dan otot akurat.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3 about-point">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Katering Sehat</h6><p class="small text-muted mb-0">Menu presisi sesuai kalori.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3 about-point">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Cek Lab Cepat</h6><p class="small text-muted mb-0">Gula darah, tensi, kolesterol.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white pb-5 mb-4">
    <div class="container pt-4">
        <div class="expert-card medical-showcase">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <div class="expert-photo-panel text-center">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(68,127,152,0.12); color: var(--ncc-secondary);">Tim Medis</span>
                        <div class="expert-photo-wrapper">
                            <img src="../assets/img/dr-erwin-christianto.jpg" alt="M Rizal Permadi" class="expert-photo" onerror="this.src='../assets/img/2.jpg'">
                        </div>
                        <div class="mt-3">
                            <span class="expert-pill"><i class="bi bi-patch-check-fill"></i> M Rizal Permadi, S.Gz.</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <span class="text-primary fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Tenaga Profesional Kami</span>
                    <h2 class="mt-2 mb-3">Pendampingan gizi yang terasa personal, hangat, dan terpercaya.</h2>
                    <p class="text-muted mb-4" style="line-height: 1.9; max-width: 760px;">
                        Bersama <strong class="text-dark">M Rizal Permadi, S.Gz.</strong>, pasien mendapatkan layanan konsultasi yang komunikatif, berbasis kebutuhan individu, dan disampaikan dengan pendekatan yang nyaman. Visual pelayanan kami dirancang untuk memberi kesan klinik swasta yang rapi, profesional, dan meyakinkan sejak kunjungan pertama.
                    </p>

                     
             
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--ncc-bg-body);">
    <div class="container">
        <div class="news-shell">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
                <div class="news-heading">
                    <span class="news-kicker">Edukasi Gizi</span>
                    <h2 class="mb-2 mt-3">Berita & Informasi Terbaru</h2>
                    <p class="text-muted mb-0" style="line-height: 1.8;">Rangkuman artikel pilihan untuk membantu calon pasien dan keluarga memahami pola makan sehat, inovasi layanan, serta wawasan gizi yang relevan untuk kehidupan sehari-hari.</p>
                </div>
                <a href="artikel.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold">Lihat Semua Artikel</a>
            </div>

            <div class="education-grid">
                <?php if (!empty($artikel_beranda)): ?>
                    <a href="detail_artikel.php?id=<?= $artikel_beranda[0]['id'] ?>" class="text-decoration-none">
                        <div class="edu-card featured">
                            <div class="edu-img-wrapper">
                                <span class="edu-badge"><?= $artikel_beranda[0]['kat'] ?></span>
                                <img src="<?= $artikel_beranda[0]['img'] ?>" alt="Thumbnail" class="edu-img">
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="news-meta">
                                    <span><i class="bi bi-calendar3 text-primary me-2"></i><?= $artikel_beranda[0]['tgl'] ?></span>
                                    <span><i class="bi bi-bookmark-star text-primary me-2"></i>Artikel Pilihan</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-3" style="line-height: 1.45;"><?= $artikel_beranda[0]['judul'] ?></h6>
                                <p class="text-muted mb-0">Konten unggulan yang kami tampilkan lebih menonjol agar pengunjung langsung menemukan topik edukasi yang paling relevan sejak awal.</p>
                            </div>
                        </div>
                    </a>
                    <div class="news-stack">
                        <?php foreach(array_slice($artikel_beranda, 1) as $art): ?>
                            <a href="detail_artikel.php?id=<?= $art['id'] ?>" class="text-decoration-none">
                                <div class="news-mini-card">
                                    <img src="<?= $art['img'] ?>" alt="Thumbnail" class="news-mini-thumb">
                                    <div>
                                        <div class="news-mini-meta">
                                            <span class="badge bg-light text-primary border rounded-pill px-3 py-2"><?= $art['kat'] ?></span>
                                            <span><i class="bi bi-calendar3 text-primary me-1"></i><?= $art['tgl'] ?></span>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0" style="line-height: 1.5;"><?= $art['judul'] ?></h6>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="container py-5 mb-5">
    <div class="p-5 text-center text-white rounded-4 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--ncc-primary) 0%, var(--ncc-secondary) 100%);">
        <!-- Dekorasi Latar Belakang -->
        <i class="bi bi-heart-pulse position-absolute" style="font-size: 15rem; color: white; opacity: 0.05; right: -5%; top: -20%;"></i>
        
        <div class="position-relative z-index-1">
            <h2 class="text-white mb-3 fw-bold">Mulai Perjalanan Sehat Anda!</h2>
            <p class="mb-4 mx-auto" style="opacity: 0.9; max-width: 600px; font-size: 1.1rem;">Daftarkan diri Anda sebagai pasien NCC untuk menikmati kemudahan layanan reservasi jadwal tanpa antre dan akses riwayat konsultasi digital.</p>
            <a href="../login.php" class="btn btn-light text-primary fw-bold rounded-pill px-5 py-3 shadow-sm" style="font-size: 1.1rem;">Daftar / Login Pasien <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</div>

<!-- Modal Login Tetap Sama -->
<div class="modal fade" id="modalLogin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="p-4 text-center text-white" style="background: var(--ncc-secondary);">
                <i class="bi bi-shield-lock-fill display-4 text-warning mb-2"></i>
                <h4 class="fw-bold mb-0">Akses Terbatas</h4>
            </div>
            <div class="p-4 text-center">
                <h5 class="fw-bold text-dark mb-3">Login Diperlukan</h5>
                <p class="text-muted mb-4">Fitur ini (Inbox, Chat, dan Reservasi) adalah layanan eksklusif bagi pasien Tefa NCC. Silakan login ke akun Anda.</p>
                <div class="d-grid gap-2">
                    <a href="../login.php" class="btn btn-primary fw-bold py-2 rounded-pill shadow-sm" style="background: var(--ncc-primary); border: none;">Masuk ke Akun</a>
                    <button type="button" class="btn btn-light fw-bold py-2 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
