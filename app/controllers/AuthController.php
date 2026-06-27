<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Log;

class AuthController extends Controller {
    private User $user;
    private Log $log;

    public function __construct() {
        $this->user = new User();
        $this->log  = new Log();
    }

    public function login(): void {
        if ($this->isAuthenticated()) { $this->redirect('dashboard'); return; }

        $error = null;
        if ($this->isPost()) {
            $email    = $this->sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user     = $this->user->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user']    = $user;
                $this->user->updateLastLogin($user['id']);
                $this->log->write('info', "User logged in", 'auth', null, $user['id']);
                $this->redirect('dashboard');
            } else {
                $this->log->write('warning', "Failed login for: {$email}", 'security');
                $error = 'Invalid credentials. Try admin@ipv6pro.local / password';
            }
        }

        $csrf = $this->csrfToken();
        $this->view('auth.login', compact('csrf', 'error'), 'auth');
    }

    public function register(): void {
        if ($this->isAuthenticated()) { $this->redirect('dashboard'); return; }

        $error = null;
        if ($this->isPost()) {
            $name     = $this->sanitize($_POST['name'] ?? '');
            $email    = $this->sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (strlen($password) < 8) {
                $error = 'Password must be at least 8 characters.';
            } elseif ($this->user->emailExists($email)) {
                $error = 'Email already in use.';
            } else {
                $id = $this->user->create(compact('name', 'email', 'password'));
                $user = $this->user->findById($id);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user']    = $user;
                $this->log->write('info', "New user registered: {$email}", 'auth');
                $this->redirect('dashboard');
            }
        }

        $csrf = $this->csrfToken();
        $this->view('auth.register', compact('csrf', 'error'), 'auth');
    }

    public function logout(): void {
        if ($uid = $_SESSION['user_id'] ?? null) {
            $this->log->write('info', 'User logged out', 'auth', null, $uid);
        }
        session_destroy();
        $this->redirect('login');
    }
}
