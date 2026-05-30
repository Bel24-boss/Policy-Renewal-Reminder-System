<?php

namespace App\Core;

abstract class Controller {
    /**
     * Render a view file
     * 
     * @param string $view Path to view (e.g., 'auth/login')
     * @param array $data Data to pass to view
     */
    protected function render($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . "/../../views/{$view}.php";
        
        if (file_exists($viewFile)) {
            // Check if we should use layout
            if ($view !== 'auth/login') {
                require_once __DIR__ . "/../../views/layouts/header.php";
                require_once $viewFile;
                require_once __DIR__ . "/../../views/layouts/footer.php";
            } else {
                require_once $viewFile;
            }
        } else {
            die("View {$view} not found!");
        }
    }

    /**
     * Redirect to a URL
     * 
     * @param string $path
     */
    protected function redirect($path) {
        header("Location: " . APP_URL . $path);
        exit();
    }

    /**
     * Set a flash message
     */
    protected function setFlash($key, $message) {
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * Get and clear flash message
     */
    protected function getFlash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }

    /**
     * Generate CSRF token
     */
    protected function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get CSRF token for use in forms
     */
    protected function getCSRFToken() {
        return $this->generateCSRFToken();
    }

    /**
     * Validate CSRF token from POST request
     */
    protected function validateCSRFToken() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }

        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (empty($token) || empty($sessionToken)) {
            return false;
        }

        // Use hash_equals for timing-safe comparison
        if (!hash_equals($sessionToken, $token)) {
            return false;
        }

        return true;
    }
}

