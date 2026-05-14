<?php
declare(strict_types=1);

namespace Ncc\Repositories;

use mysqli;

final class NutritionistRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function countTodayQueueByNutritionist(string $nutritionistName, string $today): int
    {
        $statement = $this->connection->prepare(
            "SELECT COUNT(*) AS total
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             WHERE r.tanggal_reservasi = ?
               AND pb.status = 'ACC'
               AND pb.jenis_layanan = 'reservasi'
               AND r.ahli_gizi = ?"
        );
        $statement->bind_param('ss', $today, $nutritionistName);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function countTotalQueueByNutritionist(string $nutritionistName): int
    {
        $statement = $this->connection->prepare(
            "SELECT COUNT(*) AS total
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             WHERE pb.status = 'ACC'
               AND pb.jenis_layanan = 'reservasi'
               AND r.ahli_gizi = ?"
        );
        $statement->bind_param('s', $nutritionistName);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function countCompletedReportsByNutritionist(int $nutritionistId): int
    {
        $statement = $this->connection->prepare('SELECT COUNT(*) AS total FROM hasil WHERE id_ahli_gizi = ?');
        $statement->bind_param('i', $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0);
    }

    public function findUpcomingQueueByNutritionist(string $nutritionistName, int $limit = 3): array
    {
        $statement = $this->connection->prepare(
            "SELECT r.*, pb.status, pb.alasan_tolak, p.nama_lengkap
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             JOIN pasien p ON r.id_pasien = p.id_pasien
             WHERE pb.status = 'ACC'
               AND pb.jenis_layanan = 'reservasi'
               AND r.ahli_gizi = ?
             ORDER BY r.tanggal_reservasi ASC, r.waktu_reservasi ASC
             LIMIT ?"
        );
        $statement->bind_param('si', $nutritionistName, $limit);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function findQueueByNutritionist(string $nutritionistName): array
    {
        $statement = $this->connection->prepare(
            "SELECT r.*, pb.status, pb.alasan_tolak, p.nama_lengkap, p.email_pasien
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             JOIN pasien p ON r.id_pasien = p.id_pasien
             WHERE pb.status = 'ACC'
               AND pb.jenis_layanan = 'reservasi'
               AND r.ahli_gizi = ?
             ORDER BY r.tanggal_reservasi ASC, r.waktu_reservasi ASC"
        );
        $statement->bind_param('s', $nutritionistName);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function findPatientById(int $patientId): ?array
    {
        $statement = $this->connection->prepare('SELECT id_pasien, nama_lengkap, email_pasien FROM pasien WHERE id_pasien = ? LIMIT 1');
        $statement->bind_param('i', $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }

    public function createResult(int $patientId, int $nutritionistId, int $reservationId, string $conclusion, string $attachment): bool
    {
        $status = 'Draft';
        $statement = $this->connection->prepare(
            'INSERT INTO hasil (id_pasien, id_ahli_gizi, id_reservasi, kesimpulan, file_lampiran, status_laporan)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $statement->bind_param('iiisss', $patientId, $nutritionistId, $reservationId, $conclusion, $attachment, $status);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    public function markReservationAsCompleted(int $reservationId): bool
    {
        $status = 'Selesai';
        $statement = $this->connection->prepare('UPDATE pembayaran SET status = ? WHERE id_reservasi = ?');
        $statement->bind_param('si', $status, $reservationId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function findResultByIdForNutritionist(int $resultId, int $nutritionistId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT h.*, p.nama_lengkap, p.email_pasien
             FROM hasil h
             JOIN pasien p ON h.id_pasien = p.id_pasien
             WHERE h.id_hasil = ? AND h.id_ahli_gizi = ?
             LIMIT 1'
        );
        $statement->bind_param('ii', $resultId, $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }

    public function updateResult(int $resultId, string $conclusion, string $attachment): bool
    {
        $statement = $this->connection->prepare('UPDATE hasil SET kesimpulan = ?, file_lampiran = ? WHERE id_hasil = ?');
        $statement->bind_param('ssi', $conclusion, $attachment, $resultId);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function findHistoryByNutritionist(int $nutritionistId, string $keyword = ''): array
    {
        $query = '
            SELECT h.*, p.nama_lengkap, p.email_pasien
            FROM hasil h
            JOIN pasien p ON h.id_pasien = p.id_pasien
            WHERE h.id_ahli_gizi = ?';

        if ($keyword !== '') {
            $query .= ' AND p.nama_lengkap LIKE ?';
        }

        $query .= ' ORDER BY h.tanggal_update DESC';

        $statement = $this->connection->prepare($query);
        if ($keyword !== '') {
            $search = '%' . $keyword . '%';
            $statement->bind_param('is', $nutritionistId, $search);
        } else {
            $statement->bind_param('i', $nutritionistId);
        }
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function findChatContacts(int $nutritionistId): array
    {
        $statement = $this->connection->prepare(
            "SELECT p.id_pasien, p.nama_lengkap, MAX(chat_source.last_activity) AS last_activity
             FROM (
                 SELECT ps.id_pasien, MAX(ps.waktu_kirim) AS last_activity
                 FROM pesan ps
                 WHERE ps.id_ahli_gizi = ?
                 GROUP BY ps.id_pasien

                 UNION ALL

                 SELECT r.id_pasien, COALESCE(pb.tanggal_verifikasi, pb.tanggal_pembayaran, NOW()) AS last_activity
                 FROM reservasi r
                 JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
                 WHERE pb.jenis_layanan = 'chat'
                   AND r.id_ahli_gizi = ?
                   AND pb.status = 'Chat Aktif'
             ) AS chat_source
             JOIN pasien p ON p.id_pasien = chat_source.id_pasien
             GROUP BY p.id_pasien, p.nama_lengkap
             ORDER BY last_activity DESC, p.nama_lengkap ASC"
        );
        $statement->bind_param('ii', $nutritionistId, $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function findChatMessages(int $nutritionistId, int $patientId): array
    {
        $statement = $this->connection->prepare(
            'SELECT id_pesan, id_pasien, id_ahli_gizi, pengirim AS role_pengirim, isi_pesan, waktu_kirim, is_read
             FROM pesan
             WHERE id_ahli_gizi = ?
               AND id_pasien = ?
             ORDER BY waktu_kirim ASC'
        );
        $statement->bind_param('ii', $nutritionistId, $patientId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }
}