<?php
declare(strict_types=1);

require_once '../bootstrap.php';

final class ArticleDetailResolver
{
    public function __construct(private array $articles)
    {
    }

    public function find(int $id): ?array
    {
        return $this->articles[$id] ?? null;
    }
}

// 1. Tangkap ID Artikel dari URL
$id_artikel = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Database Dummy Artikel (Sama seperti di beranda.php)
$semua_artikel = [
    1 => [
        "kat" => "Edukasi Medis", "tgl" => "05 Mar 2026", "penulis" => "Zora Olivia, S.Farm.",
        "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=1200", 
        "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus",
        "konten" => "
            <p>Diabetes Mellitus (DM) merupakan salah satu penyakit kronis yang membutuhkan pemantauan dan edukasi berkelanjutan. Di era digital ini, teknologi <em>Virtual Assistant</em> atau asisten virtual berbasis kecerdasan buatan menjadi solusi inovatif untuk mendampingi pasien.</p>
            <p><strong>Apa itu VANESA?</strong><br>VANESA adalah asisten virtual interaktif yang dirancang khusus untuk memberikan edukasi terpercaya terkait Diabetes. Melalui sistem ini, pasien dapat bertanya seputar:</p>
            <ul>
                <li>Panduan memilih makanan dengan Indeks Glikemik rendah.</li>
                <li>Pengingat jadwal konsumsi obat atau injeksi insulin.</li>
                <li>Mitos dan fakta seputar pantangan makanan bagi penderita diabetes.</li>
            </ul>
            <p>Penelitian di laboratorium NCC Polije menunjukkan bahwa pasien yang rutin berinteraksi dengan modul edukasi digital memiliki kepatuhan diet yang 40% lebih tinggi dibandingkan mereka yang hanya mengandalkan konsultasi bulanan.</p>
            <p>Oleh karena itu, kehadiran inovasi seperti ini sangat penting untuk menjembatani jarak antara tenaga medis dan pasien dalam aktivitas sehari-hari.</p>
        "
    ],
    2 => [
        "kat" => "Inovasi Gizi", "tgl" => "01 Mar 2026", "penulis" => "Tim Dietisien NCC",
        "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200", 
        "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang",
        "konten" => "
            <p>Kesibukan seringkali menjadi alasan utama mengapa banyak orang mengabaikan pola makan sehat. Memahami hal tersebut, Nutrition Care Center (NCC) Politeknik Negeri Jember meluncurkan program <strong>Katering Sehat Presisi</strong>.</p>
            <p>Katering ini berbeda dari layanan katering diet pada umumnya. Setiap menu yang disajikan telah dihitung kalori, makronutrien (karbohidrat, protein, lemak), dan mikronutriennya secara akurat oleh tim ahli gizi kami.</p>
            <p>Layanan yang tersedia meliputi:</p>
            <ol>
                <li><strong>Diet Weight Loss:</strong> Defisit kalori yang aman tanpa membuat tubuh lemas.</li>
                <li><strong>Diet Klinis:</strong> Menu khusus untuk penderita hipertensi (rendah natrium), diabetes, maupun kolesterol tinggi.</li>
                <li><strong>Healthy Maintenance:</strong> Menu gizi seimbang untuk menjaga kebugaran tubuh sehari-hari.</li>
            </ol>
            <p>Seluruh bahan yang digunakan dipastikan segar, diolah dengan standar kebersihan tinggi, dan minim penggunaan minyak jenuh serta pengawet buatan.</p>
        "
    ],
    3 => [
        "kat" => "Mitos & Fakta", "tgl" => "26 Feb 2026", "penulis" => "M Rizal Permadi, S.Gz.",
        "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1200", 
        "judul" => "5 Mitos Seputar Diet Karbo yang Sering Salah Paham",
        "konten" => "
            <p>Karbohidrat seringkali dianggap sebagai musuh utama bagi mereka yang sedang berusaha menurunkan berat badan. Padahal, karbohidrat adalah sumber energi utama bagi otak dan sistem saraf pusat. Mari kita luruskan beberapa mitos yang beredar:</p>
            <p><strong>Mitos 1: Karbohidrat pasti bikin gemuk.</strong><br>
            Faktanya, yang membuat gemuk adalah asupan kalori total yang melebihi kebutuhan tubuh (surplus kalori). Karbohidrat kompleks justru membuat Anda kenyang lebih lama.</p>
            <p><strong>Mitos 2: Tidak boleh makan karbohidrat setelah jam 6 sore.</strong><br>
            Faktanya, tubuh tidak memiliki 'jam internal' yang secara magis mengubah karbohidrat menjadi lemak setelah matahari terbenam. Sekali lagi, total kalori harianlah yang menentukan.</p>
            <p><strong>Mitos 3: Semua karbohidrat itu sama.</strong><br>
            Sangat salah. Karbohidrat sederhana (seperti gula pasir, sirup) sangat berbeda dampaknya pada gula darah dibandingkan dengan karbohidrat kompleks (oatmeal, nasi merah, ubi jalar).</p>
            <p>Daripada menghindari karbohidrat sepenuhnya, ahli gizi menyarankan untuk memilih jenis karbohidrat yang tepat dan mengontrol porsinya sesuai pedoman 'Isi Piringku'.</p>
        "
    ],
    4 => [
        "kat" => "Gaya Hidup", "tgl" => "20 Feb 2026", "penulis" => "Tim Edukasi NCC",
        "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=1200", 
        "judul" => "Pentingnya Hidrasi: Berapa Liter Air yang Anda Butuhkan?",
        "konten" => "
            <p>Air adalah komponen utama penyusun tubuh manusia. Kurangnya asupan cairan tidak hanya menyebabkan rasa haus, tetapi juga dapat menurunkan konsentrasi, memicu sakit kepala, hingga mengganggu fungsi ginjal.</p>
            <p>Anjuran minum 8 gelas (sekitar 2 liter) sehari adalah panduan umum yang baik. Namun, kebutuhan cairan sebenarnya sangat individual dan dipengaruhi oleh beberapa faktor:</p>
            <ul>
                <li><strong>Aktivitas Fisik:</strong> Jika Anda berolahraga atau bekerja fisik, kebutuhan air akan meningkat drastis.</li>
                <li><strong>Cuaca:</strong> Berada di lingkungan yang panas dan lembap memaksa tubuh mengeluarkan lebih banyak keringat.</li>
                <li><strong>Kondisi Kesehatan:</strong> Demam, muntah, atau diare mengharuskan Anda mengganti cairan yang hilang dengan cepat.</li>
            </ul>
            <p>Cara paling mudah untuk memantau status hidrasi adalah dengan melihat warna urine. Warna kuning pucat atau jernih menandakan hidrasi yang baik, sedangkan warna kuning pekat atau kecokelatan adalah tanda Anda harus segera minum air.</p>
        "
    ]
];

