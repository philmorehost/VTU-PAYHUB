<?php

namespace PayHub\Controllers;

/**
 * Base Controller
 */
abstract class BaseController
{
    protected $db;
    protected $auth;

    public function __construct($db, $auth)
    {
        $this->db = $db;
        $this->auth = $auth;
    }

    /**
     * Render view
     */
    protected function render($viewPath, $data = [])
    {
        extract($data);
        
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        
        return $content;
    }

    /**
     * JSON response
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }

    /**
     * Redirect
     */
    protected function redirect($path)
    {
        header("Location: {$path}");
        exit;
    }

    /**
     * Check authentication
     */
    protected function requireAuth()
    {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('/public/index.php?page=login');
        }
    }

    /**
     * Check admin role
     */
    protected function requireAdmin()
    {
        $this->requireAuth();
        
        if (!$this->auth->hasPermission('admin')) {
            http_response_code(403);
            return $this->json(['error' => 'Forbidden'], 403);
        }
    }
}
