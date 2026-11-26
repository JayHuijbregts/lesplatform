<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Lesson
{
    private PDO $database;

    public function __construct()
    {
        $this->database = Database::getConnection();
    }

    public function getAll(): array
    {
        $statement = $this->database->query(
            'SELECT id, title, description
             FROM lessons
             ORDER BY id DESC'
        );

        return $statement->fetchAll();
    }
    
public function getById(int $id): ?array
{
    $stmt = $this->database->prepare(
        'SELECT * FROM lessons WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);

    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    return $lesson ?: null;
}

}
