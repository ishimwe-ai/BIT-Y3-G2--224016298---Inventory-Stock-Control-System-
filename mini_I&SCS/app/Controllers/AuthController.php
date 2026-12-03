<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\User;

final class AuthController extends BaseController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(403);
                $_SESSION['flash_error'] = 'Invalid security token.';
                $this->render('auth/login', ['appName' => 'Inventory & Stock Control']);
                return;
            }

            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                $_SESSION['flash_error'] = 'Enter a valid email and password.';
                $this->render('auth/login', ['appName' => 'Inventory & Stock Control']);
                return;
            }

            $user = (new User($this->db))->findByEmail($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $_SESSION['flash_error'] = 'Invalid email or password.';
                $this->render('auth/login', ['appName' => 'Inventory & Stock Control']);
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role'],
            ];
            $_SESSION['flash_success'] = 'You have signed in successfully.';
            $this->redirect('dashboard');
        }

        $this->render('auth/login', ['appName' => 'Inventory & Stock Control']);
    }

    public function register(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('dashboard');
        }

        $old = ['username' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'username' => trim((string) ($_POST['username'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
            ];
            $password = (string) ($_POST['password'] ?? '');
            $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

            if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(403);
                $_SESSION['flash_error'] = 'Invalid security token. Please try again.';
                $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
                return;
            }

            if (
                $old['username'] === ''
                || strlen($old['username']) > 100
                || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)
                || strlen($old['email']) > 255
            ) {
                $_SESSION['flash_error'] = 'Enter a username (up to 100 characters) and a valid email address.';
                $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
                return;
            }

            if (strlen($password) < 8 || strlen($password) > 72) {
                $_SESSION['flash_error'] = 'Choose a password between 8 and 72 bytes.';
                $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
                return;
            }

            if (!hash_equals($password, $passwordConfirmation)) {
                $_SESSION['flash_error'] = 'The password confirmation does not match.';
                $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
                return;
            }

            try {
                (new User($this->db))->createStaff($old['username'], $old['email'], password_hash($password, PASSWORD_DEFAULT));
            } catch (\PDOException $exception) {
                if ($exception->getCode() !== '23000') {
                    throw $exception;
                }

                $_SESSION['flash_error'] = 'That username or email is already registered.';
                $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
                return;
            }

            $_SESSION['flash_success'] = 'Staff account created. You can now sign in.';
            $this->redirect('login');
        }

        $this->render('auth/register', ['appName' => 'Inventory & Stock Control', 'old' => $old]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['flash_success'] = 'You have signed out successfully.';
        $this->redirect('login');
    }
}
