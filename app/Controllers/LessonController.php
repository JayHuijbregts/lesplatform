<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lesson;

final class LessonController extends Controller
{
    public function create(): void
    {
        if (($_SESSION['user_role'] ?? '') !== 'teacher') {
            header('Location: ?route=home');
            exit;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!hash_equals(
                $_SESSION['csrf_token'],
                (string) ($_POST['csrf_token'] ?? '')
            )) {
                http_response_code(403);
                echo 'Ongeldig verzoek.';
                return;
            }

            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $content = trim($_POST['content'] ?? '');

            if ($title === '' || $description === '' || $content === '') {
                echo 'Vul alle velden in.';
                return;
            }

            if (mb_strlen($title) > 150 || mb_strlen($description) > 255 || strlen($content) > 65535) {
                echo 'De ingevulde tekst is te lang.';
                return;
            }

            $lesson = new Lesson();

            if (!$lesson->create(
                $title,
                $description,
                $content,
                (int) $_SESSION['user_id']
            )) {
                echo 'De les kon niet worden opgeslagen.';
                return;
            }

            header('Location: ?route=lessons');
            exit;
        }

        $this->view('lessons/create', [
            'pageTitle' => 'Les toevoegen'
        ]);
    }
}
