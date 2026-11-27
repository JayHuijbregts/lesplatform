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
public function create(string $title, string $description, string $content, int $userId): bool
{
    $stmt = $this->database->prepare(
        'INSERT INTO lessons (title, description, content, created_by)
         VALUES (:title, :description, :content, :userId)'
    );

    return $stmt->execute([
        'title' => $title,
        'description' => $description,
        'content' => $content,
        'userId' => $userId
    ]);
}

public function update(int $id, string $title, string $description, string $content): bool
{
    $stmt = $this->database->prepare(
        'UPDATE lessons
         SET title = :title,
             description = :description,
             content = :content
         WHERE id = :id'
    );

    return $stmt->execute([
        'id' => $id,
        'title' => $title,
        'description' => $description,
        'content' => $content
    ]);
}

public function delete(int $id): bool
{
    $stmt = $this->database->prepare(
        'DELETE FROM lessons WHERE id = :id'
    );

    return $stmt->execute([
        'id' => $id
    ]);
}

}