// Cek apakah ID artikel valid
$resolver = new ArticleDetailResolver($semua_artikel);
$artikel = $resolver->find($id_artikel);
if ($artikel === null) {
    // Jika tidak valid, arahkan kembali ke beranda atau halaman daftar artikel
    header("Location: beranda.php");
    exit();
}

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
    
    /* Article Header */
    .article-header { padding: 40px 0 20px 0; }
    .article-title { font-size: 2.8rem; line-height: 1.2; margin-bottom: 20px; color: #1e293b; }
    .article-meta { display: flex; align-items: center; gap: 20px; font-size: 0.9rem; color: #64748b; margin-bottom: 30px; }
    
    /* Hero Image */
    .article-hero-wrapper { border-radius: 24px; overflow: hidden; height: 500px; margin-bottom: 50px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); position: relative; }
    .article-hero-img { width: 100%; height: 100%; object-fit: cover; }
    
    /* Content Typography */
    .article-content { font-size: 1.15rem; line-height: 1.8; color: #334155; }
    .article-content p { margin-bottom: 25px; }
    .article-content h3 { font-size: 1.8rem; margin: 40px 0 20px; color: #1e293b; }
    .article-content ul, .article-content ol { margin-bottom: 25px; padding-left: 20px; }
    .article-content li { margin-bottom: 10px; }
    .article-content strong { color: #1e293b; font-weight: 700; }
    
    /* Share & Tag */
    .share-section { padding: 30px 0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; margin: 50px 0; display: flex; justify-content: space-between; align-items: center; }
    .btn-social { width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #e2e8f0; color: #475569; transition: 0.3s; margin-left: 10px; }
    .btn-social:hover { background: var(--ncc-primary); color: white; transform: translateY(-3px); }

    /* Related Article Cards (Reusing style from beranda) */
    .edu-card { background: white; border-radius: 20px; border: none; overflow: hidden; transition: all 0.3s ease; display: flex; flex-direction: column; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
    .edu-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(68,127,152,0.1); }
    .edu-img-wrapper { position: relative; height: 180px; overflow: hidden; }
    .edu-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .edu-card:hover .edu-img { transform: scale(1.05); }
    .edu-badge { position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.9); color: var(--ncc-primary); font-weight: 700; padding: 5px 12px; border-radius: 30px; font-size: 0.75rem; backdrop-filter: blur(5px); }

    @media (max-width: 768px) {
        .article-title { font-size: 2rem; }
        .article-hero-wrapper { height: 300px; }
        .article-content { font-size: 1.05rem; }
        .share-section { flex-direction: column; gap: 20px; align-items: flex-start; }
    }
</style>

<div class="container mt-4 pt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="beranda.php" class="text-muted text-decoration-none"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
            <li class="breadcrumb-item"><a href="artikel.php" class="text-muted text-decoration-none">Edukasi</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: var(--ncc-primary); font-weight: 600;"><?= $artikel['kat'] ?></li>
        </ol>
    </nav>
</div>

<section class="article-header container">
    <div class="row justify-content-center">
        <div class="col-lg-9 text-center">
            <span class="badge bg-primary bg-opacity-10 text-primary border rounded-pill px-3 py-2 mb-4" style="font-size: 0.85rem; letter-spacing: 1px;">
                <?= strtoupper($artikel['kat']) ?>
            </span>
            <h1 class="article-title fw-bold"><?= htmlspecialchars($artikel['judul']) ?></h1>
            <div class="article-meta justify-content-center mt-4">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; border: 1px solid #e2e8f0;">
                        <i class="bi bi-person text-secondary"></i>
                    </div>
                    <span class="fw-bold text-dark"><?= htmlspecialchars($artikel['penulis']) ?></span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-calendar3 me-2"></i> <?= $artikel['tgl'] ?>
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-clock me-2"></i> 4 Min Read
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="article-hero-wrapper">
                <img src="<?= $artikel['img'] ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>" class="article-hero-img">
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="article-content">
                <?= $artikel['konten'] ?>
            </div>
            
            <div class="share-section">
                <div>
                    <span class="fw-bold text-dark me-2">Tagar:</span>
                    <span class="badge bg-light text-secondary border px-2 py-1">#<?= str_replace(' ', '', $artikel['kat']) ?></span>
                    <span class="badge bg-light text-secondary border px-2 py-1">#GiziSehat</span>
                    <span class="badge bg-light text-secondary border px-2 py-1">#NCCPolije</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="fw-bold text-dark me-2">Bagikan:</span>
                    <a href="#" class="btn-social" title="Share ke WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="btn-social" title="Share ke Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn-social" title="Salin Link"><i class="bi bi-link-45deg fs-5"></i></a>
                </div>
            </div>

            <div class="p-4 bg-white border rounded-4 d-flex gap-4 align-items-center shadow-sm">
                <div class="flex-shrink-0">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--ncc-primary-light); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: var(--ncc-secondary);">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Ditulis oleh <?= htmlspecialchars($artikel['penulis']) ?></h6>
                    <p class="text-muted small mb-0">Tim Ahli Gizi Profesional dari Nutrition Care Center (NCC) Politeknik Negeri Jember yang berdedikasi memberikan informasi kesehatan berbasis bukti ilmiah.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--ncc-bg-body); border-top: 1px solid #e2e8f0;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h3 class="fw-bold mb-0">Baca Artikel Lainnya</h3>
            <a href="beranda.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold d-none d-md-block">Lihat Semua</a>
        </div>
        
        <div class="row g-4">
            <?php 
            $count = 0;
            foreach($semua_artikel as $key => $art): 
                // Jangan tampilkan artikel yang sedang dibaca
                if($key == $id_artikel) continue;
                if($count >= 3) break; // Tampilkan maksimal 3 terkait
                $count++;
            ?>
            <div class="col-md-4">
                <a href="detail_artikel.php?id=<?= $key ?>" class="text-decoration-none">
                    <div class="edu-card">
                        <div class="edu-img-wrapper">
                            <span class="edu-badge"><?= $art['kat'] ?></span>
                            <img src="<?= $art['img'] ?>" alt="Thumbnail" class="edu-img">
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h6 class="fw-bold text-dark mb-3" style="line-height: 1.5; font-size: 1rem;"><?= $art['judul'] ?></h6>
                            <div class="mt-auto d-flex align-items-center text-muted small border-top pt-3">
                                <i class="bi bi-calendar3 me-2 text-primary"></i> <?= $art['tgl'] ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include '../layouts/footer.php'; ?>
