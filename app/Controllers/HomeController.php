<?php

declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Comment;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home', [
            'pageTitle' => 'Lesplatform'
        ]);
    }

    public function lessons(): void
    {
        $lessonModel = new \App\Models\Lesson();
        $lessons = $lessonModel->getAll();

        $this->view('lessons/index', [
            'pageTitle' => 'Lessenoverzicht',
            'lessons' => $lessons
        ]);
    }

    public function lessonDetail(): void
    {
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: ?route=lessons');
        exit;
    }

    $model = new \App\Models\Lesson();
    $lesson = $model->getById($id);

    if (!$lesson) {
        header('Location: ?route=lessons');
        exit;
    }
    $comments = (new Comment())->getByLessonId($id);
        $this->view('lessons/detail', [
    'pageTitle' => 'Lesdetail',
    'lesson' => $lesson,
    'comments' => $comments
]);
    
}
}
