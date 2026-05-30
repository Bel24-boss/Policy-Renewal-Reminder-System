<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Policy;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Services\ValidationService;

class PolicyController extends Controller {
    private $policyModel;
    private $logger;
    private $documentModel;

    public function __construct() {
        $this->policyModel = new Policy();
        $this->logger = new ActivityLog();
        $this->documentModel = new Document();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        
        $policies = $this->policyModel->search($search, $status);

        $this->render('policies/index', [
            'title' => 'Policy Management',
            'route' => 'policies',
            'policies' => $policies,
            'search' => $search,
            'status' => $status,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function view($id) {
        if (!$id) $this->redirect('/index.php?route=policies');
        
        $policy = $this->policyModel->find($id);
        if (!$policy) {
            $this->setFlash('error', 'Policy not found.');
            $this->redirect('/index.php?route=policies');
        }

        $documents = $this->documentModel->getByPolicyId($id);

        $this->render('policies/view', [
            'title' => 'View Policy: ' . $policy['policy_number'],
            'route' => 'policies',
            'policy' => $policy,
            'documents' => $documents,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function create() {
        if ($_SESSION['user_role'] === 'Viewer') {
            $this->setFlash('error', 'Unauthorized access.');
            $this->redirect('/index.php?route=policies');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF token
            if (!$this->validateCSRFToken()) {
                $this->setFlash('error', 'Security validation failed. Please try again.');
                $this->create();
                return;
            }

            try {
                // Validate all inputs
                ValidationService::validatePolicyNumber($_POST['policy_number']);
                ValidationService::validateClientName($_POST['client_name']);
                ValidationService::validateInsuranceType($_POST['insurance_type']);
                ValidationService::validatePremiumAmount($_POST['premium_amount']);
                ValidationService::validateDate($_POST['start_date']);
                ValidationService::validateDate($_POST['renewal_date']);
                ValidationService::validateRenewalDate($_POST['start_date'], $_POST['renewal_date']);
                ValidationService::validatePolicyStatus($_POST['status']);

                $data = [
                    'policy_number' => ValidationService::sanitizeString($_POST['policy_number']),
                    'client_name' => ValidationService::sanitizeString($_POST['client_name']),
                    'insurance_type' => ValidationService::sanitizeString($_POST['insurance_type']),
                    'premium_amount' => floatval($_POST['premium_amount']),
                    'start_date' => $_POST['start_date'],
                    'renewal_date' => $_POST['renewal_date'],
                    'status' => $_POST['status']
                ];

                if ($this->policyModel->create($data)) {
                    $this->logger->log($_SESSION['user_id'], 'POLICY_CREATE', "Created policy {$data['policy_number']}");
                    $this->setFlash('success', 'Policy created successfully.');
                    $this->redirect('/index.php?route=policies');
                } else {
                    $this->setFlash('error', 'Failed to create policy. Policy number may already exist.');
                }
            } catch (\Exception $e) {
                $this->setFlash('error', $e->getMessage());
            }
        }

        $this->render('policies/create', [
            'title' => 'Create New Policy',
            'route' => 'policies',
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function edit($id) {
        if ($_SESSION['user_role'] === 'Viewer') {
            $this->setFlash('error', 'Unauthorized access.');
            $this->redirect('/index.php?route=policies');
        }

        $policy = $this->policyModel->find($id);
        if (!$policy) {
            $this->setFlash('error', 'Policy not found.');
            $this->redirect('/index.php?route=policies');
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
                ValidationService::validatePolicyNumber($_POST['policy_number']);
                ValidationService::validateClientName($_POST['client_name']);
                ValidationService::validateInsuranceType($_POST['insurance_type']);
                ValidationService::validatePremiumAmount($_POST['premium_amount']);
                ValidationService::validateDate($_POST['start_date']);
                ValidationService::validateDate($_POST['renewal_date']);
                ValidationService::validateRenewalDate($_POST['start_date'], $_POST['renewal_date']);
                ValidationService::validatePolicyStatus($_POST['status']);

                $data = [
                    'policy_number' => ValidationService::sanitizeString($_POST['policy_number']),
                    'client_name' => ValidationService::sanitizeString($_POST['client_name']),
                    'insurance_type' => ValidationService::sanitizeString($_POST['insurance_type']),
                    'premium_amount' => floatval($_POST['premium_amount']),
                    'start_date' => $_POST['start_date'],
                    'renewal_date' => $_POST['renewal_date'],
                    'status' => $_POST['status']
                ];

                if ($this->policyModel->update($id, $data)) {
                    $this->logger->log($_SESSION['user_id'], 'POLICY_UPDATE', "Updated policy {$data['policy_number']}");
                    $this->setFlash('success', 'Policy updated successfully.');
                    $this->redirect('/index.php?route=policies');
                } else {
                    $this->setFlash('error', 'Failed to update policy.');
                }
            } catch (\Exception $e) {
                $this->setFlash('error', $e->getMessage());
            }
        }

        $this->render('policies/edit', [
            'title' => 'Edit Policy',
            'route' => 'policies',
            'policy' => $policy,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }

    public function delete($id) {
        if ($_SESSION['user_role'] === 'Viewer') {
            $this->setFlash('error', 'Unauthorized access.');
        } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCSRFToken()) {
            $this->setFlash('error', 'Security validation failed. Please try again.');
        } else {
            $policy = $this->policyModel->find($id);
            if ($policy && $this->policyModel->delete($id)) {
                $this->logger->log($_SESSION['user_id'], 'POLICY_DELETE', "Deleted policy " . ($policy['policy_number'] ?? $id));
                $this->setFlash('success', 'Policy deleted successfully.');
            } else {
                $this->setFlash('error', 'Failed to delete policy.');
            }
        }
        $this->redirect('/index.php?route=policies');
    }
}
