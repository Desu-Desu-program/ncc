<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class PatientReservationPage
{
    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function render(): void
    {
        $this->guard();
        $patientName = (string) ($_SESSION['nama'] ?? 'Pasien');
        $schedules = $this->getAvailableSchedules();

        include '../layouts/header.php';
        ?>
        <style>
            :root {
                --ncc-turquoise: #447f98;
                --ncc-slate: #324b5c;
                --ncc-ice: #e4f1f7;
                --ncc-glacier: #8ab4f8;
                --ncc-platinum: #e5e7eb;
            }

            .reservasi-hero { 
                background: linear-gradient(135deg, var(--ncc-ice) 0%, #ffffff 100%); 
                padding: 60px 0 100px 0; 
                border-bottom: 1px solid var(--ncc-platinum); 
            }
            
            /* TOMBOL KEMBALI */
            .btn-back-ncc { background: white; color: var(--ncc-slate); font-weight: 600; transition: all 0.3s; }
            .btn-back-ncc:hover { background: var(--ncc-slate); color: white; border-color: var(--ncc-slate); }

            /* WRAPPER KEDUA CARD AGAR SEJAJAR & OVERLAP KE ATAS */
            .reservation-wrapper { 
                margin-top: -70px; 
                position: relative; 
                z-index: 10; 
            }

            /* INFO CARD LAYOUT BARU */
            .info-card { 
                background: linear-gradient(145deg, var(--ncc-slate) 0%, #1a2a36 100%); 
                color: white; 
                border-radius: 20px; 
                padding: 40px; 
                height: 100%; 
                box-shadow: 0 15px 35px rgba(50, 75, 92, 0.2); 
                position: relative;
                overflow: hidden;
            }
            .info-card::before {
                content: ''; position: absolute; top: -50px; right: -50px; width: 180px; height: 180px;
                background: radial-gradient(circle, rgba(138, 180, 248, 0.1) 0%, transparent 70%); border-radius: 50%;
            }
            .info-card h4 { color: var(--ncc-glacier); font-weight: 700; position: relative; z-index: 2; }
            
            /* KOTAK FITUR DI DALAM INFO CARD */
            .info-feature {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                padding: 16px;
                border-radius: 14px;
                margin-bottom: 16px;
                display: flex;
                align-items: flex-start;
                gap: 15px;
                transition: transform 0.3s;
                position: relative;
                z-index: 2;
            }
            .info-feature:hover { transform: translateX(5px); background: rgba(255, 255, 255, 0.08); }
            
            .feature-icon {
                width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.2rem;
            }
            .feature-icon.primary { background: rgba(138, 180, 248, 0.15); color: var(--ncc-glacier); }
            .feature-icon.warning { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
            .feature-icon.success { background: rgba(32, 201, 151, 0.15); color: #20c997; }

            /* FORM CARD */
            .form-reservasi-card { 
                background: white; border-radius: 20px; padding: 40px; height: 100%;
                box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid var(--ncc-platinum); 
            }
            .step-indicator { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
            .step-circle { width: 40px; height: 40px; border-radius: 50%; background-color: var(--ncc-turquoise); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
            
            /* FORM INPUT STYLING */
            .form-label-ncc { font-weight: 600; color: var(--ncc-slate); font-size: 0.9rem; margin-bottom: 8px; }
            .form-control-ncc { border: 2px solid var(--ncc-platinum); border-radius: 12px; padding: 12px 15px; font-size: 0.95rem; transition: all 0.3s; background-color: #fcfdfe; }
            .form-control-ncc:focus { border-color: var(--ncc-turquoise); box-shadow: 0 0 0 4px rgba(68, 127, 152, 0.1); background-color: white; }
            .btn-submit-reservasi { background-color: var(--ncc-turquoise); color: white; border: none; border-radius: 12px; padding: 15px; font-weight: 700; font-size: 1.05rem; width: 100%; transition: 0.3s; }
            .btn-submit-reservasi:hover { background-color: var(--ncc-slate); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(50, 75, 92, 0.2); }

            /* PENYESUAIAN KHUSUS LAYAR HP (MOBILE RESPONSIVE) */
            @media (max-width: 991px) {
                .reservasi-hero { padding: 40px 0 60px 0; }
                .reservation-wrapper { margin-top: -30px; }
                .info-card { padding: 25px; border-radius: 20px; }
                .form-reservasi-card { padding: 25px; border-radius: 20px; }
                .info-feature { padding: 12px; gap: 12px; }
                .feature-icon { width: 36px; height: 36px; font-size: 1rem; }
            }
        </style>

        <section class="reservasi-hero">
            <div class="container text-center position-relative">
                
                <!-- Tombol Kembali (Tampil di Desktop) -->
                <a href="beranda.php" class="btn btn-back-ncc btn-sm rounded-pill position-absolute top-0 start-0 border shadow-sm d-none d-md-flex align-items-center px-3 py-2">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                </a>

                <h2 class="fw-bold text-dark mb-3 pt-4 pt-md-0">Buat Janji Temu Konsultasi Gizi</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Pilih jadwal yang sesuai dengan waktu luang Anda. Ahli gizi kami siap membantu merencanakan pola makan terbaik untuk kesehatan Anda.
                </p>

                <!-- Tombol Kembali (Tampil di Mobile) -->
                <div class="mt-4 d-md-none">
                    <a href="beranda.php" class="btn btn-back-ncc border shadow-sm btn-sm rounded-pill px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>

            </div>
        </section>

        <section class="mb-5 pb-5">
            <div class="container reservation-wrapper">
                <div class="row g-4 align-items-stretch">
                    
                    <!-- KARTU INFORMASI (KIRI) -->
                    <div class="col-lg-4">
                        <div class="info-card">
                            <h4 class="mb-2">Informasi Layanan</h4>
                            <p class="opacity-75 mb-4 small" style="line-height: 1.6;">Layanan konsultasi gizi Tefa NCC menyesuaikan ketersediaan Ahli Gizi. Ikuti panduan berikut:</p>

                            <!-- Fitur 1 -->
                            <div class="info-feature">
                                <div class="feature-icon primary"><i class="bi bi-calendar2-check-fill"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-1" style="font-size: 0.9rem;">Pilih Jadwal</h6>
                                    <span class="small opacity-75">Jadwal di formulir terhubung langsung dengan ketersediaan klinik.</span>
                                </div>
                            </div>

                            <!-- Fitur 2 -->
                            <div class="info-feature">
                                <div class="feature-icon warning"><i class="bi bi-shield-lock-fill"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-1" style="font-size: 0.9rem;">Sistem Booking</h6>
                                    <span class="small opacity-75">Sistem akan mengunci jadwal yang Anda pilih agar tidak direbut pasien lain.</span>
                                </div>
                            </div>

                            <!-- Fitur 3 -->
                            <div class="info-feature">
                                <div class="feature-icon success"><i class="bi bi-chat-heart-fill"></i></div>
                                <div>
                                    <h6 class="fw-bold text-white mb-1" style="font-size: 0.9rem;">Layanan Interaktif</h6>
                                    <span class="small opacity-75">Sampaikan keluhan awal Anda secara spesifik agar Dietisien dapat bersiap.</span>
                                </div>
                            </div>

                            <!-- Kontak Bantuan -->
                            <hr class="border-light opacity-25 my-4">
                            <div class="d-flex align-items-center gap-3 position-relative z-index-2">
                                <i class="bi bi-headset fs-2 text-white opacity-50"></i>
                                <div>
                                    <p class="mb-0 small fw-bold text-white">Butuh bantuan?</p>
                                    <p class="mb-0 small opacity-75">Hubungi Admin Laboratorium Tefa NCC</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU FORMULIR (KANAN) -->
                    <div class="col-lg-8">
                        <div class="form-reservasi-card">
                            <div class="step-indicator">
                                <div class="step-circle">1</div>
                                <h5 class="fw-bold text-dark mb-0">Formulir Pendaftaran</h5>
                            </div>

                            <form action="proses_reservasi.php" method="POST">
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label class="form-label-ncc">Nama Lengkap Pasien</label>
                                        <input type="text" class="form-control form-control-ncc bg-light" value="<?= htmlspecialchars($patientName); ?>" readonly>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="id_jadwal" class="form-label-ncc">Pilih Jadwal & Sesi Tersedia <span class="text-danger">*</span></label>
                                        <select class="form-select form-control-ncc" id="id_jadwal" name="id_jadwal" required>
                                            <option value="" selected disabled>-- Menampilkan Jadwal Kosong --</option>
                                            <?php if ($schedules === []): ?>
                                                <option value="" disabled>Maaf, belum ada jadwal yang tersedia saat ini.</option>
                                            <?php else: ?>
                                                <?php foreach ($schedules as $schedule): ?>
                                                    <option value="<?= (int) $schedule['id_jadwal']; ?>">
                                                        <?= htmlspecialchars($this->formatScheduleLabel($schedule)); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <small class="text-muted" style="font-size: 0.75rem;">Jadwal yang sudah dibooking pasien lain otomatis hilang dari daftar.</small>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="tujuan" class="form-label-ncc">Tujuan Konsultasi <span class="text-danger">*</span></label>
                                        <select class="form-select form-control-ncc" id="tujuan" name="tujuan_konsultasi" required>
                                            <option value="" selected disabled>-- Pilih Tujuan Utama --</option>
                                            <option value="Penurunan Berat Badan">Penurunan Berat Badan (Diet)</option>
                                            <option value="Peningkatan Berat Badan">Peningkatan Berat Badan</option>
                                            <option value="Manajemen Penyakit">Manajemen Penyakit (Diabetes, Hipertensi, dll)</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="keluhan" class="form-label-ncc">Keluhan / Catatan Tambahan</label>
                                        <textarea class="form-control form-control-ncc" id="keluhan" name="keluhan" rows="3" placeholder="Ceritakan keluhan spesifik yang Anda alami..."></textarea>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn-submit-reservasi">
                                            <i class="bi bi-send-check me-2"></i> Ajukan Reservasi Sekarang
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <?php
        include '../layouts/footer.php';
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::alertAndRedirect('Akses ditolak. Halaman ini khusus untuk pasien terdaftar.', '../login.php');
        }
    }

    private function getAvailableSchedules(): array
    {
        $query = "
            SELECT j.id_jadwal, j.tanggal, j.jam_mulai, j.jam_selesai, j.id_ahli_gizi, a.nama_ahli_gizi
            FROM jadwal_praktek j
            JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
            WHERE j.status_jadwal = 'Tersedia'
              AND j.tanggal >= CURDATE()
            ORDER BY j.tanggal ASC, j.jam_mulai ASC
        ";

        $result = $this->connection->query($query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    private function formatScheduleLabel(array $schedule): string
    {
        $date = date('d M Y', strtotime((string) $schedule['tanggal']));
        $start = date('H:i', strtotime((string) $schedule['jam_mulai']));
        $end = date('H:i', strtotime((string) $schedule['jam_selesai']));

        return sprintf('%s | %s - %s (Oleh: %s)', $date, $start, $end, (string) $schedule['nama_ahli_gizi']);
    }
}

(new PatientReservationPage($koneksi, new SessionManager()))->render();