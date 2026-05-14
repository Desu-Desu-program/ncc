<?php
declare(strict_types=1);

namespace Ncc\Repositories;

use mysqli;

final class UserRepository
{
    private mysqli $connection;

    private array $sources = [
        'admin' => [
            'table' => 'admin',
            'id_column' => 'id_admin',
            'email_column' => 'email_admin',
            'name_column' => 'nama_admin',
            'session_id_key' => 'id_admin',
            'redirect' => 'admin/dashboard.php',
        ],
        'ahli_gizi' => [
            'table' => 'ahli_gizi',
            'id_column' => 'id_ahli_gizi',
            'email_column' => 'email_ahli_gizi',
            'name_column' => 'nama_ahli_gizi',
            'session_id_key' => 'id_ahli_gizi',
            'redirect' => 'ahli_gizi/dashboard.php',
        ],
        'pasien' => [
            'table' => 'pasien',
            'id_column' => 'id_pasien',
            'email_column' => 'email_pasien',
            'name_column' => 'nama_lengkap',
            'session_id_key' => 'id_pasien',
            'redirect' => 'pages_pasien/beranda.php',
        ],
    ];

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function findByEmail(string $email): ?array
    {
        foreach ($this->sources as $role => $source) {
            $query = sprintf(
                'SELECT * FROM %s WHERE %s = ? LIMIT 1',
                $source['table'],
                $source['email_column']
            );

            $statement = $this->connection->prepare($query);
            $statement->bind_param('s', $email);
            $statement->execute();
            $result = $statement->get_result();
            $row = $result->fetch_assoc();
            $statement->close();

            if ($row !== null) {
                return [
                    'role' => $role,
                    'id' => (int) $row[$source['id_column']],
                    'email' => (string) $row[$source['email_column']],
                    'name' => (string) $row[$source['name_column']],
                    'password' => (string) $row['password'],
                    'session_id_key' => $source['session_id_key'],
                    'redirect' => $source['redirect'],
                    'table' => $source['table'],
                    'email_column' => $source['email_column'],
                    'raw' => $row,
                ];
            }
        }

        return null;
    }

    public function updatePasswordByEmail(string $email, string $hashedPassword): bool
    {
        $user = $this->findByEmail($email);

        if ($user === null) {
            return false;
        }

        $query = sprintf(
            'UPDATE %s SET password = ? WHERE %s = ?',
            $user['table'],
            $user['email_column']
        );

        $statement = $this->connection->prepare($query);
        $statement->bind_param('ss', $hashedPassword, $email);
        $statement->execute();
        $affectedRows = $statement->affected_rows;
        $statement->close();

        return $affectedRows >= 0;
    }

    public function emailExistsForPatient(string $email): bool
    {
        $statement = $this->connection->prepare('SELECT id_pasien FROM pasien WHERE email_pasien = ? LIMIT 1');
        $statement->bind_param('s', $email);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row !== null;
    }

    public function usernameExists(string $username): bool
    {
        $statement = $this->connection->prepare('SELECT id_pasien FROM pasien WHERE username = ? LIMIT 1');
        $statement->bind_param('s', $username);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return $row !== null;
    }

    public function createPatient(array $patientData): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO pasien (username, nama_lengkap, email_pasien, no_telp, alamat, password) VALUES (?, ?, ?, ?, ?, ?)'
        );

        $statement->bind_param(
            'ssssss',
            $patientData['username'],
            $patientData['nama_lengkap'],
            $patientData['email'],
            $patientData['no_telp'],
            $patientData['alamat'],
            $patientData['password']
        );

        $success = $statement->execute();
        $statement->close();

        return $success;
    }

}
