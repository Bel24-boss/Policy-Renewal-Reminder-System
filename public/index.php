<?php

// Load Configuration and Autoloader
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoloader.php';

// Simple Router implementation
$route = $_GET['route'] ?? 'dashboard';

// Basic Auth Check for all routes except login
if ($route !== 'login' && !isset($_SESSION['user_id'])) {
    header("Location: " . APP_URL . "/index.php?route=login");
    exit();
}

// Router Logic
switch ($route) {
    case 'login':
        $controller = new \App\Controllers\AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLoginForm();
        }
        break;

    case 'logout':
        $controller = new \App\Controllers\AuthController();
        $controller->logout();
        break;

    case 'dashboard':
        $controller = new \App\Controllers\DashboardController();
        $controller->index();
        break;

    case 'policies':
        $controller = new \App\Controllers\PolicyController();
        $action = $_GET['action'] ?? 'list';
        switch ($action) {
            case 'create': $controller->create(); break;
            case 'edit': $controller->edit($_GET['id'] ?? null); break;
            case 'delete': $controller->delete($_GET['id'] ?? null); break;
            case 'view': $controller->view($_GET['id'] ?? null); break;
            default: $controller->index(); break;
        }
        break;

    case 'users':
        $controller = new \App\Controllers\UserController();
        $action = $_GET['action'] ?? 'list';
        switch ($action) {
            case 'create': $controller->create(); break;
            case 'edit': $controller->edit($_GET['id'] ?? null); break;
            case 'delete': $controller->delete($_GET['id'] ?? null); break;
            case 'toggle-status': $controller->toggleStatus($_GET['id'] ?? null); break;
            default: $controller->index(); break;
        }
        break;

    case 'documents':
        $controller = new \App\Controllers\DocumentController();
        $action = $_GET['action'] ?? 'list';
        switch ($action) {
            case 'upload': $controller->upload(); break;
            case 'delete': $controller->delete($_GET['id'] ?? null); break;
            case 'download': $controller->download($_GET['id'] ?? null); break;
            default: $controller->index(); break;
        }
        break;

    default:
        // 404
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}
