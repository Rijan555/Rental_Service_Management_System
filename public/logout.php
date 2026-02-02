<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Log activity
if (isLoggedIn()) {
    $studentId = $_SESSION['student_id'] ?? 'Unknown';
    logActivity("User logged out: $studentId");
}

// Destroy session
session_destroy();

// Redirect to home page
setFlashMessage('success', 'You have been logged out successfully.');
redirect('index.php');
?>