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

public function edit(): void
{
    if (($_SESSION['user_role'] ?? '') !== 'teacher') {
        header('Location: ?route=home');
        exit;
    }

    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    $id = (int) ($_GET['id'] ?? 0);
    $lessonModel = new Lesson();
    $lesson = $lessonModel->getById($id);

    if (!$lesson) {
        http_response_code(404);
        echo 'Les niet gevonden.';
        return;
    }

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

        if (!$lessonModel->update($id, $title, $description, $content)) {
            echo 'De les kon niet worden aangepast.';
            return;
        }

        header('Location: ?route=lessons');
        exit;
    }

    $this->view('lessons/edit', [
        'pageTitle' => 'Les aanpassen',
        'lesson' => $lesson
    ]);
}

public function delete(): void
{
    if (($_SESSION['user_role'] ?? '') !== 'teacher') {
        header('Location: ?route=home');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        return;
    }

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? '')
        )
    ) {
        http_response_code(403);
        echo 'Ongeldig verzoek.';
        return;
    }

    $id = (int) ($_POST['id'] ?? 0);
    $lessonModel = new Lesson();

    if (!$lessonModel->getById($id)) {
        http_response_code(404);
        echo 'Les niet gevonden.';
        return;
    }

    if (!$lessonModel->delete($id)) {
        echo 'De les kon niet worden verwijderd.';
        return;
    }

    header('Location: ?route=lessons');
    exit;
}

}
