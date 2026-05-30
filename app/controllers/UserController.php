<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use App\Services\ValidationService;

class UserController extends Controller {
    private $userModel;
    private $logger;

    public function __construct() {
        if ($_SESSION['user_role'] !== 'Admin') {
            $this->setFlash('error', 'Unauthorized access.');
            $this->redirect('/index.php?route=dashboard');
        }
        $this->userModel = new User();
        $this->logger = new ActivityLog();
    }

    public function index() {
        $users = $this->userModel->all();
        $this->render('users/index', [
            'title' => 'User Management',
            'route' => 'users',
            'users' => $users,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF token
            if (!$this->validateCSRFToken()) {
                $this->setFlash('error', 'Security validation failed. Please try again.');
                $this->create();
                return;
            }

            try {
                // Validate all inputs
                ValidationService::validateFullName($_POST['full_name']);
                ValidationService::validateEmail($_POST['email']);
                ValidationService::validatePassword($_POST['password']);
                ValidationService::validateUserRole($_POST['role']);
                ValidationService::validateUserStatus($_POST['status'] ?? 'Active');

                $data = [
                    'full_name' => ValidationService::sanitizeString($_POST['full_name']),
                    'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                    'password' => $_POST['password'],
                    'role' => $_POST['role'],
                    'status' => $_POST['status'] ?? 'Active'
                ];

                if ($this->userModel->create($data)) {
                    $this->logger->log($_SESSION['user_id'], 'USER_CREATE', "Created user {$data['email']}");
                    $this->setFlash('success', 'User created successfully.');
                    $this->redirect('/index.php?route=users');
                } else {
                    $this->setFlash('error', 'Failed to create user. Email may already exist.');
                }
            } catch (\Exception $e) {
                $this->setFlash('error', $e->getMessage());
            }
        }

        $this->render('users/create', [
            'title' => 'Add New User',
            'route' => 'users',
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function edit($id) {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/index.php?route=users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF token
            if (!$this->validateCSRFToken()) {
                $this->setFlash('error', 'Security validation failed. Please try again.');
                $this->edit($id);
                return;
            }

            try {
                // Validate all inputs
                ValidationService::validateFullName($_POST['full_name']);
                ValidationService::validateEmail($_POST['email']);
                ValidationService::validateUserRole($_POST['role']);
                ValidationService::validateUserStatus($_POST['status']);

                $data = [
                    'full_name' => ValidationService::sanitizeString($_POST['full_name']),
                    'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                    'role' => $_POST['role'],
                    'status' => $_POST['status'],
                    'password' => ''
                ];

                // If password is provided, validate and include it
                if (!empty($_POST['password'])) {
                    ValidationService::validatePassword($_POST['password']);
                    $data['password'] = $_POST['password'];
                }

                if ($this->userModel->update($id, $data)) {
                    $this->logger->log($_SESSION['user_id'], 'USER_UPDATE', "Updated user {$data['email']}");
                    $this->setFlash('success', 'User updated successfully.');
                    $this->redirect('/index.php?route=users');
                } else {
                    $this->setFlash('error', 'Failed to update user.');
                }
            } catch (\Exception $e) {
                $this->setFlash('error', $e->getMessage());
            }
        }

        $this->render('users/edit', [
            'title' => 'Edit User',
            'route' => 'users',
            'user' => $user,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCSRFToken()) {
            $this->setFlash('error', 'Security validation failed. Please try again.');
            $this->redirect('/index.php?route=users');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/index.php?route=users');
        }

        // Prevent self-deletion
        if ($id == $_SESSION['user_id']) {
            $this->setFlash('error', 'You cannot delete your own account.');
            $this->redirect('/index.php?route=users');
        }

        if ($this->userModel->delete($id)) {
            $this->logger->log($_SESSION['user_id'], 'USER_DELETE', "Deleted user {$user['email']}");
            $this->setFlash('success', 'User deleted successfully.');
        } else {
            $this->setFlash('error', 'Failed to delete user.');
        }
        $this->redirect('/index.php?route=users');
    }

    public function toggleStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCSRFToken()) {
            $this->setFlash('error', 'Security validation failed. Please try again.');
            $this->redirect('/index.php?route=users');
        }

        $user = $this->userModel->find($id);
        if ($user) {
            $newStatus = ($user['status'] === 'Active') ? 'Inactive' : 'Active';
            $this->userModel->update($id, [
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'status' => $newStatus,
                'password' => ''
            ]);
            $this->logger->log($_SESSION['user_id'], 'USER_STATUS', "Changed status of {$user['email']} to $newStatus");
            $this->setFlash('success', 'User status updated.');
        }
        $this->redirect('/index.php?route=users');
    }
}
