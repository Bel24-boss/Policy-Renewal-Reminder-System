<?php

namespace App\Services;

class ValidationService {
    
    /**
     * Validate email format
     */
    public static function validateEmail($email) {
        if (empty($email)) {
            throw new \Exception('Email is required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format.');
        }
        return true;
    }

    /**
     * Validate policy number format
     */
    public static function validatePolicyNumber($policyNumber) {
        if (empty($policyNumber)) {
            throw new \Exception('Policy number is required.');
        }
        if (strlen($policyNumber) > 50) {
            throw new \Exception('Policy number must not exceed 50 characters.');
        }
        return true;
    }

    /**
     * Validate client name
     */
    public static function validateClientName($clientName) {
        if (empty($clientName)) {
            throw new \Exception('Client name is required.');
        }
        if (strlen($clientName) > 150) {
            throw new \Exception('Client name must not exceed 150 characters.');
        }
        if (strlen($clientName) < 2) {
            throw new \Exception('Client name must be at least 2 characters.');
        }
        return true;
    }

    /**
     * Validate insurance type
     */
    public static function validateInsuranceType($insuranceType) {
        $allowedTypes = ['Life Assurance', 'Motor Insurance', 'Home Insurance', 'Health Insurance', 'Travel Insurance'];
        if (empty($insuranceType)) {
            throw new \Exception('Insurance type is required.');
        }
        if (!in_array($insuranceType, $allowedTypes)) {
            throw new \Exception('Invalid insurance type selected.');
        }
        return true;
    }

    /**
     * Validate premium amount
     */
    public static function validatePremiumAmount($premiumAmount) {
        if (empty($premiumAmount)) {
            throw new \Exception('Premium amount is required.');
        }
        if (!is_numeric($premiumAmount) && !filter_var($premiumAmount, FILTER_VALIDATE_FLOAT)) {
            throw new \Exception('Premium amount must be a valid number.');
        }
        $amount = floatval($premiumAmount);
        if ($amount <= 0) {
            throw new \Exception('Premium amount must be greater than 0.');
        }
        return true;
    }

    /**
     * Validate date format (YYYY-MM-DD)
     */
    public static function validateDate($date) {
        if (empty($date)) {
            throw new \Exception('Date is required.');
        }
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            throw new \Exception('Invalid date format. Use YYYY-MM-DD.');
        }
        return true;
    }

    /**
     * Validate that renewal date is after start date
     */
    public static function validateRenewalDate($startDate, $renewalDate) {
        self::validateDate($startDate);
        self::validateDate($renewalDate);
        
        $start = new \DateTime($startDate);
        $renewal = new \DateTime($renewalDate);
        
        if ($renewal <= $start) {
            throw new \Exception('Renewal date must be after start date.');
        }
        return true;
    }

    /**
     * Validate policy status
     */
    public static function validatePolicyStatus($status) {
        $allowedStatuses = ['Active', 'Expired', 'Pending Renewal'];
        if (empty($status)) {
            throw new \Exception('Policy status is required.');
        }
        if (!in_array($status, $allowedStatuses)) {
            throw new \Exception('Invalid policy status.');
        }
        return true;
    }

    /**
     * Validate user role
     */
    public static function validateUserRole($role) {
        $allowedRoles = ['Admin', 'Policy Officer', 'Viewer'];
        if (empty($role)) {
            throw new \Exception('User role is required.');
        }
        if (!in_array($role, $allowedRoles)) {
            throw new \Exception('Invalid user role.');
        }
        return true;
    }

    /**
     * Validate user status
     */
    public static function validateUserStatus($status) {
        $allowedStatuses = ['Active', 'Inactive'];
        if (empty($status)) {
            throw new \Exception('User status is required.');
        }
        if (!in_array($status, $allowedStatuses)) {
            throw new \Exception('Invalid user status.');
        }
        return true;
    }

    /**
     * Validate full name
     */
    public static function validateFullName($fullName) {
        if (empty($fullName)) {
            throw new \Exception('Full name is required.');
        }
        if (strlen($fullName) > 100) {
            throw new \Exception('Full name must not exceed 100 characters.');
        }
        if (strlen($fullName) < 2) {
            throw new \Exception('Full name must be at least 2 characters.');
        }
        return true;
    }

    /**
     * Validate password
     */
    public static function validatePassword($password) {
        if (empty($password)) {
            throw new \Exception('Password is required.');
        }
        if (strlen($password) < 8) {
            throw new \Exception('Password must be at least 8 characters long.');
        }
        if (!preg_match('/[A-Z]/', $password)) {
            throw new \Exception('Password must contain at least one uppercase letter.');
        }
        if (!preg_match('/[a-z]/', $password)) {
            throw new \Exception('Password must contain at least one lowercase letter.');
        }
        if (!preg_match('/[0-9]/', $password)) {
            throw new \Exception('Password must contain at least one number.');
        }
        return true;
    }

    /**
     * Sanitize string input
     */
    public static function sanitizeString($input) {
        return trim(stripslashes($input));
    }

    /**
     * Escape output for HTML context
     */
    public static function escapeHtml($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
