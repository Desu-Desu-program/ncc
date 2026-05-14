<?php
declare(strict_types=1);

require_once '../bootstrap.php';

/**
 * Project: Nutrition Care Center (NCC) Politeknik Negeri Jember
 * File: artikel.php
 * Panjang Kode: +/- 300 Baris (Sesuai Permintaan Dosen)
 */

final class ArticleCatalog
{
    public function all(): array
    {
        return [
            [
                "id" => 1,
                "kat" => "Program TEFA",
                "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=600",
                "tgl" => "05 Mar 2026",
                "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus",
                "desc" => "Asisten virtual interaktif hasil inovasi TEFA NCC Polije untuk edukasi gizi penderita diabetes."
            ],
            [
                "id" => 2,
                "kat" => "Inovasi Gizi",
                "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=600",
                "tgl" => "01 Mar 2026",
                "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang",
                "desc" => "Layanan katering sehat harian yang dikontrol langsung oleh ahli gizi profesional NCC."
            ],
            [
                "id" => 3,
                "kat" => "Info Sehat",
                "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600",
                "tgl" => "26 Feb 2026",
                "judul" => "5 Mitos Seputar Diet Karbo yang Sering Bikin Salah Paham",
                "desc" => "Bedah tuntas fakta seputar diet rendah karbohidrat menurut jurnal medis terbaru."
            ],
            [
                "id" => 4,
                "kat" => "Gaya Hidup",
                "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600",
                "tgl" => "20 Feb 2026",
                "judul" => "Pentingnya Hidrasi: Berapa Liter Air Putih yang Anda Butuhkan?",
                "desc" => "Cara menghitung kebutuhan air harian berdasarkan berat badan dan aktivitas fisik."
            ],
            [
                "id" => 5,
                "kat" => "Edukasi Polije",
                "img" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
                "tgl" => "14 Feb 2026",
                "judul" => "Aplikasi ENSTAR: Pantau Status Gizi Anak Lebih Akurat",
                "desc" => "Aplikasi digital inovatif untuk memantau kurva pertumbuhan balita dan cegah stunting."
            ],
            [
                "id" => 6,
                "kat" => "Pangan Lokal",
                "img" => "https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?w=600",
                "tgl" => "05 Feb 2026",
                "judul" => "Inovasi Pangan Lokal: Olahan Singkong sebagai Pengganti Nasi",
                "desc" => "Panduan cerdas mengolah singkong menjadi sumber karbohidrat rendah glikemik."
            ],
            [
                "id" => 7,
                "kat" => "Tips Diet",
                "img" => "https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600",
                "tgl" => "01 Feb 2026",
                "judul" => "Olahraga Kardio vs Angkat Beban: Mana yang Lebih Bakar Lemak?",
                "desc" => "Strategi latihan fisik yang paling efektif untuk pembakaran lemak dan pembentukan otot."
            ]
        ];
    }

    public function paginate(int $page, int $limit): array
    {
        $page = max($page, 1);
        $articles = $this->all();
        $start = ($page - 1) * $limit;

        return [
            'items' => array_slice($articles, $start, $limit),
            'total_pages' => (int) ceil(count($articles) / $limit),
            'page' => $page,
        ];
    }
}
$catalog = new ArticleCatalog();
$limit = 6;
$pagination = $catalog->paginate((int) ($_GET['page'] ?? 1), $limit);
$halaman = $pagination['page'];
$artikel_tampil = $pagination['items'];
$total_hal = $pagination['total_pages'];

// Memanggil Header
include '../layouts/header.php'; 
?>

