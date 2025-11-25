<?php

namespace src\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {

            $routePath = preg_replace('/\{([a-zA-Z0-9_]+)}/', '(?P<$1>[a-zA-Z0-9_-]+)', $route['path']);
            $routePath = '#^' . $routePath . '$#';

            if ($route['method'] === $requestMethod && preg_match($routePath, $requestPath, $matches)) {

                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                [$controllerClass, $method] = $route['handler'];
                $controller = new $controllerClass();
				
                call_user_func_array([$controller, $method], $params);
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}