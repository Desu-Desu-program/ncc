<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Repositories\AdminRepository;
use Ncc\Services\AdminService;

include '../layouts/header_admin.php';

$adminService = new AdminService(new AdminRepository($koneksi));

try {
    if (isset($_GET['kirim_ke_pasien'])) {
        $adminService->markReportAsSent((int) ($_GET['id'] ?? 0));
        echo "<script>alert('Laporan resmi telah dikirim ke pasien!'); window.location.href='laporan_hasil.php';</script>";
        exit();
    }
} catch (Throwable $exception) {
    echo "<script>alert(" . json_encode($exception->getMessage()) . "); window.location.href='laporan_hasil.php';</script>";
    exit();
}

$reports = $adminService->getReports();
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Validasi & Pengiriman Hasil Gizi</h5>
        <p class="text-muted small mb-0">Tinjau laporan dan lampiran dari Ahli Gizi sebelum diteruskan kepada pasien.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">ID & DIBUAT PADA</th>
                        <th class="py-3 text-muted small fw-bold">PASIEN & SESI</th>
                        <th class="py-3 text-muted small fw-bold text-center">DETAIL LAPORAN</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS DISTRIBUSI</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-center">AKSI ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($reports) === 0) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted small">
                                <i class="bi bi-folder-x d-block fs-1 opacity-25 mb-2"></i>
                                Belum ada laporan masuk dari Ahli Gizi.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($reports as $row) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">#H-<?= $row['id_hasil']; ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= isset($row['tanggal_update']) ? date('d/m/Y', strtotime($row['tanggal_update'])) : 'Baru'; ?>
                                </div>
                            </td>
                            <td>
                                <!-- Tambahkan ID untuk diambil JS -->
                                <div class="fw-bold small text-dark" id="nama_pasien_<?= $row['id_hasil']; ?>"><?= htmlspecialchars($row['nama_pasien']); ?></div>
                                <div class="text-primary" style="font-size: 0.75rem;" id="nama_ahli_gizi_<?= $row['id_hasil']; ?>">Dietisien: <?= htmlspecialchars($row['nama_ahli_gizi']); ?></div>
                                
                                <?php if (!empty($row['tanggal_reservasi'])) : ?>
                                    <div class="text-success mt-1 fw-bold" style="font-size: 0.7rem; background: #e4f1f7; display: inline-block; padding: 2px 8px; border-radius: 4px;" id="tanggal_sesi_<?= $row['id_hasil']; ?>">
                                        <i class="bi bi-calendar2-check me-1"></i>Sesi: <?= date('d M Y', strtotime($row['tanggal_reservasi'])); ?>
                                    </div>
                                <?php else : ?>
                                    <div class="text-danger mt-1 fw-bold" style="font-size: 0.7rem; background: #fce8e6; display: inline-block; padding: 2px 8px; border-radius: 4px;">
                                        <i class="bi bi-exclamation-circle me-1"></i>Sesi Lama (Tidak Terhubung)
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-pill border px-3 fw-bold text-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_hasil']; ?>">
                                    <i class="bi bi-file-earmark-medical text-primary me-1"></i> Buka Detail
                                    <?php if(!empty($row['file_lampiran'])): ?>
                                        <i class="bi bi-paperclip text-danger ms-1" title="Terdapat Lampiran File"></i>
                                    <?php endif; ?>
                                </button>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status_laporan'] == 'Terkirim') : ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small">
                                        <i class="bi bi-check-all me-1"></i> Sudah di Pasien
                                    </span>
                                <?php else : ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill small text-dark">
                                        <i class="bi bi-envelope-exclamation me-1"></i> Siap Kirim
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-center">
                                <?php if ($row['status_laporan'] != 'Terkirim') : ?>
                                    <a href="?kirim_ke_pasien=true&id=<?= $row['id_hasil']; ?>" 
                                       class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm" 
                                       onclick="return confirm('Apakah Anda yakin data sudah benar dan siap dikirim ke pasien?')">
                                        <i class="bi bi-send me-1"></i> Kirim Sekarang
                                    </a>
                                <?php else : ?>
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" disabled><i class="bi bi-check2"></i> Terkirim</button>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalDetail<?= $row['id_hasil']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 rounded-4 shadow-lg">
                                    <div class="modal-header border-0 pb-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle text-primary"><i class="bi bi-clipboard2-pulse fs-5"></i></div>
                                            <h6 class="fw-bold mb-0 text-dark">Tinjauan Hasil Konsultasi</h6>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        
                                        <h6 class="text-primary fw-bold mb-2 small text-uppercase">Kesimpulan Dietisien:</h6>
                                        <div class="p-3 bg-light rounded-4 mb-4 border-start border-primary border-4">
                                            <!-- Tambahkan ID untuk diambil JS -->
                                            <p id="teks_kesimpulan_<?= $row['id_hasil']; ?>" class="mb-0 text-dark small" style="line-height: 1.6; white-space: pre-wrap;"><?= htmlspecialchars($row['kesimpulan']); ?></p>
                                        </div>

                                        <h6 class="text-primary fw-bold mb-2 small text-uppercase">Dokumen Lampiran:</h6>
                                        <?php if (!empty($row['file_lampiran'])) : 
                                            $file_path = "../assets/dokumen_hasil/" . $row['file_lampiran'];
                                            $ext = strtolower(pathinfo($row['file_lampiran'], PATHINFO_EXTENSION));
                                        ?>
                                            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) : ?>
                                                <div class="text-center bg-light p-2 rounded-4 border">
                                                    <!-- Tambahkan ID untuk diambil JS -->
                                                    <img id="img_lampiran_<?= $row['id_hasil']; ?>" src="<?= $file_path ?>" class="img-fluid rounded-3" alt="Lampiran Gizi" style="max-height: 350px; object-fit: contain;">
                                                </div>
                                                <div class="text-center mt-3">
                                                    <a href="<?= $file_path ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-4">
                                                        <i class="bi bi-arrows-fullscreen me-1"></i> Buka Ukuran Penuh
                                                    </a>
                                                </div>
                                            <?php else : ?>
                                                <div class="p-4 bg-light rounded-4 border text-center">
                                                    <i class="bi bi-file-earmark-pdf-fill text-danger mb-2" style="font-size: 3rem;"></i>
                                                    <!-- Tambahkan flag ID untuk file non-gambar -->
                                                    <p id="pdf_lampiran_<?= $row['id_hasil']; ?>" class="mb-3 fw-bold text-dark small"><?= htmlspecialchars($row['file_lampiran']) ?></p>
                                                    <a href="<?= $file_path ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                                        <i class="bi bi-download me-1"></i> Unduh / Buka Dokumen
                                                    </a>
                                                    <div class="alert alert-warning mt-3 small text-start mb-0">
                                                        <i class="bi bi-info-circle me-1"></i> Lampiran berformat dokumen (PDF/Word) harus dicetak secara terpisah.
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <div class="text-center p-4 border border-dashed rounded-4 bg-light text-muted small">
                                                <i class="bi bi-file-earmark-x fs-2 d-block mb-2 opacity-50"></i>
                                                Ahli Gizi tidak menyertakan dokumen lampiran pada sesi ini.
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                    <div class="modal-footer border-0 bg-light rounded-bottom-4 py-3 d-flex justify-content-between">
                                        <!-- Tombol Cetak Baru -->
                                        <button type="button" class="btn btn-success rounded-pill px-4 fw-bold" onclick="cetakLaporan(<?= $row['id_hasil']; ?>)">
                                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                                        </button>
                                        <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup Pratinjau</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK FUNGSI CETAK -->
