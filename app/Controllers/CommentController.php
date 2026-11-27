<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Comment;
use App\Models\Lesson;

final class CommentController extends Controller
{
    public function create(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?route=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? ''))) {
            http_response_code(403);
            echo 'Ongeldig verzoek.';
            return;
        }

        $lessonId = (int) ($_POST['lesson_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if (!(new Lesson())->getById($lessonId)) {
            echo 'Les niet gevonden.';
            return;
        }

        if ($content === '' || mb_strlen($content) > 1000) {
            echo 'Vul een opmerking van maximaal 1000 tekens in.';
            return;
        }

        if (!(new Comment())->create(
            $lessonId,
            (int) $_SESSION['user_id'],
            $content
        )) {
            echo 'Opmerking opslaan mislukt.';
            return;
        }

        header('Location: ?route=lesson-detail&id=' . $lessonId);
        exit;
    }
}
