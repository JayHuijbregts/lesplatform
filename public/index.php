<?php
declare(strict_types=1);
session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relativeClass = substr(
        $class,
        strlen($prefix)
    );
    $file = dirname(__DIR__)
        . '/app/'
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\LessonController;
use App\Controllers\CommentController;
use App\Controllers\AnnouncementController;

$route = $_GET['route'] ?? 'home';

switch ($route) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;
    case 'register':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
    case 'login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
    case 'logout':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            break;
        }
        (new AuthController())->logout();
        break;
    case 'lessons':
        if (empty($_SESSION['user_id'])) {
            header('Location: ?route=login');
            exit;
        }
        (new HomeController())->lessons();
        break;
    case 'lesson-detail':
        (new HomeController())->lessonDetail();
        break;
    case 'lesson-create':
       (new LessonController())->create();
        break;
    case 'lesson-edit':
       (new LessonController())->edit();
        break;
    case 'lesson-delete':
         (new LessonController())->delete();
         break;
    case 'comment-create':
         (new CommentController())->create();
         break;
    case 'announcements':
        (new AnnouncementController())->index();
        break;         
    case 'announcement-create':
        (new AnnouncementController())->create();
        break;
    case 'announcement-edit':
        (new AnnouncementController())->edit();
        break;
    case 'announcement-delete':
        (new AnnouncementController())->delete();
        break;
    case 'terms':
        $controller = new AuthController();
        $controller->showTerms();
        break;
    default:
        http_response_code(404);
        echo '404 - Pagina niet gevonden';
        break;
}