<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    public function showRegister(): void
    {
        $this->view('auth/register', [
            'pageTitle' => 'Registreren',
            'errors' => [],
            'old' => [],
            'csrfToken' => $this->getCsrfToken(),
            'success' => isset($_GET['success'])
        ]);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?route=register');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';
        $termsAccepted = isset($_POST['terms']);
        $csrfToken = $_POST['csrf_token'] ?? '';

        $errors = [];

        if (!$this->validateCsrfToken($csrfToken)) {
            $errors[] = 'Het formulier is verlopen. Probeer het opnieuw.';
        }

        if ($name === '') {
            $errors[] = 'Vul je naam in.';
        } elseif (strlen($name) < 2) {
            $errors[] = 'Je naam moet minimaal 2 tekens bevatten.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Je naam mag maximaal 100 tekens bevatten.';
        }

        if ($email === '') {
            $errors[] = 'Vul je e-mailadres in.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Vul een geldig e-mailadres in.';
        } elseif (strlen($email) > 255) {
            $errors[] = 'Het e-mailadres is te lang.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Het wachtwoord moet minimaal 8 tekens bevatten.';
        }

        if ($password !== $passwordConfirmation) {
            $errors[] = 'De wachtwoorden komen niet overeen.';
        }

        if (!$termsAccepted) {
            $errors[] = 'Je moet de algemene voorwaarden accepteren.';
        }

        $user = new User();

        if ($email !== '' && $user->emailExists($email)) {
            $errors[] = 'Er bestaat al een account met dit e-mailadres.';
        }

        if (!empty($errors)) {
            $this->view('auth/register', [
                'pageTitle' => 'Registreren',
                'errors' => $errors,
                'old' => [
                    'name' => $name,
                    'email' => $email
                ],
                'csrfToken' => $this->getCsrfToken(),
                'success' => false
            ]);

            return;
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $user->create(
            $name,
            $email,
            $passwordHash
        );

        header('Location: ?route=register&success=1');
        exit;
    }

    public function showLogin(): void
    {
        $this->view('auth/login', [
            'pageTitle' => 'Inloggen',
            'error' => '',
            'csrfToken' => $this->getCsrfToken()
        ]);
    }

    public function login(): void
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $token = (string) ($_POST['csrf_token'] ?? '');

        if (!$this->validateCsrfToken($token)) {
            $error = 'Formulier verlopen. Probeer opnieuw.';
        } else {
            $user = (new User())->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header('Location: ?route=lessons');
                exit;
            }

            $error = 'E-mailadres of wachtwoord is onjuist.';
        }

        $this->view('auth/login', [
            'pageTitle' => 'Inloggen',
            'error' => $error,
            'csrfToken' => $this->getCsrfToken()
        ]);
    }

    public function logout(): void
    {
        if (!$this->validateCsrfToken((string) ($_POST['csrf_token'] ?? ''))) {
            http_response_code(403);
            echo 'Ongeldig verzoek.';
            return;
        }

        $_SESSION = [];
        session_destroy();
        header('Location: ?route=login');
        exit;
    }

    public function showTerms(): void
    {
        $this->view('terms', [
            'pageTitle' => 'Algemene voorwaarden'
        ]);
    }

    private function getCsrfToken(): string
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token'])
        ) {
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_token'];
    }

    private function validateCsrfToken(string $token): bool
    {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals(
            $_SESSION['csrf_token'],
            $token
        );
    }
}