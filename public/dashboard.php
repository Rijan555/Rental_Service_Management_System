<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$pageTitle = 'Dashboard - Rental Management System';
include 'includes/header.php';

// Get current user
$currentUser = getCurrentUser($pdo);

// Get statistics
try {
    // Total vehicles
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vehicles");
    $totalVehicles = $stmt->fetch()['total'];
    
    // Available vehicles
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vehicles WHERE availability = 'Available'");
    $availableVehicles = $stmt->fetch()['total'];
    
    // Rented vehicles
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vehicles WHERE availability = 'Rented'");
    $rentedVehicles = $stmt->fetch()['total'];
    
    // Total employees
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
    $totalEmployees = $stmt->fetch()['total'];
    
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $totalUsers = $stmt->fetch()['total'];
    
    // Recent vehicles
    $stmt = $pdo->query("SELECT * FROM vehicles ORDER BY created_at DESC LIMIT 5");
    $recentVehicles = $stmt->fetchAll();
    
    // Recent employees
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY hire_date DESC LIMIT 5");
    $recentEmployees = $stmt->fetchAll();
    
    // Vehicles by type
    $stmt = $pdo->query("SELECT vehicle_type, COUNT(*) as count FROM vehicles GROUP BY vehicle_type");
    $vehiclesByType = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $error = "Error loading dashboard data";
}
?>

<main class="main-content dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>📊 Dashboard</h1>
            <p class="welcome-message">Welcome back, <strong><?php echo escape($currentUser['full_name']); ?></strong>!</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-card stat-primary">
                    <div class="stat-icon">🚗</div>
                    <div class="stat-details">
                        <h3><?php echo $totalVehicles; ?></h3>
                        <p>Total Vehicles</p>
                    </div>
                </div>

                <div class="stat-card stat-success">
                    <div class="stat-icon">✅</div>
                    <div class="stat-details">
                        <h3><?php echo $availableVehicles; ?></h3>
                        <p>Available</p>
                    </div>
                </div>

                <div class="stat-card stat-warning">
                    <div class="stat-icon">📝</div>
                    <div class="stat-details">
                        <h3><?php echo $rentedVehicles; ?></h3>
                        <p>Rented</p>
                    </div>
                </div>

                <div class="stat-card stat-info">
                    <div class="stat-icon">👥</div>
                    <div class="stat-details">
                        <h3><?php echo $totalEmployees; ?></h3>
                        <p>Employees</p>
                    </div>
                </div>

                <div class="stat-card stat-secondary">
                    <div class="stat-icon">👤</div>
                    <div class="stat-details">
                        <h3><?php echo $totalUsers; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="quick-actions-section">
            <h2>⚡ Quick Actions</h2>
            <div class="actions-grid">
                <a href="add-vehicle.php" class="action-card">
                    <span class="action-icon">➕</span>
                    <span class="action-text">Add Vehicle</span>
                </a>
                <a href="vehicles.php" class="action-card">
                    <span class="action-icon">🔍</span>
                    <span class="action-text">View Vehicles</span>
                </a>
                <a href="employees.php" class="action-card">
                    <span class="action-icon">👔</span>
                    <span class="action-text">Employees</span>
                </a>
                <a href="search.php" class="action-card">
                    <span class="action-icon">🔎</span>
                    <span class="action-text">Advanced Search</span>
                </a>
            </div>
        </section>

        <!-- Vehicles by Type Chart -->
        <section class="chart-section">
            <h2>📈 Vehicles by Type</h2>
            <div class="chart-container">
                <div class="bar-chart">
                    <?php foreach ($vehiclesByType as $type): ?>
                        <div class="bar-item">
                            <div class="bar-label"><?php echo escape($type['vehicle_type']); ?></div>
                            <div class="bar-wrapper">
                                <div class="bar-fill" style="width: <?php echo ($type['count'] / max(1, $totalVehicles)) * 100; ?>%;">
                                    <?php echo $type['count']; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Recent Activity -->
        <div class="dashboard-grid">
            <!-- Recent Vehicles -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>🚘 Recent Vehicles</h2>
                    <a href="vehicles.php" class="view-all-link">View All →</a>
                </div>
                <div class="table-responsive">
                    <?php if (count($recentVehicles) > 0): ?>
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Brand</th>
                                    <th>Price/Day</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentVehicles as $vehicle): ?>
                                    <tr>
                                        <td><?php echo escape($vehicle['vehicle_name']); ?></td>
                                        <td><?php echo escape($vehicle['vehicle_type']); ?></td>
                                        <td><?php echo escape($vehicle['brand']); ?></td>
                                        <td><?php echo formatCurrency($vehicle['price_per_day']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($vehicle['availability']); ?>">
                                                <?php echo escape($vehicle['availability']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit-vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn-icon" title="Edit">✏️</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="no-data">No vehicles found.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Recent Employees -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>👥 Recent Employees</h2>
                    <a href="employees.php" class="view-all-link">View All →</a>
                </div>
                <div class="table-responsive">
                    <?php if (count($recentEmployees) > 0): ?>
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Email</th>
                                    <th>Hire Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentEmployees as $employee): ?>
                                    <tr>
                                        <td><?php echo escape($employee['name']); ?></td>
                                        <td><?php echo escape($employee['position']); ?></td>
                                        <td><?php echo escape($employee['email']); ?></td>
                                        <td><?php echo formatDate($employee['hire_date']); ?></td>
                                        <td>
                                            <a href="edit-employee.php?id=<?php echo $employee['id']; ?>" class="btn-icon" title="Edit">✏️</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="no-data">No employees found.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- User Information -->
        <section class="user-info-section">
            <h2>👤 Your Account Information</h2>
            <div class="user-info-card">
                <div class="info-item">
                    <strong>Full Name:</strong>
                    <span><?php echo escape($currentUser['full_name']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Student ID:</strong>
                    <span><?php echo escape($currentUser['student_id']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Email:</strong>
                    <span><?php echo escape($currentUser['email']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Role:</strong>
                    <span class="badge badge-primary"><?php echo escape(ucfirst($currentUser['role'])); ?></span>
                </div>
                <div class="info-item">
                    <strong>Last Login:</strong>
                    <span><?php echo $currentUser['last_login'] ? formatDate($currentUser['last_login'], 'Y-m-d H:i:s') : 'N/A'; ?></span>
                </div>
                <div class="info-item">
                    <strong>Member Since:</strong>
                    <span><?php echo formatDate($currentUser['created_at'], 'Y-m-d'); ?></span>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>