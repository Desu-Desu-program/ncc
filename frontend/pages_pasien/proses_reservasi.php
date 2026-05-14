<?php
declare(strict_types=1);

require_once '../bootstrap.php';

use Ncc\Core\Response;
use Ncc\Core\SessionManager;

final class ReservationSubmissionHandler
{
    public function __construct(
        private mysqli $connection,
        private SessionManager $sessionManager
    ) {
    }

    public function handle(): void
    {
        $this->guard();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('reservasi.php');
        }

        $patientId = (int) ($_SESSION['id_pasien'] ?? 0);
        $scheduleId = (int) ($_POST['id_jadwal'] ?? 0);
        $goal = trim((string) ($_POST['tujuan_konsultasi'] ?? ''));
        $complaint = trim((string) ($_POST['keluhan'] ?? ''));

        if ($patientId <= 0 || $scheduleId <= 0 || $goal === '') {
            Response::alertAndBack('Data reservasi belum lengkap.');
        }

        $schedule = $this->getAvailableSchedule($scheduleId);
        if ($schedule === null) {
            Response::alertAndBack('Maaf, jadwal ini baru saja diambil pasien lain. Silakan pilih jadwal lain.');
        }

        $summary = 'Tujuan Utama: ' . $goal . "\n" . 'Catatan Pasien: ' . ($complaint !== '' ? $complaint : 'Tidak ada keluhan khusus.');
        $status = 'Menunggu Validasi';
        $serviceType = 'reservasi';
        $timeRange = $schedule['jam_mulai'] . ' - ' . $schedule['jam_selesai'];

        $this->connection->begin_transaction();

        try {
            $insert = $this->connection->prepare(
                'INSERT INTO reservasi (
                    id_pasien,
                    id_jadwal,
                    id_ahli_gizi,
                    ahli_gizi,
                    tanggal_reservasi,
                    waktu_reservasi,
                    keluhan
                 ) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insert->bind_param(
                'iiissss',
                $patientId,
                $scheduleId,
                $schedule['id_ahli_gizi'],
                $schedule['nama_ahli_gizi'],
                $schedule['tanggal'],
                $timeRange,
                $summary
            );
            $insert->execute();
            $reservationId = (int) $this->connection->insert_id;
            $insert->close();

            $payment = $this->connection->prepare(
                'INSERT INTO pembayaran (id_reservasi, jenis_layanan, harga_layanan, status_pembayaran, status)
                 VALUES (?, ?, 0, ?, ?)'
            );
            $paymentStatus = 'Belum Bayar';
            $payment->bind_param('isss', $reservationId, $serviceType, $paymentStatus, $status);
            $payment->execute();
            $payment->close();

            $update = $this->connection->prepare(
                "UPDATE jadwal_praktek
                 SET status_jadwal = 'Booked'
                 WHERE id_jadwal = ?
                   AND status_jadwal = 'Tersedia'"
            );
            $update->bind_param('i', $scheduleId);
            $update->execute();

            if ($update->affected_rows <= 0) {
                $update->close();
                throw new RuntimeException('Jadwal tidak lagi tersedia.');
            }

            $update->close();
            $this->connection->commit();
        } catch (Throwable $throwable) {
            $this->connection->rollback();
            Response::alertAndBack('Gagal menyimpan reservasi: ' . $throwable->getMessage());
        }

        Response::alertAndRedirect(
            'Berhasil! Slot waktu telah Anda amankan. Menunggu validasi admin.',
            'profil.php'
        );
    }

    private function guard(): void
    {
        if (!$this->sessionManager->isLoggedIn() || $this->sessionManager->getRole() !== 'pasien') {
            Response::alertAndRedirect('Akses ilegal.', '../login.php');
        }
    }

    private function getAvailableSchedule(int $scheduleId): ?array
    {
        $statement = $this->connection->prepare(
            "SELECT j.id_jadwal, j.id_ahli_gizi, j.tanggal, j.jam_mulai, j.jam_selesai, a.nama_ahli_gizi
             FROM jadwal_praktek j
             JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
             WHERE j.id_jadwal = ?
               AND j.status_jadwal = 'Tersedia'
             LIMIT 1"
        );
        $statement->bind_param('i', $scheduleId);
        $statement->execute();
        $result = $statement->get_result();
        $schedule = $result->fetch_assoc();
        $statement->close();

        return $schedule ?: null;
    }
}

(new ReservationSubmissionHandler($koneksi, new SessionManager()))->handle();