<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;
use PDO;

final class Announcement
{
    private PDO $database;
public function __construct()
    {
        $this->database = Database::getConnection();
    }
public function getAll(): array
    {
        $stmt = $this->database->query(
            'SELECT announcements.*, users.name
             FROM announcements
             JOIN users ON announcements.created_by = users.id
             ORDER BY announcements.created_at DESC'
        );
        return $stmt->fetchAll();
    }

public function getById(int $id): ?array
{
    $stmt = $this->database->prepare(
        'SELECT * FROM announcements WHERE id = :id'
    );
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

public function create(string $title, string $content, int $userId): bool
{
    $stmt = $this->database->prepare(
        'INSERT INTO announcements (title, content, created_by)
         VALUES (:title, :content, :userId)'
    );
    return $stmt->execute([
        'title' => $title,
        'content' => $content,
        'userId' => $userId
    ]);
}

public function update(int $id, string $title, string $content): bool
{
    $stmt = $this->database->prepare(
        'UPDATE announcements
         SET title = :title, content = :content
         WHERE id = :id'
    );
    return $stmt->execute([
        'id' => $id,
        'title' => $title,
        'content' => $content
    ]);
}

public function delete(int $id): bool
{
    $stmt = $this->database->prepare(
        'DELETE FROM announcements WHERE id = :id'
    );

    return $stmt->execute(['id' => $id]);
}

}
