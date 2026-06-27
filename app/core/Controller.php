<?php
namespace App\Core;

abstract class Controller {
    protected function view(string $view, array $data = [], string $layout = 'main'): void {
        extract($data);
        $viewFile = APP_ROOT . '/app/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) die("View not found: {$view}");

        if ($layout === 'none' || $layout === 'auth') {
            require $viewFile;
            return;
        }

        $content = $viewFile;
        require APP_ROOT . '/app/views/layouts/header.php';
        require APP_ROOT . '/app/views/layouts/sidebar.php';
        require $content;
        require APP_ROOT . '/app/views/layouts/footer.php';
    }

    protected function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path): void {
        header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
        exit;
    }

    protected function isAuthenticated(): bool {
        return isset($_SESSION['user_id']);
    }

    protected function requireAuth(): void {
        if (!$this->isAuthenticated()) $this->redirect('login');
    }

    protected function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    protected function csrfToken(): string {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    protected function verifyCsrf(): void {
        $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token)) {
            $this->json(['error' => 'Invalid CSRF token'], 403);
        }
    }

    protected function sanitize(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    protected function isPost(): bool  { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
    protected function isAjax(): bool  { return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'; }
}
