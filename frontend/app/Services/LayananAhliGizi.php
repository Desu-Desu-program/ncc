<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use Ncc\Repositories\NutritionistRepository;
use RuntimeException;

final class NutritionistService
{
    public function __construct(
        private NutritionistRepository $nutritionistRepository,
        private FileUploadService $fileUploadService
    ) {
    }

    public function getDashboardSummary(int $nutritionistId, string $nutritionistName, string $today): array
    {
        return [
            'today_queue' => $this->nutritionistRepository->countTodayQueueByNutritionist($nutritionistName, $today),
            'total_queue' => $this->nutritionistRepository->countTotalQueueByNutritionist($nutritionistName),
            'completed_reports' => $this->nutritionistRepository->countCompletedReportsByNutritionist($nutritionistId),
            'upcoming_queue' => $this->nutritionistRepository->findUpcomingQueueByNutritionist($nutritionistName),
        ];
    }

    public function getQueue(string $nutritionistName): array
    {
        return $this->nutritionistRepository->findQueueByNutritionist($nutritionistName);
    }

    public function getPatient(int $patientId): array
    {
        $patient = $this->nutritionistRepository->findPatientById($patientId);
        if ($patient === null) {
            throw new RuntimeException('Data pasien tidak ditemukan.');
        }

        return $patient;
    }

    public function saveConsultationResult(int $patientId, int $nutritionistId, int $reservationId, string $conclusion, array $file): void
    {
        $conclusion = trim($conclusion);
        if ($patientId <= 0 || $nutritionistId <= 0 || $reservationId <= 0 || $conclusion === '') {
            throw new InvalidArgumentException('Data hasil konsultasi tidak lengkap.');
        }

        $attachment = $this->fileUploadService->uploadOptional($file, 'NCC_' . $patientId);

        if (!$this->nutritionistRepository->createResult($patientId, $nutritionistId, $reservationId, $conclusion, $attachment)) {
            throw new RuntimeException('Hasil konsultasi gagal disimpan.');
        }

        $this->nutritionistRepository->markReservationAsCompleted($reservationId);
    }

    public function getEditableResult(int $resultId, int $nutritionistId): array
    {
        $result = $this->nutritionistRepository->findResultByIdForNutritionist($resultId, $nutritionistId);
        if ($result === null) {
            throw new RuntimeException('Data tidak ditemukan atau Anda tidak memiliki akses.');
        }

        return $result;
    }

    public function updateConsultationResult(int $resultId, int $patientId, int $nutritionistId, string $conclusion, array $file, string $existingAttachment): void
    {
        $conclusion = trim($conclusion);
        if ($resultId <= 0 || $patientId <= 0 || $nutritionistId <= 0 || $conclusion === '') {
            throw new InvalidArgumentException('Data perubahan hasil konsultasi tidak lengkap.');
        }

        $this->getEditableResult($resultId, $nutritionistId);
        $attachment = $this->fileUploadService->replace($file, 'NCC_EDIT_' . $patientId, $existingAttachment);

        if (!$this->nutritionistRepository->updateResult($resultId, $conclusion, $attachment)) {
            throw new RuntimeException('Data dan lampiran gagal diperbarui.');
        }
    }

    public function getHistory(int $nutritionistId, string $keyword = ''): array
    {
        return $this->nutritionistRepository->findHistoryByNutritionist($nutritionistId, trim($keyword));
    }

    public function getChatContacts(int $nutritionistId): array
    {
        return $this->nutritionistRepository->findChatContacts($nutritionistId);
    }

    public function getActivePatient(int $patientId): ?array
    {
        if ($patientId <= 0) {
            return null;
        }

        return $this->nutritionistRepository->findPatientById($patientId);
    }

    public function getChatMessages(int $nutritionistId, int $patientId): array
    {
        if ($nutritionistId <= 0 || $patientId <= 0) {
            return [];
        }

        return $this->nutritionistRepository->findChatMessages($nutritionistId, $patientId);
    }
}
