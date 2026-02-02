<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? escape($pageTitle) : 'Rental Vehicle Management System'; ?></title>
    
    <!-- Main Unified Stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Progress Bar -->
    <div class="progress-bar" id="progressBar"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <span class="logo">Rental Services</span>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
                <li><a href="vehicles.php" <?php echo basename($_SERVER['PHP_SELF']) == 'vehicles.php' ? 'class="active"' : ''; ?>>Vehicles</a></li>
                <li><a href="employees.php" <?php echo basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'class="active"' : ''; ?>>Employees</a></li>
                <li><a href="search.php" <?php echo basename($_SERVER['PHP_SELF']) == 'search.php' ? 'class="active"' : ''; ?>>Search</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'class="active"' : ''; ?>>Login</a></li>
                    <li><a href="register.php" <?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'class="active"' : ''; ?>>Register</a></li>
                <?php endif; ?>
            </ul>
            <button class="menu-toggle" aria-expanded="false" aria-label="Toggle navigation" id="menu-button">☰</button>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php displayFlashMessage(); ?>