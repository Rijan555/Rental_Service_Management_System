<?php
/**
 * Ajax Email Validation API
 * Checks if email already exists in database
 */

require_once '../public/config/db.php';
require_once '../public/includes/functions.php';

header('Content-Type: application/json');

// Get email from request
$email = isset($_POST['email']) ? cleanInput($_POST['email']) : '';
$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

// Validate email format
if (!isValidEmail($email)) {
    echo json_encode([
        'valid' => false,
        'message' => 'Invalid email format'
    ]);
    exit;
}

try {
    // Check if email exists (excluding current user if editing)
    $sql = "SELECT id FROM users WHERE email = ?";
    $params = [$email];
    
    if ($userId > 0) {
        $sql .= " AND id != ?";
        $params[] = $userId;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo json_encode([
            'valid' => false,
            'available' => false,
            'message' => 'This email is already registered'
        ]);
    } else {
        echo json_encode([
            'valid' => true,
            'available' => true,
            'message' => 'Email is available'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Email validation error: " . $e->getMessage());
    echo json_encode([
        'valid' => false,
        'message' => 'Validation failed. Please try again.'
    ]);
}
?>