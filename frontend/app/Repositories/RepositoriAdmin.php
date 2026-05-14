<?php
declare(strict_types=1);

namespace Ncc\Repositories;

use mysqli;

final class AdminRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function countPatients(): int
    {
        return $this->fetchCount(
            "SELECT COUNT(DISTINCT p.id_pasien) AS total
             FROM pasien p
             INNER JOIN reservasi r ON p.id_pasien = r.id_pasien
             INNER JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             WHERE pb.status IN ('ACC', 'Selesai')
               AND pb.jenis_layanan = 'reservasi'"
        );
    }

    public function countNutritionists(): int
    {
        return $this->fetchCount('SELECT COUNT(*) AS total FROM ahli_gizi');
    }

    public function countReservationsByStatus(string $status): int
    {
        $statement = $this->connection->prepare('SELECT COUNT(*) AS total FROM pembayaran WHERE status = ?');
        $statement->bind_param('s', $status);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function countReservationsByStatuses(array $statuses): int
    {
        if ($statuses === []) {
            return 0;
        }

        $quotedStatuses = array_map(
            fn (string $status): string => "'" . $this->connection->real_escape_string($status) . "'",
            $statuses
        );
        $result = $this->connection->query(
            'SELECT COUNT(*) AS total FROM pembayaran WHERE status IN (' . implode(', ', $quotedStatuses) . ')'
        );
        $row = $result->fetch_assoc();

        return (int) ($row['total'] ?? 0);
    }

    public function findPatients(string $keyword = ''): array
    {
        $baseQuery = "SELECT DISTINCT p.id_pasien, p.nama_lengkap, p.email_pasien, p.no_telp, p.alamat, p.jenis_kelamin
                      FROM pasien p
                      INNER JOIN reservasi r ON p.id_pasien = r.id_pasien
                      INNER JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
                      WHERE pb.status IN ('ACC', 'Selesai')
                        AND pb.jenis_layanan = 'reservasi'";

        if ($keyword !== '') {
            $statement = $this->connection->prepare(
                $baseQuery . ' AND (p.nama_lengkap LIKE ? OR p.email_pasien LIKE ? OR p.alamat LIKE ?) ORDER BY p.nama_lengkap ASC'
            );
            $search = '%' . $keyword . '%';
            $statement->bind_param('sss', $search, $search, $search);
        } else {
            $statement = $this->connection->prepare($baseQuery . ' ORDER BY p.nama_lengkap ASC');
        }

        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function deletePatient(int $patientId): bool
    {
        $statement = $this->connection->prepare('DELETE FROM pasien WHERE id_pasien = ?');
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows > 0;
    }

    public function findSchedules(): array
    {
        $query = '
            SELECT j.*, a.nama_ahli_gizi
            FROM jadwal_praktek j
            JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
            ORDER BY j.tanggal ASC, j.jam_mulai ASC
        ';

        return $this->fetchAll($query);
    }

    public function findNutritionists(): array
    {
        return $this->fetchAll('SELECT id_ahli_gizi, nama_ahli_gizi FROM ahli_gizi ORDER BY nama_ahli_gizi ASC');
    }

    public function scheduleConflictExists(int $nutritionistId, string $date, string $startTime, string $endTime): bool
    {
        $statement = $this->connection->prepare(
            'SELECT id_jadwal
             FROM jadwal_praktek
             WHERE id_ahli_gizi = ?
               AND tanggal = ?
               AND (? < jam_selesai AND ? > jam_mulai)
             LIMIT 1'
        );
        $statement->bind_param('isss', $nutritionistId, $date, $startTime, $endTime);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row !== null;
    }

    public function insertSchedule(int $nutritionistId, string $dayName, string $date, string $startTime, string $endTime): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO jadwal_praktek (id_ahli_gizi, hari, tanggal, jam_mulai, jam_selesai, status_jadwal)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $status = 'Tersedia';
        $statement->bind_param('isssss', $nutritionistId, $dayName, $date, $startTime, $endTime, $status);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    public function deleteSchedule(int $scheduleId): bool
    {
        $statement = $this->connection->prepare('DELETE FROM jadwal_praktek WHERE id_jadwal = ?');
        $statement->bind_param('i', $scheduleId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows > 0;
    }

    public function findPendingReservations(): array
    {
        $query = "
            SELECT r.*, pb.*, p.nama_lengkap
            FROM reservasi r
            JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
            JOIN pasien p ON r.id_pasien = p.id_pasien
            WHERE pb.status = 'Menunggu Validasi'
              AND pb.jenis_layanan = 'reservasi'
            ORDER BY r.tanggal_reservasi ASC
        ";

        return $this->fetchAll($query);
    }

    public function findReservationHistory(int $limit = 10): array
    {
        $statement = $this->connection->prepare(
            "SELECT r.*, pb.*, p.nama_lengkap
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             JOIN pasien p ON r.id_pasien = p.id_pasien
             WHERE pb.status IN ('ACC', 'Ditolak')
               AND pb.jenis_layanan = 'reservasi'
             ORDER BY r.id_reservasi DESC
             LIMIT ?"
        );
        $statement->bind_param('i', $limit);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function findPendingChatPayments(): array
    {
        $query = "
            SELECT r.*, pb.*, p.nama_lengkap, a.nama_ahli_gizi
            FROM reservasi r
            JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
            JOIN pasien p ON r.id_pasien = p.id_pasien
            JOIN ahli_gizi a ON r.id_ahli_gizi = a.id_ahli_gizi
            WHERE pb.jenis_layanan = 'chat'
              AND pb.status = 'Menunggu Verifikasi Pembayaran'
              AND pb.status_pembayaran = 'Menunggu Verifikasi'
            ORDER BY pb.tanggal_pembayaran DESC, r.id_reservasi DESC
        ";

        return $this->fetchAll($query);
    }

    public function findChatPaymentHistory(int $limit = 10): array
    {
        $statement = $this->connection->prepare(
            "SELECT r.*, pb.*, p.nama_lengkap, a.nama_ahli_gizi
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             JOIN pasien p ON r.id_pasien = p.id_pasien
             JOIN ahli_gizi a ON r.id_ahli_gizi = a.id_ahli_gizi
             WHERE pb.jenis_layanan = 'chat'
               AND pb.status IN ('Chat Aktif', 'Pembayaran Ditolak')
             ORDER BY r.id_reservasi DESC
             LIMIT ?"
        );
        $statement->bind_param('i', $limit);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function updateReservationApproval(int $reservationId): bool
    {
        $status = 'ACC';
        $statement = $this->connection->prepare('UPDATE pembayaran SET status = ?, alasan_tolak = NULL WHERE id_reservasi = ?');
        $statement->bind_param('si', $status, $reservationId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function rejectReservation(int $reservationId, string $reason): bool
    {
        $status = 'Ditolak';
        $statement = $this->connection->prepare('UPDATE pembayaran SET status = ?, alasan_tolak = ? WHERE id_reservasi = ?');
        $statement->bind_param('ssi', $status, $reason, $reservationId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function approveChatPayment(int $reservationId, int $adminId): bool
    {
        $status = 'Chat Aktif';
        $paymentStatus = 'Lunas';
        $statement = $this->connection->prepare(
            'UPDATE reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             SET pb.status = ?, pb.status_pembayaran = ?, pb.alasan_tolak = NULL, r.id_admin = ?, pb.tanggal_verifikasi = NOW()
             WHERE r.id_reservasi = ? AND pb.jenis_layanan = ?'
        );
        $serviceType = 'chat';
        $statement->bind_param('ssiis', $status, $paymentStatus, $adminId, $reservationId, $serviceType);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function rejectChatPayment(int $reservationId, int $adminId, string $reason): bool
    {
        $status = 'Pembayaran Ditolak';
        $paymentStatus = 'Ditolak';
        $statement = $this->connection->prepare(
            'UPDATE reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             SET pb.status = ?, pb.status_pembayaran = ?, pb.alasan_tolak = ?, r.id_admin = ?, pb.tanggal_verifikasi = NOW()
             WHERE r.id_reservasi = ? AND pb.jenis_layanan = ?'
        );
        $serviceType = 'chat';
        $statement->bind_param('sssiis', $status, $paymentStatus, $reason, $adminId, $reservationId, $serviceType);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function findReports(): array
    {
        $query = '
            SELECT h.*, p.nama_lengkap AS nama_pasien, a.nama_ahli_gizi, r.tanggal_reservasi
            FROM hasil h
            JOIN pasien p ON h.id_pasien = p.id_pasien
            JOIN ahli_gizi a ON h.id_ahli_gizi = a.id_ahli_gizi
            LEFT JOIN reservasi r ON h.id_reservasi = r.id_reservasi
            ORDER BY h.status_laporan ASC, h.id_hasil DESC
        ';

        return $this->fetchAll($query);
    }

    public function markReportAsSent(int $reportId): bool
    {
        $status = 'Terkirim';
        $statement = $this->connection->prepare('UPDATE hasil SET status_laporan = ? WHERE id_hasil = ?');
        $statement->bind_param('si', $status, $reportId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    private function fetchCount(string $query): int
    {
        $result = $this->connection->query($query);
        $row = $result->fetch_assoc();

        return (int) ($row['total'] ?? 0);
    }

    private function fetchAll(string $query): array
    {
        $result = $this->connection->query($query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
