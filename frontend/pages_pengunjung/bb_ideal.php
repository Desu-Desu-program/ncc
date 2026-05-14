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
    .bb-hero {
        background: linear-gradient(135deg, #324b5c 0%, #447f98 100%);
        padding: 40px 0;
        border-radius: 30px;
        margin-bottom: 30px;
        color: white;
    }
    
    /* Card Layout (Tanpa height 100% agar tidak menabrak footer) */
    .card-bb {
        background: var(--white);
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid var(--platinum);
    }
    
    .form-label-ncc { 
        font-weight: 600; 
        font-size: 0.9rem; 
        margin-bottom: 8px; 
        color: #2d3436;
    }
    
    .form-control-ncc {
        border: 2px solid var(--platinum);
        border-radius: 10px;
        padding: 12px 15px;
        background-color: #fcfdfe;
        transition: 0.3s;
    }
    
    .form-control-ncc:focus { 
        border-color: var(--turquoise); 
        box-shadow: 0 0 0 4px rgba(68, 127, 152, 0.1); 
        background-color: white;
    }
    
    .input-group-text {
        background-color: #bad6e3;
        color: #324b5c;
        border: 2px solid var(--platinum);
        border-left: none;
        font-weight: 600;
    }

    .btn-hitung-bb {
        background-color: #324b5c;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 700;
        width: 100%;
        transition: 0.3s;
    }
    .btn-hitung-bb:hover { 
        background-color: #447f98; 
        transform: translateY(-2px); 
        box-shadow: 0 8px 20px rgba(68, 127, 152, 0.2);
    }

    .result-value-bb {
        font-size: 3.5rem;
        font-weight: 800;
        color: #447f98;
        line-height: 1;
    }
    
    .status-badge {
        font-size: 0.9rem;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 15px;
    }

    /* Animasi Hasil */
    #box-hasil-bb { 
        display: none; 
        animation: fadeInRight 0.5s ease-out; 
    }
    
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div class="container mt-4 mb-3">
    <a href="beranda.php" class="btn-kembali-atas text-decoration-none">
        <i class="bi bi-arrow-left me-2 fs-5"></i> Kembali ke Beranda
    </a>
</div>

