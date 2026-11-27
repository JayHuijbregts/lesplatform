<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Comment
{
    private \PDO $database;

    public function __construct()
    {
        $this->database = Database::getConnection();
    }

    public function getByLessonId(int $lessonId): array
    {
        $stmt = $this->database->prepare(
            'SELECT comments.*, users.name
             FROM comments
             JOIN users ON comments.user_id = users.id
             WHERE comments.lesson_id = :lessonId
             ORDER BY comments.created_at DESC'
        );

        $stmt->execute(['lessonId' => $lessonId]);

        return $stmt->fetchAll();
    }

    public function create(int $lessonId, int $userId, string $content): bool
    {
        $stmt = $this->database->prepare(
            'INSERT INTO comments (lesson_id, user_id, content)
             VALUES (:lessonId, :userId, :content)'
        );

        return $stmt->execute([
            'lessonId' => $lessonId,
            'userId' => $userId,
            'content' => $content
        ]);
    }
}