<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    private PDO $database;

    public function __construct()
    {
        $this->database = Database::getConnection();
    }

    public function emailExists(string $email): bool
    {
        $statement = $this->database->prepare(
            'SELECT id FROM users WHERE email = :email LIMIT 1'
        );

        $statement->execute([
            'email' => $email
        ]);

        return $statement->fetch() !== false;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, name, password, role FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        return $statement->fetch() ?: null;
    }

    public function create(
        string $name,
        string $email,
        string $passwordHash
    ): bool {
        $statement = $this->database->prepare(
            'INSERT INTO users (
                name,
                email,
                password,
                role,
                terms_accepted_at
            ) VALUES (
                :name,
                :email,
                :password,
                :role,
                NOW()
            )'
        );

        return $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
            'role' => 'student'
        ]);
    }
}