<div class="container mb-5 pb-5">
    
    <section class="bb-hero text-center shadow-sm">
        <div class="container">
            <h2 class="fw-bold mb-2"><i class="bi bi-person-check-fill me-2" style="color: #bad6e3;"></i>Target Berat Badan Ideal</h2>
            <p class="opacity-75 mx-auto mb-0" style="max-width: 600px;">
                Ketahui kondisi berat badan Anda saat ini dan target ideal menurut standar medis.
            </p>
        </div>
    </section>

    <div class="row g-4 mb-5">
        
        <div class="col-lg-5">
            <div class="card-bb h-100">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-3"><i class="bi bi-ui-checks me-2 text-turquoise"></i>Masukkan Data Fisik</h5>
                
                <form id="form-bb">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-ncc">Jenis Kelamin</label>
                            <select class="form-select form-control-ncc" id="jk_bb" required>
                                <option value="" selected disabled>Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        
                        <div class="col-12 mt-3">
                            <label class="form-label-ncc">Tinggi Badan</label>
                            <div class="input-group">
                                <input type="number" class="form-control form-control-ncc border-end-0" id="tinggi_bb" min="0" step="0.1" placeholder="Misal: 165" required>
                                <span class="input-group-text rounded-end">cm</span>
                            </div>
                        </div>
                        
                        <div class="col-12 mt-3">
                            <label class="form-label-ncc">Berat Badan Saat Ini</label>
                            <div class="input-group">
                                <input type="number" class="form-control form-control-ncc border-end-0" id="berat_bb" min="0" step="0.1" placeholder="Misal: 65" required>
                                <span class="input-group-text rounded-end">kg</span>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="button" id="btn-hitung-bb" class="btn-hitung-bb">
                                Cek Kondisi & Target <i class="bi bi-arrow-right-circle ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-7 d-flex flex-column gap-4">
            
            <div id="box-info-bb" class="card-bb text-center d-flex flex-column justify-content-center align-items-center h-100" style="background-color: #e4f1f7; border-color: #bad6e3;">
                <i class="bi bi-info-circle text-slate-blue mb-3" style="font-size: 3.5rem;"></i>
                <h5 class="fw-bold text-slate-blue">Pentingnya Berat Ideal</h5>
                <p class="text-muted small mb-0" style="line-height: 1.8; max-width: 400px;">
                    Menjaga berat badan dalam rentang ideal bukan hanya soal penampilan, tapi investasi jangka panjang untuk mencegah risiko penyakit degeneratif.
                </p>
            </div>

            <div id="box-hasil-bb" class="card-bb text-center w-100" style="border: 2px solid #447f98;">
                <div class="bg-ice-blue text-turquoise rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 70px; height: 70px;">
                    <i class="bi bi-bullseye" style="font-size: 2.2rem;"></i>
                </div>
                
                <h6 class="fw-bold text-dark mb-1">Target Berat Badan Ideal Anda:</h6>
                <div class="result-value-bb mb-1" id="hasil-angka-bb">0</div>
                <h6 class="text-muted fw-bold mb-4">Kilogram</h6>

                <div class="p-4 rounded-4 mb-4 text-start shadow-sm" style="background-color: #f8fbfc; border: 1px solid #e2e8f0;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fw-bold">Status Saat Ini:</span>
                        <span id="hasil-status-bb" class="badge bg-secondary rounded-pill px-3 py-2">Belum Dihitung</span>
                    </div>
                    <hr class="opacity-25 my-3">
                    <p class="text-dark mb-0 mt-2" id="hasil-saran-bb" style="line-height: 1.6;"><i class="bi bi-chat-right-quote text-turquoise me-2"></i>Saran akan muncul di sini.</p>
                </div>

                <a href="../login.php" class="btn btn-outline-primary w-100 fw-bold rounded-pill py-2">
                    <i class="bi bi-calendar-heart me-2"></i> Konsultasi Program Diet Bersama Ahli
                </a>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('btn-hitung-bb').addEventListener('click', function() {
        const jk = document.getElementById('jk_bb').value;
        let tinggi = parseFloat(document.getElementById('tinggi_bb').value);
        const beratSekarang = parseFloat(document.getElementById('berat_bb').value);
        
        if(!jk || isNaN(tinggi) || isNaN(beratSekarang)) {
            alert("Harap lengkapi semua data fisik di sebelah kiri!");
            return;
        }

        if (tinggi <= 0 || beratSekarang <= 0) {
            alert("Tinggi badan dan berat badan tidak boleh bernilai nol atau minus.");
            return;
        }

        // Auto Koreksi Tinggi (jika user ketik pakai format meter, misal 1.65)
        if (tinggi < 3) { 
            tinggi = tinggi * 100; 
        }
        
        // 1. Hitung BB Ideal (Rumus Broca)
        let bbIdeal = 0;
        if(jk === 'L') {
            bbIdeal = (tinggi - 100) - ((tinggi - 100) * 0.10);
        } else {
            bbIdeal = (tinggi - 100) - ((tinggi - 100) * 0.15);
        }
        bbIdeal = Math.max(0, bbIdeal);
        
        // 2. Cek Kondisi (BMI) untuk menentukan status saat ini
        const tinggiM = tinggi / 100;
        const bmi = beratSekarang / (tinggiM * tinggiM);
        let status = "";
        let badgeClass = "";
        
        if (bmi < 18.5) {
            status = "Kurus (Underweight)"; badgeClass = "bg-warning text-dark";
        } else if (bmi < 25) {
            status = "Normal (Ideal)"; badgeClass = "bg-success text-white";
        } else if (bmi < 30) {
            status = "Berat Berlebih (Overweight)"; badgeClass = "bg-warning text-dark";
        } else {
            status = "Obesitas"; badgeClass = "bg-danger text-white";
        }

        // 3. Hitung Selisih untuk memberikan saran spesifik
        const selisih = beratSekarang - bbIdeal;
        let saran = "";
        
        // Toleransi selisih ideal adalah +/- 2 kg
        if(selisih > 2) {
            saran = `Fokus pada defisit kalori dan olahraga teratur. Anda dianjurkan untuk menurunkan berat badan sekitar <b>${selisih.toFixed(1)} kg</b> secara bertahap untuk mencapai target ideal medis.`;
        } else if(selisih < -2) {
            saran = `Tingkatkan asupan kalori bernutrisi dan latihan beban ringan. Anda dianjurkan untuk menaikkan massa tubuh sekitar <b>${Math.abs(selisih).toFixed(1)} kg</b>.`;
        } else {
            saran = `Luar biasa! Berat badan Anda saat ini sudah sangat ideal. Pertahankan pola makan bergizi dan gaya hidup sehat Anda.`;
        }

        // 4. Tampilkan Hasil ke Layar
        document.getElementById('hasil-angka-bb').innerText = bbIdeal.toFixed(1);
        
        const elStatus = document.getElementById('hasil-status-bb');
        elStatus.innerText = status;
        elStatus.className = "badge rounded-pill px-3 py-2 " + badgeClass;
        
        document.getElementById('hasil-saran-bb').innerHTML = `<i class="bi bi-chat-right-quote text-turquoise me-2"></i>` + saran;

        // Hilangkan kotak info awal, munculkan kotak hasil
        document.getElementById('box-info-bb').style.display = 'none';
        document.getElementById('box-hasil-bb').style.display = 'block';

        // Gulir layar ke hasil agar terlihat nyaman di HP
        window.scrollTo({ top: 150, behavior: 'smooth' });
    });
</script>

<?php include '../layouts/footer.php'; ?>