<script>
function cetakLaporan(id_hasil) {
    // 1. Ambil data teks dari halaman
    const namaPasien = document.getElementById('nama_pasien_' + id_hasil).innerText;
    const namaAhliGizi = document.getElementById('nama_ahli_gizi_' + id_hasil).innerText.replace('Dietisien: ', '');
    const kesimpulan = document.getElementById('teks_kesimpulan_' + id_hasil).innerText;
    
    let infoSesi = "Sesi Lama";
    const elemenSesi = document.getElementById('tanggal_sesi_' + id_hasil);
    if(elemenSesi) infoSesi = elemenSesi.innerText;

    // 2. Ambil gambar lampiran (jika ada dan berformat gambar)
    let lampiranHtml = '';
    const imgElement = document.getElementById('img_lampiran_' + id_hasil);
    const pdfElement = document.getElementById('pdf_lampiran_' + id_hasil);
    
    if (imgElement) {
        lampiranHtml = `
            <div class="lampiran-section">
                <h4>Lampiran Dokumen Visual:</h4>
                <img src="${imgElement.src}" alt="Lampiran">
            </div>
        `;
    } else if (pdfElement) {
        lampiranHtml = `
            <div class="lampiran-section" style="border: 1px dashed #999; padding: 15px; text-align: center;">
                <p><i>Catatan: Terdapat lampiran berupa dokumen/PDF (${pdfElement.innerText}) yang terlampir pada sistem. Harap cetak dokumen tersebut secara terpisah jika diperlukan.</i></p>
            </div>
        `;
    }

    // 3. Buat jendela cetak baru dengan styling kop surat Nutrition Care Center
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    
    // Tulis HTML ke jendela baru
    printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Cetak Hasil - ${namaPasien}</title>
            <style>
                body {
                    font-family: 'Arial', sans-serif;
                    color: #222;
                    line-height: 1.6;
                    padding: 30px;
                    max-width: 800px;
                    margin: 0 auto;
                }
                .kop-surat {
                    text-align: center;
                    border-bottom: 3px solid #2d3436;
                    padding-bottom: 15px;
                    margin-bottom: 25px;
                }
                .kop-surat h2 { margin: 0 0 5px 0; color: #447f98; }
                .kop-surat p { margin: 0; font-size: 14px; }
                .info-pasien {
                    margin-bottom: 20px;
                }
                .info-pasien table {
                    width: 100%;
                    font-size: 14px;
                }
                .info-pasien td { padding: 4px 0; }
                .section-title {
                    background-color: #f0f0f0;
                    padding: 8px 12px;
                    font-weight: bold;
                    margin-bottom: 15px;
                    border-left: 4px solid #447f98;
                }
                .kesimpulan-content {
                    white-space: pre-wrap; /* Mempertahankan enter/baris baru dari database */
                    margin-bottom: 30px;
                    padding: 0 10px;
                }
                .lampiran-section {
                    margin-top: 30px;
                    page-break-inside: avoid; /* Mencegah gambar terpotong di tengah halaman */
                }
                .lampiran-section img {
                    max-width: 100%;
                    max-height: 600px;
                    display: block;
                    margin: 10px auto;
                    border: 1px solid #ddd;
                }
                .ttd-section {
                    margin-top: 50px;
                    text-align: right;
                    page-break-inside: avoid;
                }
                .ttd-section p { margin: 5px 0; }
                .ttd-space { height: 80px; }
            </style>
        </head>
        <body>
            <div class="kop-surat">
                <h2>NUTRITION CARE CENTER (NCC)</h2>
                <p><strong>Politeknik Negeri Jember</strong></p>
                <p>Jl. Mastrip PO BOX 164, Jember | Email: ncc@polije.ac.id</p>
            </div>

            <div class="info-pasien">
                <table>
                    <tr>
                        <td width="20%"><strong>No. Registrasi</strong></td>
                        <td width="2%">:</td>
                        <td>#H-${id_hasil}</td>
                    </tr>
                    <tr>
                        <td><strong>Nama Pasien</strong></td>
                        <td>:</td>
                        <td>${namaPasien}</td>
                    </tr>
                    <tr>
                        <td><strong>Ahli Gizi</strong></td>
                        <td>:</td>
                        <td>${namaAhliGizi}</td>
                    </tr>
                    <tr>
                        <td><strong>Informasi Sesi</strong></td>
                        <td>:</td>
                        <td>${infoSesi}</td>
                    </tr>
                </table>
            </div>

            <div class="section-title">Hasil Konsultasi & Rekomendasi Gizi</div>
            <div class="kesimpulan-content">${kesimpulan}</div>

            ${lampiranHtml}

            <div class="ttd-section">
                <p>Jember, ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                <p>Ahli Gizi / Dietisien,</p>
                <div class="ttd-space"></div>
                <p><strong>${namaAhliGizi}</strong></p>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();

    // Beri jeda 500ms agar gambar (jika ada) sempat di-load oleh browser sebelum popup print muncul
    setTimeout(function() {
        printWindow.print();
        // Opsional: aktifkan baris di bawah ini jika ingin tab langsung tertutup setelah print selesai
        // printWindow.close(); 
    }, 500);
}
</script>

<?php include '../layouts/footer_admin.php'; ?>