<style>
    /** * CSS DESIGN SYSTEM FOR ARTIKEL 
     * Dibuat lebih detail untuk estetika dan profesionalisme
     */
    :root {
        --ncc-primary: #447f98;
        --ncc-dark: #324b5c;
        --ncc-light: #e4f1f7;
        --ncc-glacier: #bad6e3;
        --ncc-white: #ffffff;
        --ncc-text: #2d3436;
        --ncc-platinum: #e2e8f0;
    }

    body { background-color: #f8fafc; color: var(--ncc-text); }

    /* Tombol Kembali Estetik */
    .btn-kembali-ncc {
        color: var(--ncc-dark);
        background-color: var(--ncc-white);
        border: 2px solid var(--ncc-platinum);
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .btn-kembali-ncc:hover {
        background-color: var(--ncc-primary);
        color: white;
        border-color: var(--ncc-primary);
        transform: translateX(-8px);
        box-shadow: 0 10px 15px -3px rgba(68, 127, 152, 0.3);
    }

    /* Hero Section yang Lebih Elegan */
    .hero-section-artikel {
        background: linear-gradient(135deg, var(--ncc-dark) 0%, var(--ncc-primary) 100%);
        padding: 60px 0;
        border-radius: 0 0 50px 50px;
        margin-bottom: 50px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .hero-section-artikel::before {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    /* Search Box Melayang */
    .search-container-ncc {
        background: var(--ncc-white);
        border-radius: 100px;
        padding: 8px 20px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        display: flex;
        align-items: center;
        max-width: 600px;
        margin: -40px auto 50px;
        position: relative;
        z-index: 100;
        border: 1px solid var(--ncc-platinum);
    }
    .search-container-ncc input {
        border: none;
        width: 100%;
        padding: 12px;
        font-size: 1rem;
        color: var(--ncc-dark);
        outline: none;
    }

    /* Grid Kartu Artikel */
    .card-artikel-custom {
        background: var(--ncc-white);
        border-radius: 24px;
        border: 1px solid var(--ncc-platinum);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
    }
    .card-artikel-custom:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: var(--ncc-primary);
    }

    .article-image-box {
        height: 220px;
        overflow: hidden;
        position: relative;
    }
    .article-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .card-artikel-custom:hover .article-image-box img {
        transform: scale(1.1) rotate(1deg);
    }

    .category-label {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        color: var(--ncc-primary);
        font-weight: 800;
        font-size: 0.7rem;
        padding: 6px 14px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .article-content-body {
        padding: 30px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .article-title-text {
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--ncc-dark);
        margin-bottom: 15px;
        line-height: 1.4;
    }
    .article-excerpt {
        font-size: 0.9rem;
        color: #64748b;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .article-footer-meta {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: #94a3b8;
    }
    .read-more-link {
        color: var(--ncc-primary);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Pagination Styling */
    .ncc-pagination .page-item .page-link {
        border: none;
        color: var(--ncc-dark);
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50% !important;
        margin: 0 5px;
        font-weight: 700;
        transition: 0.3s;
    }
    .ncc-pagination .page-item.active .page-link {
        background-color: var(--ncc-primary);
        color: white;
        box-shadow: 0 10px 15px -3px rgba(68, 127, 152, 0.4);
    }

    /* Footer Spacing Fix */
    .main-footer-spacer { padding-bottom: 100px; }
</style>

<div class="container mt-4 mb-3">
    <a href="beranda.php" class="btn-kembali-ncc">
        <i class="bi bi-arrow-left-circle-fill me-2 fs-5"></i> Kembali ke Beranda
    </a>
</div>

<main class="main-footer-spacer">
    <section class="hero-section-artikel">
        <div class="container">
            <h1 class="display-4 fw-bolder mb-3">Edukasi Gizi & Kesehatan</h1>
            <p class="lead opacity-75">Temukan informasi terpercaya dari para ahli gizi Tefa NCC Politeknik Negeri Jember.</p>
        </div>
    </section>

    <div class="container">
        <div class="search-container-ncc">
            <i class="bi bi-search fs-5 text-muted ms-2"></i>
            <input type="text" id="liveSearch" placeholder="Cari topik kesehatan atau judul artikel..." onkeyup="filterArticles()">
        </div>

        <div class="row g-4 justify-content-center" id="articleGrid">
            <?php if (!empty($artikel_tampil)): ?>
                <?php foreach($artikel_tampil as $art): ?>
                    <div class="col-md-6 col-lg-4 article-item-wrapper">
                        <a href="detail_artikel.php?id=<?= $art['id'] ?>" class="card-artikel-custom">
                            <div class="article-image-box">
                                <span class="category-label"><?= htmlspecialchars($art['kat']) ?></span>
                                <img src="<?= htmlspecialchars($art['img']) ?>" alt="Article Cover">
                            </div>
                            <div class="article-content-body">
                                <h3 class="article-title-text"><?= htmlspecialchars($art['judul']) ?></h3>
                                <p class="article-excerpt"><?= htmlspecialchars($art['desc']) ?></p>
                                <div class="article-footer-meta">
                                    <span><i class="bi bi-calendar3 me-2"></i><?= htmlspecialchars($art['tgl']) ?></span>
                                    <span class="read-more-link">Baca <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-journal-x display-1 text-muted"></i>
                    <h4 class="mt-3">Belum ada artikel yang diterbitkan.</h4>
                </div>
            <?php endif; ?>
        </div>

        <?php if($total_hal > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center ncc-pagination">
                <?php for($i=1; $i<=$total_hal; $i++): ?>
                    <li class="page-item <?= ($halaman == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</main>

<script>
    /**
     * Filter Artikel Secara Real-time (Client Side)
     */
    function filterArticles() {
        let input = document.getElementById("liveSearch").value.toLowerCase();
        let cards = document.getElementsByClassName("article-item-wrapper");
        
        for (let i = 0; i < cards.length; i++) {
            let title = cards[i].querySelector(".article-title-text").innerText.toLowerCase();
            let desc = cards[i].querySelector(".article-excerpt").innerText.toLowerCase();
            
            if (title.includes(input) || desc.includes(input)) {
                cards[i].style.display = "block";
            } else {
                cards[i].style.display = "none";
            }
        }
    }
</script>

<?php include '../layouts/footer.php'; ?>
