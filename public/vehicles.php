<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Vehicles - Rental Management System';
include 'includes/header.php';
// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;

// Filters
$typeFilter = isset($_GET['type']) ? cleanInput($_GET['type']) : '';
$availabilityFilter = isset($_GET['availability']) ? cleanInput($_GET['availability']) : '';
$searchQuery = isset($_GET['q']) ? cleanInput($_GET['q']) : '';

// Build WHERE clause
$where = [];
$params = [];

if ($typeFilter) {
    $where[] = "vehicle_type = ?";
    $params[] = $typeFilter;
}

if ($availabilityFilter) {
    $where[] = "availability = ?";
    $params[] = $availabilityFilter;
}

if ($searchQuery) {
    $where[] = "(vehicle_name LIKE ? OR brand LIKE ? OR model LIKE ? OR description LIKE ?)";
    $searchTerm = "%$searchQuery%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$whereClause = !empty($where) ? implode(' AND ', $where) : '';

// Get pagination info
$pagination = paginate($pdo, 'vehicles', $perPage, $page, $whereClause, $params);

// Fetch vehicles
$sql = "SELECT * FROM vehicles";
if ($whereClause) {
    $sql .= " WHERE $whereClause";
}
$sql .= " ORDER BY created_at DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehicles = $stmt->fetchAll();
?>

<main class="main-content">
    <div class="container">
        <h1>Our Vehicle Fleet</h1>
        
        <!-- Search and Filter Section -->
        <section class="filter-section">
            <div class="filter-card">
                <form method="GET" action="vehicles.php" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="search-query">Search</label>
                            <input type="text" 
                                   id="search-query" 
                                   name="q" 
                                   placeholder="Search by name, brand, model..." 
                                   value="<?php echo escape($searchQuery); ?>"
                                   autocomplete="off">
                            <div id="autocomplete-results" class="autocomplete-results"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="type-filter">Vehicle Type</label>
                            <select id="type-filter" name="type">
                                <option value="">All Types</option>
                                <option value="Car" <?php echo $typeFilter === 'Car' ? 'selected' : ''; ?>>Car</option>
                                <option value="SUV" <?php echo $typeFilter === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                <option value="Van" <?php echo $typeFilter === 'Van' ? 'selected' : ''; ?>>Van</option>
                                <option value="Motorcycle" <?php echo $typeFilter === 'Motorcycle' ? 'selected' : ''; ?>>Motorcycle</option>
                                <option value="Truck" <?php echo $typeFilter === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="availability-filter">Availability</label>
                            <select id="availability-filter" name="availability">
                                <option value="">All</option>
                                <option value="Available" <?php echo $availabilityFilter === 'Available' ? 'selected' : ''; ?>>Available</option>
                                <option value="Rented" <?php echo $availabilityFilter === 'Rented' ? 'selected' : ''; ?>>Rented</option>
                                <option value="Maintenance" <?php echo $availabilityFilter === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="vehicles.php" class="btn btn-cancel">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Add Vehicle Button (Admin/Employee only) -->
        <?php if (hasRole(['admin', 'employee'])): ?>
        <div style="margin: 2rem 0;">
            <a href="add-vehicle.php" class="btn btn-primary">+ Add New Vehicle</a>
        </div>
        <?php endif; ?>
        
        <!-- Vehicles Grid -->
        <section class="vehicles-grid">
            <?php if (count($vehicles) > 0): ?>
                <?php foreach ($vehicles as $vehicle): ?>
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <?php if ($vehicle['image_path'] && file_exists('../' . $vehicle['image_path'])): ?>
                                <img src="../<?php echo escape($vehicle['image_path']); ?>" alt="<?php echo escape($vehicle['vehicle_name']); ?>">
                            <?php else: ?>
                                <div class="placeholder-image">🚗</div>
                            <?php endif; ?>
                            <span class="availability-badge availability-<?php echo strtolower($vehicle['availability']); ?>">
                                <?php echo escape($vehicle['availability']); ?>
                            </span>
                        </div>
                        
                        <div class="vehicle-content">
                            <h3><?php echo escape($vehicle['vehicle_name']); ?></h3>
                            <p class="vehicle-meta">
                                <strong><?php echo escape($vehicle['brand']); ?></strong> | 
                                <?php echo escape($vehicle['model']); ?> | 
                                <?php echo escape($vehicle['year']); ?>
                            </p>
                            <p class="vehicle-description"><?php echo escape(substr($vehicle['description'], 0, 100)); ?>...</p>
                            <p class="vehicle-price"><?php echo formatCurrency($vehicle['price_per_day']); ?> <span>/day</span></p>
                            
                            <div class="vehicle-actions">
                                <a href="view-vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-primary">View Details</a>
                                <?php if (hasRole(['admin', 'employee'])): ?>
                                    <a href="edit-vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-edit">Edit</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>No vehicles found matching your criteria.</p>
                    <a href="vehicles.php" class="btn btn-primary">View All Vehicles</a>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <div class="pagination">
            <?php if ($pagination['current_page'] > 1): ?>
                <a href="?page=<?php echo $pagination['current_page'] - 1; ?>&q=<?php echo urlencode($searchQuery); ?>&type=<?php echo urlencode($typeFilter); ?>&availability=<?php echo urlencode($availabilityFilter); ?>" class="btn">Previous</a>
            <?php endif; ?>
            
            <span class="page-info">
                Page <?php echo $pagination['current_page']; ?> of <?php echo $pagination['total_pages']; ?>
            </span>
            
            <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                <a href="?page=<?php echo $pagination['current_page'] + 1; ?>&q=<?php echo urlencode($searchQuery); ?>&type=<?php echo urlencode($typeFilter); ?>&availability=<?php echo urlencode($availabilityFilter); ?>" class="btn">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>