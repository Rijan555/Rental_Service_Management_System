<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'Register - Rental Management System';
include 'includes/header.php';

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        // Collect form data
        $formData = [
            'full_name' => cleanInput($_POST['full_name'] ?? ''),
            'student_id' => cleanInput($_POST['student_id'] ?? ''),
            'email' => cleanInput($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];
        
        // Validate required fields
        $required = ['full_name', 'student_id', 'email', 'password', 'confirm_password'];
        $errors = validateRequired($required, $formData);
        
        // Validate email format
        if (!empty($formData['email']) && !isValidEmail($formData['email'])) {
            $errors['email'] = 'Please enter a valid email address';
        }
        
        // Validate password length
        if (!empty($formData['password']) && strlen($formData['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters long';
        }
        
        // Validate password confirmation
        if ($formData['password'] !== $formData['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        // Check if student_id already exists
        if (empty($errors['student_id'])) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE student_id = ?");
                $stmt->execute([$formData['student_id']]);
                if ($stmt->fetch()) {
                    $errors['student_id'] = 'This Student ID is already registered';
                }
            } catch (PDOException $e) {
                error_log("Student ID check error: " . $e->getMessage());
            }
        }
        
        // Check if email already exists
        if (empty($errors['email'])) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$formData['email']]);
                if ($stmt->fetch()) {
                    $errors['email'] = 'This email is already registered';
                }
            } catch (PDOException $e) {
                error_log("Email check error: " . $e->getMessage());
            }
        }
        
        // If no errors, create user
        if (empty($errors)) {
            try {
                $hashedPassword = hashPassword($formData['password']);
                
                $sql = "INSERT INTO users (full_name, student_id, email, password, role) 
                        VALUES (?, ?, ?, ?, 'customer')";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $formData['full_name'],
                    $formData['student_id'],
                    $formData['email'],
                    $hashedPassword
                ]);
                
                // Log activity
                logActivity("New user registered: {$formData['student_id']}");
                
                setFlashMessage('success', 'Registration successful! Please login.');
                redirect('login.php');
                
            } catch (PDOException $e) {
                $errors['database'] = 'Registration failed. Please try again.';
                error_log("Registration error: " . $e->getMessage());
            }
        }
    }
}
?>

<main class="main-content">
    <section class="login-section">
        <div class="login-container">
            <div class="login-card">
                <h2>📝 Registration</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="register.php" id="register-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" 
                               id="full_name" 
                               name="full_name" 
                               value="<?php echo escape($formData['full_name'] ?? ''); ?>"
                               required 
                               autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_id">Student ID *</label>
                        <input type="text" 
                               id="student_id" 
                               name="student_id" 
                               value="<?php echo escape($formData['student_id'] ?? ''); ?>"
                               required>
                        <small>This will be your username for login</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo escape($formData['email'] ?? ''); ?>"
                               required>
                        <!-- Ajax validation message will appear here -->
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               minlength="6">
                        <small>Minimum 6 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required 
                               minlength="6">
                    </div>
                    
                    <button type="submit" class="submit-btn">Register</button>
                </form>
                
                <div class="register-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>