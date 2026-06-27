<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $path, string $handler): void  { $this->add('GET',  $path, $handler); }
    public function post(string $path, string $handler): void { $this->add('POST', $path, $handler); }

    private function add(string $method, string $path, string $handler): void {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function dispatch(string $uri, string $method): void {
        // Strip query string
        $uri = parse_url($uri, PHP_URL_PATH);

        // Strip known base paths so both /ipV6pro/ and /ipV6pro/public/ work
        foreach (['/ipV6pro/public', '/ipV6pro'] as $base) {
            if (str_starts_with($uri, $base)) {
                $uri = substr($uri, strlen($base));
                break;
            }
        }

        $uri = '/' . trim($uri, '/');
        if ($uri === '//') $uri = '/';

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route['path']);
            $pattern = '@^' . $pattern . '$@';
            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                [$class, $action] = explode('@', $route['handler']);
                $class = "App\\Controllers\\{$class}";
                (new $class())->$action(...$matches);
                return;
            }
        }

        http_response_code(404);
        require APP_ROOT . '/app/views/404.php';
    }
}
