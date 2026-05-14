<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use Ncc\Repositories\AdminRepository;
use RuntimeException;

final class AdminService
{
    public function __construct(private AdminRepository $adminRepository)
    {
    }

    public function getDashboardSummary(): array
    {
        return [
            'patients' => $this->adminRepository->countPatients(),
            'nutritionists' => $this->adminRepository->countNutritionists(),
            'pending_reservations' => $this->adminRepository->countReservationsByStatuses([
                'Menunggu Validasi',
                'Menunggu Verifikasi Pembayaran',
            ]),
            'completed_reservations' => $this->adminRepository->countReservationsByStatus('Selesai'),
        ];
    }

    public function getPatients(string $keyword = ''): array
    {
        return $this->adminRepository->findPatients(trim($keyword));
    }

    public function deletePatient(int $patientId): void
    {
        if ($patientId <= 0) {
            throw new InvalidArgumentException('Data pasien tidak valid.');
        }

        if (!$this->adminRepository->deletePatient($patientId)) {
            throw new RuntimeException('Data pasien gagal dihapus atau sudah tidak tersedia.');
        }
    }

    public function getSchedulePageData(): array
    {
        return [
            'schedules' => $this->adminRepository->findSchedules(),
            'nutritionists' => $this->adminRepository->findNutritionists(),
        ];
    }

    public function createSchedule(array $input): void
    {
        $nutritionistId = (int) ($input['id_ahli_gizi'] ?? 0);
        $date = trim((string) ($input['tanggal'] ?? ''));
        $startTime = trim((string) ($input['jam_mulai'] ?? ''));
        $endTime = trim((string) ($input['jam_selesai'] ?? ''));

        if ($nutritionistId <= 0 || $date === '' || $startTime === '' || $endTime === '') {
            throw new InvalidArgumentException('Semua data jadwal wajib diisi.');
        }

        if (!preg_match('/^\d{2}:\d{2}$/', $startTime) || !preg_match('/^\d{2}:\d{2}$/', $endTime)) {
            throw new InvalidArgumentException('Format jam harus 00:00 sampai 23:59.');
        }

        [$startHour, $startMinute] = array_map('intval', explode(':', $startTime));
        [$endHour, $endMinute] = array_map('intval', explode(':', $endTime));

        if ($startHour > 23 || $endHour > 23 || $startMinute > 59 || $endMinute > 59) {
            throw new InvalidArgumentException('Jam harus 00-23 dan menit harus 00-59.');
        }

        if ($startTime >= $endTime) {
            throw new InvalidArgumentException('Jam selesai harus lebih besar dari jam mulai.');
        }

        if ($date < date('Y-m-d')) {
            throw new InvalidArgumentException('Tanggal jadwal tidak boleh di masa lalu.');
        }

        if ($this->adminRepository->scheduleConflictExists($nutritionistId, $date, $startTime, $endTime)) {
            throw new RuntimeException('Jadwal bentrok dengan slot lain milik ahli gizi yang sama.');
        }

        $dayMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $englishDay = date('l', strtotime($date));
        $dayName = $dayMap[$englishDay] ?? $englishDay;

        if (!$this->adminRepository->insertSchedule($nutritionistId, $dayName, $date, $startTime, $endTime)) {
            throw new RuntimeException('Jadwal gagal ditambahkan ke database.');
        }
    }

    public function deleteSchedule(int $scheduleId): void
    {
        if ($scheduleId <= 0) {
            throw new InvalidArgumentException('ID jadwal tidak valid.');
        }

        if (!$this->adminRepository->deleteSchedule($scheduleId)) {
            throw new RuntimeException('Jadwal gagal dihapus atau sudah tidak tersedia.');
        }
    }

    public function getReservationManagementData(): array
    {
        return [
            'pending' => $this->adminRepository->findPendingReservations(),
            'history' => $this->adminRepository->findReservationHistory(),
            'pending_chat' => $this->adminRepository->findPendingChatPayments(),
            'chat_history' => $this->adminRepository->findChatPaymentHistory(),
        ];
    }

    public function approveReservation(int $reservationId): void
    {
        if ($reservationId <= 0) {
            throw new InvalidArgumentException('Reservasi tidak valid.');
        }

        if (!$this->adminRepository->updateReservationApproval($reservationId)) {
            throw new RuntimeException('Reservasi gagal disetujui.');
        }
    }

    public function rejectReservation(int $reservationId, string $reason): void
    {
        $reason = trim($reason);

        if ($reservationId <= 0 || $reason === '') {
            throw new InvalidArgumentException('Data penolakan reservasi tidak lengkap.');
        }

        if (!$this->adminRepository->rejectReservation($reservationId, $reason)) {
            throw new RuntimeException('Reservasi gagal ditolak.');
        }
    }

    public function approveChatPayment(int $reservationId, int $adminId): void
    {
        if ($reservationId <= 0 || $adminId <= 0) {
            throw new InvalidArgumentException('Data verifikasi pembayaran tidak valid.');
        }

        if (!$this->adminRepository->approveChatPayment($reservationId, $adminId)) {
            throw new RuntimeException('Pembayaran chat gagal diverifikasi.');
        }
    }

    public function rejectChatPayment(int $reservationId, int $adminId, string $reason): void
    {
        $reason = trim($reason);

        if ($reservationId <= 0 || $adminId <= 0 || $reason === '') {
            throw new InvalidArgumentException('Data penolakan pembayaran chat tidak lengkap.');
        }

        if (!$this->adminRepository->rejectChatPayment($reservationId, $adminId, $reason)) {
            throw new RuntimeException('Pembayaran chat gagal ditolak.');
        }
    }

    public function getReports(): array
    {
        return $this->adminRepository->findReports();
    }

    public function markReportAsSent(int $reportId): void
    {
        if ($reportId <= 0) {
            throw new InvalidArgumentException('Laporan tidak valid.');
        }

        if (!$this->adminRepository->markReportAsSent($reportId)) {
            throw new RuntimeException('Laporan gagal dikirim ke pasien.');
        }
    }
}
