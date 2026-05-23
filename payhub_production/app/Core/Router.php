<?php

namespace PayHub\Core;

/**
 * Request Router
 * Routes HTTP requests to appropriate controllers
 */
class Router
{
    private $routes = [];
    private $db;
    private $auth;

    public function __construct($db, $auth)
    {
        $this->db = $db;
        $this->auth = $auth;
    }

    /**
     * Register route
     */
    public function register($method, $path, $controller, $action, $requiresAuth = true)
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
            'requiresAuth' => $requiresAuth
        ];
    }

    /**
     * Dispatch request
     */
    public function dispatch($method, $path)
    {
        $path = strtok($path, '?'); // Remove query string

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path)) {
                // Check authentication
                if ($route['requiresAuth'] && !$this->auth->isLoggedIn()) {
                    return $this->unauthorized();
                }

                // Load controller
                $controllerClass = "\\PayHub\\Controllers\\" . $route['controller'];
                $controller = new $controllerClass($this->db, $this->auth);

                // Call action
                $action = $route['action'];
                return $controller->$action();
            }
        }

        return $this->notFound();
    }

    /**
     * Match path pattern
     */
    private function matchPath($pattern, $path)
    {
        $pattern = str_replace('{id}', '(\d+)', $pattern);
        $pattern = str_replace('{slug}', '([a-zA-Z0-9-]+)', $pattern);

        return preg_match("#^{$pattern}$#", $path);
    }

    /**
     * Unauthorized response
     */
    private function unauthorized()
    {
        http_response_code(401);
        return json_encode(['error' => 'Unauthorized']);
    }

    /**
     * Not found response
     */
    private function notFound()
    {
        http_response_code(404);
        return json_encode(['error' => 'Not found']);
    }
}
