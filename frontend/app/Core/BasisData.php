<?php
declare(strict_types=1);

namespace Ncc\Core;

use mysqli;
use mysqli_sql_exception;
use Ncc\Config\DatabaseConfig;
use RuntimeException;

final class Database
{
    private static ?self $instance = null;

    private mysqli $connection;

    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->connection = new mysqli(
                DatabaseConfig::HOST,
                DatabaseConfig::USERNAME,
                DatabaseConfig::PASSWORD,
                DatabaseConfig::DATABASE,
                DatabaseConfig::PORT
            );
            $this->connection->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $exception) {
            throw new RuntimeException('Koneksi ke database gagal: ' . $exception->getMessage(), 0, $exception);
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}
