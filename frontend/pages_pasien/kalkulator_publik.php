<?php
declare(strict_types=1);

require_once '../bootstrap.php';

include '../layouts/header.php';
?>

<style>
    /* Tombol Kembali di Pojok Kiri Atas */
    .btn-kembali-atas {
        color: var(--slate-blue);
        background-color: var(--white);
        border: 2px solid var(--platinum);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .btn-kembali-atas:hover {
        background-color: var(--turquoise);
        color: white;
        border-color: var(--turquoise);
        transform: translateX(-5px);
    }

    /* Hero Section */
    .hero-kalkulator {
        background: linear-gradient(135deg, var(--slate-blue) 0%, #2c3e50 100%);
        padding: 40px 0;
        border-radius: 30px;
        margin-bottom: 30px;
        color: white;
    }

    /* Card Layout Kiri & Kanan (PERBAIKAN BUG OVERLAP) */
    .card-kalkulator {
        background: var(--white);
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid var(--platinum);
        /* height: 100%; <--- INI SUDAH DIHAPUS AGAR TIDAK MENABRAK FOOTER */
    }

    /* Memastikan form di sebelah kiri tetap proporsional */
    .form-kiri-wrapper {
        height: 100%;
    }

    .form-label-ncc {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control-ncc, .form-select-ncc {
        border: 2px solid var(--platinum);
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 0.95rem;
        background-color: #fcfdfe;
        transition: 0.3s;
    }

    .form-control-ncc:focus, .form-select-ncc:focus {
        border-color: var(--turquoise);
        box-shadow: 0 0 0 4px rgba(68, 127, 152, 0.1);
        background-color: white;
    }

    .btn-hitung-kalkulator {
        background-color: var(--slate-blue);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 700;
        font-size: 1.05rem;
        width: 100%;
        transition: 0.3s;
        margin-top: 15px;
    }

    .btn-hitung-kalkulator:hover {
        background-color: var(--turquoise);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(68, 127, 152, 0.2);
    }

    /* Desain Hasil di Sebelah Kanan */
    #hasilKalkulator {
        display: none; 
        animation: fadeInRight 0.5s ease-out;
        width: 100%; /* Memastikan elemen mengambil ruang penuh kolomnya */
    }

    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .box-kalori {
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid var(--platinum);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: var(--white);
        transition: 0.3s;
    }
    .box-kalori:hover { transform: translateY(-3px); }

    .kalori-normal { border-left: 5px solid var(--slate-blue); }
    .kalori-diet { border-left: 5px solid var(--turquoise); background-color: #f0fdfa; }
    .kalori-naik { border-left: 5px solid #f59e0b; background-color: #fffbeb; }

    .angka-kalori {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1;
    }
</style>

<div class="container mt-4 mb-3">
    <a href="beranda.php" class="btn-kembali-atas text-decoration-none">
        <i class="bi bi-arrow-left me-2 fs-5"></i> Kembali ke Beranda
    </a>
</div>

<div class="container mb-5 pb-5">
    
    <section class="hero-kalkulator text-center shadow-sm">
        <div class="container">
            <h2 class="fw-bold mb-2"><i class="bi bi-calculator me-2 text-glacier"></i>Kalkulator Gizi Cerdas</h2>
            <p class="opacity-75 mx-auto mb-0" style="max-width: 600px;">
                Hitung kebutuhan kalori harian Anda untuk berbagai target berat badan.
            </p>
        </div>
    </section>

    <div class="row g-4 mb-5">
        
        <div class="col-lg-6">
            <div class="card-kalkulator form-kiri-wrapper">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-3"><i class="bi bi-person-lines-fill me-2 text-turquoise"></i>Data Fisik Anda</h5>
                
                <form id="formKalkulator">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-ncc">Jenis Kelamin</label>
                            <select class="form-select form-select-ncc" id="jenis_kelamin" required>
                                <option value="" selected disabled>Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label-ncc">Usia (Tahun)</label>
                            <input type="number" class="form-control form-control-ncc" id="usia" min="0" step="1" placeholder="Misal: 25" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label-ncc">Tinggi Badan (cm)</label>
                            <input type="number" class="form-control form-control-ncc" id="tinggi" min="0" step="0.1" placeholder="Misal: 165" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label-ncc">Berat Badan (kg)</label>
                            <input type="number" class="form-control form-control-ncc" id="berat" min="0" step="0.1" placeholder="Misal: 60" required>
                        </div>
                        
                        <div class="col-12 mt-3">
                            <label class="form-label-ncc">Tingkat Aktivitas Fisik</label>
                            <select class="form-select form-select-ncc" id="aktivitas" required>
                                <option value="" selected disabled>Seberapa sering Anda berolahraga?</option>
                                <option value="1.2">Sangat Jarang / Tidak Pernah Olahraga</option>
                                <option value="1.375">Jarang (1-3 hari/minggu)</option>
                                <option value="1.55">Cukup (3-5 hari/minggu)</option>
                                <option value="1.725">Sering (6-7 hari/minggu)</option>
                                <option value="1.9">Sangat Sering (Pekerja fisik berat)</option>
                            </select>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="button" id="btnHitung" class="btn-hitung-kalkulator">
                                Hitung Sekarang <i class="bi bi-arrow-right-circle ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-6 d-flex flex-column gap-4">
            
            <div id="hasilKalkulator">
                <div class="card-kalkulator bg-ice-blue border-turquoise" style="border: 2px solid var(--turquoise);">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3 border-secondary border-opacity-25">
                        <div>
                            <p class="text-muted small fw-bold mb-0">Skor BMI Anda</p>
                            <h3 class="fw-bold text-dark mb-0" id="hasilBMI">0.0</h3>
                        </div>
                        <div class="text-end">
                            <p class="text-muted small fw-bold mb-0">Status Gizi</p>
                            <span class="badge bg-slate-blue fs-6 rounded-pill" id="hasilKategori">-</span>
                        </div>
                    </div>

                    <h6 class="fw-bold text-slate-blue mb-3">Target Kalori Harian (Pilih Salah Satu):</h6>

                    <div class="box-kalori kalori-normal shadow-sm">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Pertahankan Berat</h6>
                            <p class="small text-muted mb-0">Menjaga berat badan saat ini.</p>
                        </div>
                        <div class="text-end text-slate-blue">
                            <span class="angka-kalori" id="kaloriNormal">0</span><br>
                            <span class="small fw-bold">Kkal/hari</span>
                        </div>
                    </div>

                    <div class="box-kalori kalori-diet shadow-sm">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Diet (Turun Berat)</h6>
                            <p class="small text-muted mb-0" id="pesanDiet">Defisit 500 kalori/hari.</p>
                        </div>
                        <div class="text-end text-turquoise">
                            <span class="angka-kalori" id="kaloriDiet">0</span><br>
                            <span class="small fw-bold">Kkal/hari</span>
                        </div>
                    </div>

                    <div class="box-kalori kalori-naik shadow-sm">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Naikkan Berat Badan</h6>
                            <p class="small text-muted mb-0">Surplus 500 kalori/hari.</p>
                        </div>
                        <div class="text-end" style="color: #d97706;">
                            <span class="angka-kalori" id="kaloriNaik">0</span><br>
                            <span class="small fw-bold">Kkal/hari</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-kalkulator w-100" id="infoMedisKanan">
                <div class="d-flex align-items-center mb-3 border-bottom pb-3">
                    <i class="bi bi-info-circle text-turquoise fs-3 me-3"></i>
                    <h5 class="fw-bold text-dark mb-0">Informasi Medis</h5>
                </div>
                <p class="text-muted small mb-3"><i class="bi bi-check2-circle text-turquoise me-2"></i> <strong>BMI (Body Mass Index)</strong> mengukur status berat badan ideal berdasarkan tinggi tubuh.</p>
                <p class="text-muted small mb-0"><i class="bi bi-check2-circle text-turquoise me-2"></i> Kebutuhan kalori dihitung menggunakan standar medis <strong>Mifflin-St Jeor Equation</strong> dan telah disesuaikan dengan ambang batas aman WHO.</p>
            </div>

        </div>

    </div> </div> <script>
    document.getElementById('btnHitung').addEventListener('click', function() {
        let jk = document.getElementById('jenis_kelamin').value;
        let usia = parseFloat(document.getElementById('usia').value);
        let tinggi = parseFloat(document.getElementById('tinggi').value);
        let berat = parseFloat(document.getElementById('berat').value);
        let aktivitas = parseFloat(document.getElementById('aktivitas').value);

        if(!jk || isNaN(usia) || isNaN(tinggi) || isNaN(berat) || isNaN(aktivitas)) {
            alert("Lengkapi semua data fisik di sebelah kiri terlebih dahulu.");
            return;
        }

        if (usia <= 0 || tinggi <= 0 || berat <= 0) {
            alert("Usia, tinggi badan, dan berat badan tidak boleh bernilai nol atau minus.");
            return;
        }

        if (tinggi < 3) {
            tinggi = tinggi * 100;
        }

        let tinggiM = tinggi / 100;
        let bmi = berat / (tinggiM * tinggiM);
        let kategori = "";

        if (bmi < 18.5) { kategori = "Kurus (Underweight)"; } 
        else if (bmi < 25) { kategori = "Normal (Ideal)"; } 
        else if (bmi < 30) { kategori = "Gemuk (Overweight)"; } 
        else { kategori = "Obesitas"; }

        let bmr = 0;
        if (jk === 'L') {
            bmr = (10 * berat) + (6.25 * tinggi) - (5 * usia) + 5;
        } else {
            bmr = (10 * berat) + (6.25 * tinggi) - (5 * usia) - 161;
        }
        bmr = Math.max(0, bmr);

        let tdee = Math.max(0, bmr * aktivitas); 
        
        let kaloriDiet = Math.max(0, tdee - 500); 
        let batasAman = (jk === 'L') ? 1500 : 1200; 
        
        let pesanDietInfo = "Defisit 500 kalori/hari.";
        if (kaloriDiet < batasAman) {
            kaloriDiet = batasAman;
            pesanDietInfo = "Dibatasi ke batas aman minimum medis.";
        }

        let kaloriNaik = Math.max(0, tdee + 500);

        document.getElementById('hasilBMI').innerText = bmi.toFixed(1);
        document.getElementById('hasilKategori').innerText = kategori;
        
        document.getElementById('kaloriNormal').innerText = Math.round(tdee).toLocaleString('id-ID');
        document.getElementById('kaloriDiet').innerText = Math.round(kaloriDiet).toLocaleString('id-ID');
        document.getElementById('pesanDiet').innerText = pesanDietInfo;
        document.getElementById('kaloriNaik').innerText = Math.round(kaloriNaik).toLocaleString('id-ID');

        document.getElementById('hasilKalkulator').style.display = 'block';
        window.scrollTo({ top: 100, behavior: 'smooth' });
    });
</script>

<?php include '../layouts/footer.php'; ?>
