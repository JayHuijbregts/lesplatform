<?php

declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Announcement;

final class AnnouncementController extends Controller
{
    public function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?route=login');
            exit;
        }

        $announcements = (new Announcement())->getAll();

        $this->view('announcements/index', [
            'pageTitle' => 'Informatiekanaal',
            'announcements' => $announcements
        ]);
    }

public function create(): void
{
    if (empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'teacher') {
        header('Location: ?route=announcements');
        exit;
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $content === '' ||
            mb_strlen($title) > 150 ||
            strlen($content) > 65535) {
            echo 'Vul alle velden correct in.';
            return;
        }
        if (!(new Announcement())->create(
            $title,
            $content,
            (int) $_SESSION['user_id']
        )) {
            echo 'Opslaan mislukt.';
            return;
        }

        header('Location: ?route=announcements');
        exit;
    }

    $this->view('announcements/create', [
        'pageTitle' => 'Informatiebericht toevoegen'
    ]);
}

public function edit(): void
{
    if (empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'teacher') {
        header('Location: ?route=announcements');
        exit;
    }

    $id = (int) ($_GET['id'] ?? 0);

    $model = new Announcement();
    $announcement = $model->getById($id);

    if (!$announcement) {
        header('Location: ?route=announcements');
        exit;
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $content === '' ||
            mb_strlen($title) > 150 ||
            strlen($content) > 65535) {
            echo 'Vul alle velden correct in.';
            return;
        }

        if (!$model->update($id, $title, $content)) {
            echo 'Bewerken mislukt.';
            return;
        }

        header('Location: ?route=announcements');
        exit;
    }

    $this->view('announcements/edit', [
        'pageTitle' => 'Informatiebericht bewerken',
        'announcement' => $announcement
    ]);
}

public function delete(): void
{
    if (empty($_SESSION['user_id']) ||
        ($_SESSION['user_role'] ?? '') !== 'teacher') {
        header('Location: ?route=announcements');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        return;
    }

    if (empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? '')
        )) {
        http_response_code(403);
        echo 'Ongeldig verzoek.';
        return;
    }

    $id = (int) ($_POST['id'] ?? 0);

    $model = new Announcement();

    if (!$model->getById($id)) {
        echo 'Informatiebericht niet gevonden.';
        return;
    }

    if (!$model->delete($id)) {
        echo 'Verwijderen mislukt.';
        return;
    }

    header('Location: ?route=announcements');
    exit;
}

}
