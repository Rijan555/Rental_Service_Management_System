<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Require login and admin role
requireRole('admin');

$pageTitle = 'Employees - Rental Management System';
include 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;

// Search functionality
$searchQuery = isset($_GET['search']) ? cleanInput($_GET['search']) : '';

// Build WHERE clause
$where = '';
$params = [];

if ($searchQuery) {
    $where = "WHERE (name LIKE ? OR email LIKE ? OR position LIKE ? OR phone LIKE ?)";
    $searchTerm = "%$searchQuery%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
}

// Get pagination info
$pagination = paginate($pdo, 'employees', $perPage, $page, $where, $params);

// Fetch employees
$sql = "SELECT * FROM employees";
if ($where) {
    $sql .= " $where";
}
$sql .= " ORDER BY hire_date DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $employees = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Employees fetch error: " . $e->getMessage());
    $employees = [];
}
?>

<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>👥 Employee Management</h1>
            <a href="add-employee.php" class="btn btn-primary">+ Add New Employee</a>
        </div>

        <!-- Search Section -->
        <section class="table-section">
            <div class="table-header">
                <h2>Employee Directory</h2>
                <div class="search-container">
                    <form method="GET" action="employees.php" class="search-form">
                        <input type="text" 
                               name="search" 
                               class="search-input" 
                               placeholder="🔍 Search employees by name, email, position..." 
                               value="<?php echo escape($searchQuery); ?>"
                               autocomplete="off">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <?php if ($searchQuery): ?>
                            <a href="employees.php" class="btn btn-cancel">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Employees Table -->
            <div class="table-container">
                <?php if (count($employees) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Position</th>
                                <th>Phone</th>
                                <th>Hire Date</th>
                                <th>Salary</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $employee): ?>
                                <tr data-id="<?php echo $employee['id']; ?>">
                                    <td><?php echo $employee['id']; ?></td>
                                    <td><strong><?php echo escape($employee['name']); ?></strong></td>
                                    <td><?php echo escape($employee['email']); ?></td>
                                    <td><?php echo escape($employee['position']); ?></td>
                                    <td><?php echo escape($employee['phone'] ?: 'N/A'); ?></td>
                                    <td><?php echo formatDate($employee['hire_date']); ?></td>
                                    <td><?php echo $employee['salary'] ? formatCurrency($employee['salary']) : 'N/A'; ?></td>
                                    <td>
                                        <div class="actions">
                                            <a href="view-employee.php?id=<?php echo $employee['id']; ?>" 
                                               class="btn btn-primary btn-sm">View</a>
                                            <a href="edit-employee.php?id=<?php echo $employee['id']; ?>" 
                                               class="btn btn-edit btn-sm">Edit</a>
                                            <a href="delete-employee.php?id=<?php echo $employee['id']; ?>" 
                                               class="btn btn-delete btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-records">
                        <?php if ($searchQuery): ?>
                            <p>No employees found matching "<?php echo escape($searchQuery); ?>"</p>
                            <a href="employees.php" class="btn btn-primary">View All Employees</a>
                        <?php else: ?>
                            <p>No employees found in the system.</p>
                            <a href="add-employee.php" class="btn btn-primary">Add First Employee</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['current_page'] > 1): ?>
                        <a href="?page=<?php echo $pagination['current_page'] - 1; ?>&search=<?php echo urlencode($searchQuery); ?>" 
                           class="btn">← Previous</a>
                    <?php endif; ?>
                    
                    <span class="page-info">
                        Page <?php echo $pagination['current_page']; ?> of <?php echo $pagination['total_pages']; ?>
                        (<?php echo $pagination['total']; ?> total)
                    </span>
                    
                    <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <a href="?page=<?php echo $pagination['current_page'] + 1; ?>&search=<?php echo urlencode($searchQuery); ?>" 
                           class="btn">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Statistics -->
        <section class="stats-summary">
            <h2>📊 Employee Statistics</h2>
            <div class="stats-grid">
                <?php
                try {
                    // Total employees
                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
                    $totalEmployees = $stmt->fetch()['total'];
                    
                    // Average salary
                    $stmt = $pdo->query("SELECT AVG(salary) as avg_salary FROM employees WHERE salary IS NOT NULL");
                    $avgSalary = $stmt->fetch()['avg_salary'];
                    
                    // Positions count
                    $stmt = $pdo->query("SELECT COUNT(DISTINCT position) as positions FROM employees");
                    $totalPositions = $stmt->fetch()['positions'];
                    
                    // Recent hires (last 90 days)
                    $stmt = $pdo->query("SELECT COUNT(*) as recent FROM employees WHERE hire_date >= DATE_SUB(NOW(), INTERVAL 90 DAY)");
                    $recentHires = $stmt->fetch()['recent'];
                ?>
                    <div class="stat-card">
                        <h3><?php echo $totalEmployees; ?></h3>
                        <p>Total Employees</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $avgSalary ? formatCurrency($avgSalary) : 'N/A'; ?></h3>
                        <p>Average Salary</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $totalPositions; ?></h3>
                        <p>Unique Positions</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $recentHires; ?></h3>
                        <p>Hired (90 days)</p>
                    </div>
                <?php
                } catch (PDOException $e) {
                    echo '<p class="error-message">Error loading statistics</p>';
                }
                ?>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>