<?php
declare(strict_types=1);

namespace Ncc\Services;

use InvalidArgumentException;
use RuntimeException;

final class FileUploadService
{
    private const DEFAULT_ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    private const DEFAULT_ALLOWED_MIME_TYPES = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'pdf' => ['application/pdf'],
    ];
    private const DEFAULT_MAX_SIZE = 5242880;

    public function __construct(private string $targetDirectory)
    {
    }

    public function uploadOptional(
        array $file,
        string $generatedNamePrefix,
        array $allowedExtensions = self::DEFAULT_ALLOWED_EXTENSIONS,
        int $maxSize = self::DEFAULT_MAX_SIZE
    ): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE || empty($file['name'])) {
            return '';
        }

        return $this->upload($file, $generatedNamePrefix, $allowedExtensions, $maxSize);
    }

    public function upload(
        array $file,
        string $generatedNamePrefix,
        array $allowedExtensions = self::DEFAULT_ALLOWED_EXTENSIONS,
        int $maxSize = self::DEFAULT_MAX_SIZE
    ): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload file gagal diproses.');
        }

        $originalName = (string) ($file['name'] ?? '');
        $temporaryPath = (string) ($file['tmp_name'] ?? '');
        $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new InvalidArgumentException(
                'Format file harus ' . strtoupper(implode(', ', $allowedExtensions)) . '.'
            );
        }

        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('File upload tidak valid.');
        }

        $fileSize = (int) ($file['size'] ?? 0);
        if ($fileSize <= 0 || $fileSize > $maxSize) {
            throw new InvalidArgumentException('Ukuran file melebihi batas yang diizinkan.');
        }

        $mimeType = $this->detectMimeType($temporaryPath);
        $allowedMimeTypes = self::DEFAULT_ALLOWED_MIME_TYPES[$extension] ?? [];
        if ($allowedMimeTypes !== [] && !in_array($mimeType, $allowedMimeTypes, true)) {
            throw new InvalidArgumentException('Tipe file upload tidak sesuai dengan format yang diperbolehkan.');
        }

        if (!is_dir($this->targetDirectory) && !mkdir($concurrentDirectory = $this->targetDirectory, 0777, true) && !is_dir($concurrentDirectory)) {
            throw new RuntimeException('Folder lampiran tidak dapat dibuat.');
        }

        $newFileName = $generatedNamePrefix . '_' . time() . '.' . $extension;
        $destinationPath = $this->targetDirectory . DIRECTORY_SEPARATOR . $newFileName;

        if (!move_uploaded_file($temporaryPath, $destinationPath)) {
            throw new RuntimeException('File gagal dipindahkan ke folder penyimpanan.');
        }

        return $newFileName;
    }

    public function replace(
        array $file,
        string $generatedNamePrefix,
        string $existingFileName = '',
        array $allowedExtensions = self::DEFAULT_ALLOWED_EXTENSIONS,
        int $maxSize = self::DEFAULT_MAX_SIZE
    ): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE || empty($file['name'])) {
            return $existingFileName;
        }

        $newFileName = $this->upload($file, $generatedNamePrefix, $allowedExtensions, $maxSize);

        if ($existingFileName !== '') {
            $this->delete($existingFileName);
        }

        return $newFileName;
    }

    public function delete(string $fileName): void
    {
        if ($fileName === '') {
            return;
        }

        $existingFilePath = $this->targetDirectory . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($existingFilePath)) {
            unlink($existingFilePath);
        }
    }

    private function detectMimeType(string $temporaryPath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            throw new RuntimeException('Ekstensi fileinfo tidak tersedia untuk validasi upload.');
        }

        $mimeType = (string) finfo_file($finfo, $temporaryPath);
        finfo_close($finfo);

        return $mimeType;
    }
}
