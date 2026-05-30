<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\ActivityLog;

class AuthController extends Controller {
    private $userModel;
    private $logger;

    public function __construct() {
        $this->userModel = new User();
        $this->logger = new ActivityLog();
    }

    public function showLoginForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/index.php?route=dashboard');
        }
        $this->render('auth/login', [
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function login() {
        // Validate CSRF token
        if (!$this->validateCSRFToken()) {
            $this->setFlash('error', 'Security validation failed. Please try again.');
            $this->showLoginForm();
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->setFlash('error', 'Please fill in all fields.');
            $this->showLoginForm();
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];

            $this->userModel->updateLastLogin($user['id']);
            $this->logger->log($user['id'], 'LOGIN', 'User logged into the system.');

            $this->redirect('/index.php?route=dashboard');
        } else {
            // Failure
            $this->setFlash('error', 'Invalid email or password.');
            $this->showLoginForm();
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logger->log($_SESSION['user_id'], 'LOGOUT', 'User logged out.');
        }
        
        session_destroy();
        header("Location: " . APP_URL . "/index.php?route=login");
        exit();
    }
}
