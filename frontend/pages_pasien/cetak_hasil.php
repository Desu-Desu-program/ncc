<?php
declare(strict_types=1);

require_once '../bootstrap.php';

// Pastikan user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    die("<h3 style='text-align:center; font-family:sans-serif; margin-top:50px;'>Akses ditolak. Silakan login terlebih dahulu.</h3>");
}

$id_hasil = isset($_GET['id_hasil']) ? (int) $_GET['id_hasil'] : 0;

if ($id_hasil === 0) {
    die("<h3 style='text-align:center; font-family:sans-serif; margin-top:50px;'>ID Laporan tidak valid.</h3>");
}

// -----------------------------------------------------------------------------
// QUERY AMBIL DATA LAPORAN LENGKAP
// -----------------------------------------------------------------------------
$query = "
    SELECT 
        h.id_hasil,
        h.kesimpulan,
        h.file_lampiran,
        h.tanggal_update,
        r.id_reservasi,
        r.tanggal_reservasi,
        r.keluhan,
        p.nama_lengkap AS nama_pasien,
        COALESCE(r.ahli_gizi, a.nama_ahli_gizi, 'Dietisien NCC') AS nama_ahli_gizi
    FROM hasil h
    JOIN reservasi r ON h.id_reservasi = r.id_reservasi
    LEFT JOIN pasien p ON r.id_pasien = p.id_pasien 
    LEFT JOIN ahli_gizi a ON r.id_ahli_gizi = a.id_ahli_gizi
    WHERE h.id_hasil = ?
";

$stmt = $koneksi->prepare($query);
$stmt->bind_param('i', $id_hasil);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die("<h3 style='text-align:center; font-family:sans-serif; margin-top:50px;'>Data laporan tidak ditemukan di database.</h3>");
}

$nama_pasien   = $data['nama_pasien'] ?? 'Pasien Tidak Diketahui';
$ahli_gizi     = $data['nama_ahli_gizi'];
$tgl_sesi      = date('d F Y', strtotime($data['tanggal_reservasi']));
$keluhan       = $data['keluhan'] ?: '-';
$kesimpulan    = $data['kesimpulan'] ?: '-';
$file_lampiran = $data['file_lampiran'] ?? '';

