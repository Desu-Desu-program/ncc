<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use mysqli;
use Ncc\Core\SessionManager;
use RuntimeException;

final class MessageService
{
    private const CHAT_PRICE = 25000;
    private const PAYMENT_METHOD = 'QRIS';
    private const PAYMENT_DESTINATION = 'DANA: 0882003706964';
    private const PAYMENT_WAITING_STATUS = 'Menunggu Verifikasi Pembayaran';
    private const PAYMENT_APPROVED_STATUS = 'Chat Aktif';
    private const PAYMENT_REJECTED_STATUS = 'Pembayaran Ditolak';
    private const STATUS_WAITING = 'Menunggu Verifikasi';
    private const STATUS_PAID = 'Lunas';
    private const STATUS_REJECTED = 'Ditolak';

    private mysqli $connection;
    private SessionManager $sessionManager;
    private ?FileUploadService $paymentUploadService;
    private bool $autoApproveChatPayment;

    public function __construct(
        mysqli $connection,
        SessionManager $sessionManager,
        ?FileUploadService $paymentUploadService = null,
        bool $autoApproveChatPayment = false
    ) {
        $this->connection = $connection;
        $this->sessionManager = $sessionManager;
        $this->paymentUploadService = $paymentUploadService;
        $this->autoApproveChatPayment = $autoApproveChatPayment;
    }

    public function getChatPrice(): int
    {
        return self::CHAT_PRICE;
    }

    public function getPaymentMethod(): string
    {
        return self::PAYMENT_METHOD;
    }

    public function getPaymentDestination(): string
    {
        return self::PAYMENT_DESTINATION;
    }

