<?php
/**
 * Root redirection to the public directory.
 * This ensures the application loads correctly in environments like XAMPP
 * without requiring manual Apache configuration changes.
 */
require_once __DIR__ . '/public/index.php';
