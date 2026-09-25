<?php
// Site-wide constants
define('SITE_NAME', 'Complaints & Feedback Portal');
define('BASE_URL', 'http://localhost/complaints_portal/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>