$isImage = false;
if ($file_lampiran !== '') {
    $ext = strtolower(pathinfo($file_lampiran, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
}

// Format nama file saat di-download (hilangkan spasi jadi underscore)
$nama_file_download = "Laporan_Gizi_" . str_replace(' ', '_', $nama_pasien) . "_" . date('Ymd', strtotime($data['tanggal_reservasi'])) . ".pdf";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengunduh Laporan...</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Memanggil Library html2pdf dari CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root { --primary-color: #324b5c; }
        body {
            font-family: 'Open Sans', sans-serif; color: #000; line-height: 1.6; margin: 0; background-color: #f4f4f4;
        }

        /* Pesan Status Download */
        #status-download {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.95); z-index: 9999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-family: sans-serif; text-align: center;
        }
        #status-download h3 { color: #447f98; margin-bottom: 10px; }
        #status-download p { color: #666; font-size: 14px; }
        .spinner {
            width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #447f98;
            border-radius: 50%; animation: spin 1s linear infinite; margin-bottom: 20px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .btn-tutup {
            margin-top: 20px; padding: 10px 25px; background: #324b5c; color: white;
            border: none; border-radius: 50px; cursor: pointer; font-weight: bold; display: none;
        }

        /* Area Dokumen yang Akan Dikonversi ke PDF */
        #dokumen-pdf {
            background-color: #fff; width: 210mm; padding: 20mm; margin: 0 auto; box-sizing: border-box;
        }

        /* Styling Dokumen */
        .kop-surat { text-align: center; border-bottom: 4px solid var(--primary-color); padding-bottom: 15px; margin-bottom: 30px; }
        .kop-surat h1 { margin: 0; font-family: 'Merriweather', serif; font-size: 24px; color: var(--primary-color); }
        .kop-surat h2 { margin: 5px 0 0 0; font-size: 18px; font-weight: 600; letter-spacing: 1px; }
        .kop-surat p { margin: 5px 0 0 0; font-size: 12px; }
        .judul-dokumen { text-align: center; text-transform: uppercase; text-decoration: underline; font-weight: bold; font-size: 16px; margin-bottom: 30px; }
        .tabel-info { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 14px; }
        .tabel-info td { padding: 6px 0; vertical-align: top; }
        .tabel-info td:first-child { width: 25%; font-weight: 600; }
        .tabel-info td:nth-child(2) { width: 3%; text-align: center; }
        .section-title { font-weight: bold; font-size: 14px; text-transform: uppercase; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin: 25px 0 10px 0; color: var(--primary-color); }
        .teks-konten { font-size: 14px; text-align: justify; white-space: pre-wrap; background: #fafafa; padding: 15px; border-left: 3px solid #ddd; }
        .lampiran-box { margin-top: 30px; text-align: center; }
        .lampiran-box img { max-width: 100%; max-height: 500px; border: 1px solid #ddd; padding: 5px; }
    </style>
</head>
<body>

    <!-- Tampilan Loading (Hanya ini yang dilihat oleh User) -->
    <div id="status-download">
        <div class="spinner" id="loading-spinner"></div>
        <h3 id="teks-judul">Sedang Memproses Laporan...</h3>
        <p id="teks-info">Mohon tunggu, file PDF sedang disiapkan untuk diunduh otomatis.</p>
        <button class="btn-tutup" id="btn-tutup" onclick="window.close()">Tutup Halaman Ini</button>
    </div>

    <!-- Dokumen Asli yang Disembunyikan di Balik Loading Screen -->
    <div style="position: absolute; left: -9999px;">
        <div id="dokumen-pdf">
            
            <div class="kop-surat">
                <h1>POLITEKNIK NEGERI JEMBER</h1>
                <h2>LABORATORIUM TEFA NUTRITION CARE CENTER (NCC)</h2>
                <p>Gedung Tefa NCC, Jl. Mastrip PO BOX 164, Jember | Email: ncc@polije.ac.id</p>
            </div>

            <div class="judul-dokumen">Laporan Hasil Konsultasi Gizi</div>

            <table class="tabel-info">
                <tr>
                    <td>ID Laporan / Registrasi</td>
                    <td>:</td>
                    <td><strong>#H-<?= str_pad((string)$id_hasil, 5, "0", STR_PAD_LEFT) ?></strong></td>
                </tr>
                <tr>
                    <td>Nama Pasien</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($nama_pasien) ?></td>
                </tr>
                <tr>
                    <td>Tanggal Sesi Konsultasi</td>
                    <td>:</td>
                    <td><?= $tgl_sesi ?></td>
                </tr>
                <tr>
                    <td>Ahli Gizi (Dietisien)</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($ahli_gizi) ?></td>
                </tr>
            </table>

            <div class="section-title">A. Keluhan Awal Pasien</div>
            <div class="teks-konten"><?= htmlspecialchars($keluhan) ?></div>

            <div class="section-title">B. Analisis & Rekomendasi Gizi</div>
            <div class="teks-konten"><?= htmlspecialchars($kesimpulan) ?></div>

            <?php if ($isImage): ?>
                <div class="section-title" style="page-break-before: auto;">C. Lampiran Panduan Visual</div>
                <div class="lampiran-box">
                    <img src="../assets/dokumen_hasil/<?= rawurlencode($file_lampiran) ?>" alt="Dokumen Lampiran">
                </div>
            <?php elseif ($file_lampiran !== ''): ?>
                <div class="section-title">C. Lampiran Tambahan</div>
                <p style="font-size: 13px; font-style: italic;">
                    *Terdapat dokumen pendukung dalam format file (<?= htmlspecialchars($file_lampiran) ?>). Silakan unduh langsung dari dashboard Anda.
                </p>
            <?php endif; ?>

        </div>
    </div>

    <script>
        // Fungsi akan berjalan otomatis setelah halaman selesai dimuat
        window.onload = function() {
            const elemenDokumen = document.getElementById('dokumen-pdf');
            
            // Konfigurasi html2pdf
            const opsiPDF = {
                margin:       15, // margin 15mm
                filename:     '<?= $nama_file_download ?>', // Nama file otomatis
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true }, // scale 2 agar kualitas gambar HD
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Beri sedikit jeda agar gambar lampiran termuat sempurna
            setTimeout(() => {
                html2pdf().set(opsiPDF).from(elemenDokumen).save().then(function() {
                    // Jika proses download selesai, ubah tampilan layar loading
                    document.getElementById('loading-spinner').style.display = 'none';
                    document.getElementById('teks-judul').innerText = "✅ Unduhan Berhasil!";
                    document.getElementById('teks-judul').style.color = "#10b981"; // warna hijau
                    document.getElementById('teks-info').innerText = "File PDF laporan Anda telah berhasil diunduh ke perangkat.";
                    document.getElementById('btn-tutup').style.display = 'block';
                }).catch(function(error) {
                    document.getElementById('loading-spinner').style.display = 'none';
                    document.getElementById('teks-judul').innerText = "❌ Terjadi Kesalahan";
                    document.getElementById('teks-judul').style.color = "#ef4444";
                    document.getElementById('teks-info').innerText = "Gagal membuat PDF. Silakan coba lagi.";
                });
            }, 1000);
        };
    </script>
</body>
</html>