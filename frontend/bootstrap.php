<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(static function (string $className): void {
    $prefix = 'Ncc\\';
    $baseDirectory = __DIR__ . '/app/';
    $classMap = [
        'Ncc\Config\DatabaseConfig' => __DIR__ . '/app/Config/KonfigurasiDatabase.php',
        'Ncc\Core\Database' => __DIR__ . '/app/Core/BasisData.php',
        'Ncc\Core\Response' => __DIR__ . '/app/Core/Respons.php',
        'Ncc\Core\SessionManager' => __DIR__ . '/app/Core/PengelolaSesi.php',
        'Ncc\Repositories\AdminRepository' => __DIR__ . '/app/Repositories/RepositoriAdmin.php',
        'Ncc\Repositories\NutritionistRepository' => __DIR__ . '/app/Repositories/RepositoriAhliGizi.php',
        'Ncc\Repositories\UserRepository' => __DIR__ . '/app/Repositories/RepositoriPengguna.php',
        'Ncc\Services\AdminService' => __DIR__ . '/app/Services/LayananAdmin.php',
        'Ncc\Services\AuthService' => __DIR__ . '/app/Services/LayananAutentikasi.php',
        'Ncc\Services\FileUploadService' => __DIR__ . '/app/Services/LayananUnggahBerkas.php',
        'Ncc\Services\MessageService' => __DIR__ . '/app/Services/LayananPesan.php',
        'Ncc\Services\NutritionistService' => __DIR__ . '/app/Services/LayananAhliGizi.php',
        'Ncc\Services\PasswordResetService' => __DIR__ . '/app/Services/LayananResetSandi.php',
        'Ncc\Services\RegistrationService' => __DIR__ . '/app/Services/LayananRegistrasi.php',
    ];

    if (strncmp($className, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    if (isset($classMap[$className]) && is_file($classMap[$className])) {
        require_once $classMap[$className];
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $filePath = $baseDirectory . str_replace('\\', '/', ltrim($relativeClass, '\\')) . '.php';

    if (is_file($filePath)) {
        require_once $filePath;
    }
});

$koneksi = Ncc\Core\Database::getInstance()->getConnection();
