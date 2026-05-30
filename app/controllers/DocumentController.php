<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Document;
use App\Models\ActivityLog;

class DocumentController extends Controller {
    private $documentModel;
    private $logger;

    public function __construct() {
        $this->documentModel = new Document();
        $this->logger = new ActivityLog();
    }

    public function upload() {
        if ($_SESSION['user_role'] === 'Viewer') {
            $this->setFlash('error', 'Unauthorized access.');
            $this->redirect('/index.php?route=policies');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
            // Validate CSRF token
            if (!$this->validateCSRFToken()) {
                $this->setFlash('error', 'Security validation failed. Please try again.');
                $policyId = $_POST['policy_id'];
                $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
            }

            $policyId = $_POST['policy_id'];
            $file = $_FILES['document'];

            // Validation
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($extension, ALLOWED_EXTENSIONS)) {
                $this->setFlash('error', 'Invalid file type. Only JPG, PNG, and PDF are allowed.');
                $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
            }

            if ($file['size'] > MAX_FILE_SIZE) {
                $this->setFlash('error', 'File size exceeds limit (5MB).');
                $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
            }

            // Validate actual file content using finfo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $realMimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($realMimeType, ALLOWED_MIME_TYPES)) {
                $this->setFlash('error', 'File content does not match the declared type. Please upload a valid file.');
                $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
            }

            // Additional validation for specific file types
            if ($extension === 'pdf') {
                $handle = fopen($file['tmp_name'], 'r');
                $header = fread($handle, 5);
                fclose($handle);
                if (strpos($header, '%PDF') === false) {
                    $this->setFlash('error', 'Invalid PDF file.');
                    $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
                }
            }

            // Secure filename
            $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
            
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }

            if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $storedName)) {
                // Set secure file permissions
                chmod(UPLOAD_DIR . $storedName, 0644);

                $data = [
                    'policy_id' => $policyId,
                    'original_name' => basename($file['name']),
                    'stored_name' => $storedName,
                    'file_type' => $realMimeType
                ];

                if ($this->documentModel->create($data)) {
                    $this->logger->log($_SESSION['user_id'], 'DOC_UPLOAD', "Uploaded document {$file['name']} for policy ID {$policyId}");
                    $this->setFlash('success', 'Document uploaded successfully.');
                } else {
                    $this->setFlash('error', 'Failed to save document record.');
                    unlink(UPLOAD_DIR . $storedName);
                }
            } else {
                $this->setFlash('error', 'Failed to move uploaded file.');
            }
            
            $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
        }
    }

    public function download($id) {
        $document = $this->documentModel->find($id);
        if ($document) {
            $filePath = UPLOAD_DIR . $document['stored_name'];
            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: ' . $document['file_type']);
                header('Content-Disposition: attachment; filename="' . basename($document['original_name']) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                readfile($filePath);
                exit;
            }
        }
        $this->setFlash('error', 'File not found.');
        $this->redirect('/index.php?route=dashboard');
    }

    public function delete($id) {
        if ($_SESSION['user_role'] === 'Viewer') {
            $this->setFlash('error', 'Unauthorized access.');
            $this->redirect('/index.php?route=dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCSRFToken()) {
            $this->setFlash('error', 'Security validation failed. Please try again.');
            $this->redirect('/index.php?route=dashboard');
        }

        $document = $this->documentModel->find($id);
        if ($document) {
            $policyId = $_GET['policy_id'] ?? null;
            $filePath = UPLOAD_DIR . $document['stored_name'];
            
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            if ($this->documentModel->delete($id)) {
                $this->logger->log($_SESSION['user_id'], 'DOC_DELETE', "Deleted document {$document['original_name']}");
                $this->setFlash('success', 'Document deleted.');
            }
            
            if ($policyId) {
                $this->redirect("/index.php?route=policies&action=view&id={$policyId}");
            }
        }
        $this->redirect('/index.php?route=dashboard');
    }
}
