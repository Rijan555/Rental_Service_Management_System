<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Login - Rental Management System';
include 'includes/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $studentId = cleanInput($_POST['student_id'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate inputs
        if (empty($studentId) || empty($password)) {
            $errors[] = 'Please enter both Student ID and password.';
        } else {
            try {
                // Fetch user by student_id
                $stmt = $pdo->prepare("SELECT * FROM users WHERE student_id = ?");
                $stmt->execute([$studentId]);
                $user = $stmt->fetch();
                
                if ($user && verifyPassword($password, $user['password'])) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['student_id'] = $user['student_id'];
                    
                    // Update last login
                    $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $updateStmt->execute([$user['id']]);
                    
                    // Log activity
                    logActivity("User logged in: {$user['student_id']}");
                    
                    setFlashMessage('success', 'Welcome back, ' . $user['full_name'] . '!');
                    redirect('dashboard.php');
                } else {
                    $errors[] = 'Invalid Student ID or password.';
                    logActivity("Failed login attempt for: $studentId");
                }
                
            } catch (PDOException $e) {
                $errors[] = 'An error occurred. Please try again.';
                error_log("Login error: " . $e->getMessage());
            }
        }
    }
}
?>

<main class="main-content">
    <section class="login-section">
        <div class="login-container">
            <div class="login-card">
                <h2>🔐 Login</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="login.php" id="login-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="student_id">Student ID *</label>
                        <input type="text" 
                               id="student_id" 
                               name="student_id" 
                               value="<?php echo escape($_POST['student_id'] ?? ''); ?>"
                               required 
                               autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required>
                    </div>
                    
                    <button type="submit" class="submit-btn">Login</button>
                </form>
                
                <div class="register-link">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>
                
                <div class="demo-credentials">
                    <p><strong>Demo Credentials:</strong></p>
                    <p>Student ID: <code>ADMIN001</code></p>
                    <p>Password: <code>admin123</code></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>