    public function getNutritionists(): array
    {
        $result = $this->connection->query(
            'SELECT id_ahli_gizi, nama_ahli_gizi FROM ahli_gizi ORDER BY nama_ahli_gizi ASC'
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getNutritionist(int $nutritionistId): ?array
    {
        if ($nutritionistId <= 0) {
            return null;
        }

        $statement = $this->connection->prepare(
            'SELECT id_ahli_gizi, nama_ahli_gizi FROM ahli_gizi WHERE id_ahli_gizi = ? LIMIT 1'
        );
        $statement->bind_param('i', $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }

    public function getConversation(int $patientId, int $nutritionistId): array
    {
        if ($patientId <= 0 || $nutritionistId <= 0) {
            return [];
        }

        $statement = $this->connection->prepare(
            'SELECT id_pesan, id_pasien, id_ahli_gizi, pengirim, isi_pesan, waktu_kirim, is_read
             FROM pesan
             WHERE id_pasien = ? AND id_ahli_gizi = ?
             ORDER BY waktu_kirim ASC'
        );
        $statement->bind_param('ii', $patientId, $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    public function getChatSession(int $patientId, int $nutritionistId): ?array
    {
        if ($patientId <= 0 || $nutritionistId <= 0) {
            return null;
        }

        $statement = $this->connection->prepare(
            "SELECT r.*, pb.*, a.nama_ahli_gizi
             FROM reservasi r
             JOIN pembayaran pb ON pb.id_reservasi = r.id_reservasi
             LEFT JOIN ahli_gizi a ON a.id_ahli_gizi = r.id_ahli_gizi
             WHERE pb.jenis_layanan = 'chat'
               AND r.id_pasien = ?
               AND r.id_ahli_gizi = ?
             ORDER BY r.id_reservasi DESC
             LIMIT 1"
        );
        $statement->bind_param('ii', $patientId, $nutritionistId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row ?: null;
    }

    public function canAccessChat(int $patientId, int $nutritionistId): bool
    {
        $session = $this->getChatSession($patientId, $nutritionistId);

        return $session !== null
            && ($session['status'] ?? '') === self::PAYMENT_APPROVED_STATUS
            && ($session['status_pembayaran'] ?? '') === self::STATUS_PAID;
    }

    public function submitPaymentProof(int $patientId, int $nutritionistId, array $file): void
    {
        if ($patientId <= 0 || $nutritionistId <= 0) {
            throw new InvalidArgumentException('Data sesi chat tidak valid.');
        }

        if ($this->paymentUploadService === null) {
            throw new RuntimeException('Layanan upload pembayaran belum tersedia.');
        }

        $nutritionist = $this->getNutritionist($nutritionistId);
        if ($nutritionist === null) {
            throw new RuntimeException('Ahli gizi yang dipilih tidak ditemukan.');
        }

        $existingSession = $this->getChatSession($patientId, $nutritionistId);
        if ($existingSession !== null && ($existingSession['status'] ?? '') === self::PAYMENT_APPROVED_STATUS) {
            throw new RuntimeException('Sesi chat ini sudah aktif dan tidak perlu dibayar ulang.');
        }

        $newProofFile = $this->paymentUploadService->upload(
            $file,
            'CHAT_' . $patientId . '_' . $nutritionistId,
            ['jpg', 'jpeg', 'png', 'pdf'],
            2 * 1024 * 1024
        );

        $status = $this->autoApproveChatPayment ? self::PAYMENT_APPROVED_STATUS : self::PAYMENT_WAITING_STATUS;
        $paymentStatus = $this->autoApproveChatPayment ? self::STATUS_PAID : self::STATUS_WAITING;
        $oldProofFile = (string) ($existingSession['bukti_pembayaran'] ?? '');
        $chatSummary = 'Layanan chat privat berbayar dengan ahli gizi.';
        $chatLabel = 'Sesi Chat Berbayar';
        $serviceType = 'chat';
        $price = self::CHAT_PRICE;
        $paymentMethod = self::PAYMENT_METHOD;
        $paymentDestination = self::PAYMENT_DESTINATION;
        $autoApprove = $this->autoApproveChatPayment ? 1 : 0;

        $this->connection->begin_transaction();

        try {
            if ($existingSession !== null) {
                $reservationId = (int) $existingSession['id_reservasi'];

                $reservationStatement = $this->connection->prepare(
                    'UPDATE reservasi
                     SET id_ahli_gizi = ?,
                         ahli_gizi = ?,
                         tanggal_reservasi = CURDATE(),
                         waktu_reservasi = ?,
                         keluhan = ?
                     WHERE id_reservasi = ?'
                );
                $reservationStatement->bind_param(
                    'isssi',
                    $nutritionistId,
                    $nutritionist['nama_ahli_gizi'],
                    $chatLabel,
                    $chatSummary,
                    $reservationId
                );
                $reservationStatement->execute();
                $reservationStatement->close();

                $paymentStatement = $this->connection->prepare(
                    'UPDATE pembayaran
                     SET status = ?,
                         alasan_tolak = NULL,
                         jenis_layanan = ?,
                         harga_layanan = ?,
                         metode_pembayaran = ?,
                         nomor_tujuan_pembayaran = ?,
                         bukti_pembayaran = ?,
                         status_pembayaran = ?,
                         tanggal_pembayaran = NOW(),
                         tanggal_verifikasi = CASE WHEN ? = 1 THEN NOW() ELSE NULL END
                     WHERE id_reservasi = ?'
                );
                $paymentStatement->bind_param(
                    'ssissssii',
                    $status,
                    $serviceType,
                    $price,
                    $paymentMethod,
                    $paymentDestination,
                    $newProofFile,
                    $paymentStatus,
                    $autoApprove,
                    $reservationId
                );
                $paymentStatement->execute();
                $paymentStatement->close();
            } else {
                $reservationStatement = $this->connection->prepare(
                    'INSERT INTO reservasi (
                        id_pasien,
                        id_ahli_gizi,
                        ahli_gizi,
                        tanggal_reservasi,
                        waktu_reservasi,
                        keluhan
                     ) VALUES (?, ?, ?, CURDATE(), ?, ?)'
                );
                $reservationStatement->bind_param(
                    'iisss',
                    $patientId,
                    $nutritionistId,
                    $nutritionist['nama_ahli_gizi'],
                    $chatLabel,
                    $chatSummary
                );
                $reservationStatement->execute();
                $reservationId = (int) $this->connection->insert_id;
                $reservationStatement->close();

                $paymentStatement = $this->connection->prepare(
                    'INSERT INTO pembayaran (
                        id_reservasi,
                        jenis_layanan,
                        harga_layanan,
                        metode_pembayaran,
                        nomor_tujuan_pembayaran,
                        bukti_pembayaran,
                        status_pembayaran,
                        tanggal_pembayaran,
                        tanggal_verifikasi,
                        status
                     ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), CASE WHEN ? = 1 THEN NOW() ELSE NULL END, ?)'
                );
                $paymentStatement->bind_param(
                    'isissssis',
                    $reservationId,
                    $serviceType,
                    $price,
                    $paymentMethod,
                    $paymentDestination,
                    $newProofFile,
                    $paymentStatus,
                    $autoApprove,
                    $status
                );
                $paymentStatement->execute();
                $paymentStatement->close();
            }

            $this->connection->commit();
        } catch (\Throwable $throwable) {
            $this->connection->rollback();
            $this->paymentUploadService->delete($newProofFile);
            throw new RuntimeException('Bukti pembayaran gagal disimpan: ' . $throwable->getMessage(), 0, $throwable);
        }

        if ($oldProofFile !== '' && $oldProofFile !== $newProofFile) {
            $this->paymentUploadService->delete($oldProofFile);
        }
    }

    public function send(string $message, int $receiverId): void
    {
        $message = trim($message);

        $role = $this->sessionManager->getRole();
        $senderId = $this->sessionManager->getCurrentUserId();

        if (!in_array($role, ['pasien', 'ahli_gizi'], true) || $senderId <= 0) {
            throw new RuntimeException('Anda harus login sebagai pasien atau ahli gizi untuk mengirim pesan.');
        }

        if ($receiverId <= 0) {
            throw new InvalidArgumentException('Penerima pesan tidak valid.');
        }

        if ($message === '') {
            throw new InvalidArgumentException('Pesan tidak boleh kosong.');
        }

        if ($role === 'pasien') {
            $id_pasien = $senderId;
            $id_ahli_gizi = $receiverId;
        } else {
            $id_ahli_gizi = $senderId;
            $id_pasien = $receiverId;
        }

        $this->assertChatAccess($id_pasien, $id_ahli_gizi);

        $statement = $this->connection->prepare(
            'INSERT INTO pesan (id_pasien, id_ahli_gizi, pengirim, isi_pesan) VALUES (?, ?, ?, ?)'
        );

        $statement->bind_param('iiss', $id_pasien, $id_ahli_gizi, $role, $message);

        if (!$statement->execute()) {
            throw new RuntimeException('Gagal mengirim pesan: ' . $statement->error);
        }

        $statement->close();
    }

    private function assertChatAccess(int $patientId, int $nutritionistId): void
    {
        if (!$this->canAccessChat($patientId, $nutritionistId)) {
            throw new RuntimeException('Chat masih terkunci. Silakan selesaikan pembayaran dan tunggu verifikasi admin.');
        }
    }
}