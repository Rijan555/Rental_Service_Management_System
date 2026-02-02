<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Advanced Search - Rental Management System';
include 'includes/header.php';
$results = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    $searched = true;
    
    // Collect search parameters
    $searchParams = [
        'keyword' => cleanInput($_GET['keyword'] ?? ''),
        'vehicle_type' => cleanInput($_GET['vehicle_type'] ?? ''),
        'brand' => cleanInput($_GET['brand'] ?? ''),
        'min_price' => cleanInput($_GET['min_price'] ?? ''),
        'max_price' => cleanInput($_GET['max_price'] ?? ''),
        'min_year' => cleanInput($_GET['min_year'] ?? ''),
        'max_year' => cleanInput($_GET['max_year'] ?? ''),
        'availability' => cleanInput($_GET['availability'] ?? '')
    ];
    
    // Build dynamic SQL query
    $where = [];
    $params = [];
    
    // Keyword search (searches in multiple fields)
    if (!empty($searchParams['keyword'])) {
        $where[] = "(vehicle_name LIKE ? OR brand LIKE ? OR model LIKE ? OR description LIKE ?)";
        $keyword = "%{$searchParams['keyword']}%";
        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;
    }
    
    // Vehicle type filter
    if (!empty($searchParams['vehicle_type'])) {
        $where[] = "vehicle_type = ?";
        $params[] = $searchParams['vehicle_type'];
    }
    
    // Brand filter
    if (!empty($searchParams['brand'])) {
        $where[] = "brand LIKE ?";
        $params[] = "%{$searchParams['brand']}%";
    }
    
    // Price range filter
    if (!empty($searchParams['min_price'])) {
        $where[] = "price_per_day >= ?";
        $params[] = $searchParams['min_price'];
    }
    if (!empty($searchParams['max_price'])) {
        $where[] = "price_per_day <= ?";
        $params[] = $searchParams['max_price'];
    }
    
    // Year range filter
    if (!empty($searchParams['min_year'])) {
        $where[] = "year >= ?";
        $params[] = $searchParams['min_year'];
    }
    if (!empty($searchParams['max_year'])) {
        $where[] = "year <= ?";
        $params[] = $searchParams['max_year'];
    }
    
    // Availability filter
    if (!empty($searchParams['availability'])) {
        $where[] = "availability = ?";
        $params[] = $searchParams['availability'];
    }
    
    // Execute search query
    try {
        $sql = "SELECT * FROM vehicles";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Search error: " . $e->getMessage());
        $searchError = "An error occurred during search. Please try again.";
    }
}

// Get unique brands for dropdown
try {
    $brandsStmt = $pdo->query("SELECT DISTINCT brand FROM vehicles ORDER BY brand");
    $brands = $brandsStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $brands = [];
}
?>

<main class="main-content">
    <div class="container">
        <h1>Advanced Vehicle Search</h1>
        
        <!-- Advanced Search Form -->
        <section class="search-section">
            <div class="search-card">
                <h2>🔍 Search Criteria</h2>
                
                <form method="GET" action="search.php" class="advanced-search-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="keyword">Keyword</label>
                            <input type="text" 
                                   id="keyword" 
                                   name="keyword" 
                                   placeholder="Search by name, brand, model..."
                                   value="<?php echo escape($searchParams['keyword'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="vehicle_type">Vehicle Type</label>
                            <select id="vehicle_type" name="vehicle_type">
                                <option value="">All Types</option>
                                <option value="Car" <?php echo ($searchParams['vehicle_type'] ?? '') === 'Car' ? 'selected' : ''; ?>>Car</option>
                                <option value="SUV" <?php echo ($searchParams['vehicle_type'] ?? '') === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                <option value="Van" <?php echo ($searchParams['vehicle_type'] ?? '') === 'Van' ? 'selected' : ''; ?>>Van</option>
                                <option value="Motorcycle" <?php echo ($searchParams['vehicle_type'] ?? '') === 'Motorcycle' ? 'selected' : ''; ?>>Motorcycle</option>
                                <option value="Truck" <?php echo ($searchParams['vehicle_type'] ?? '') === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <select id="brand" name="brand">
                                <option value="">All Brands</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?php echo escape($brand); ?>" 
                                            <?php echo ($searchParams['brand'] ?? '') === $brand ? 'selected' : ''; ?>>
                                        <?php echo escape($brand); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="availability">Availability</label>
                            <select id="availability" name="availability">
                                <option value="">All</option>
                                <option value="Available" <?php echo ($searchParams['availability'] ?? '') === 'Available' ? 'selected' : ''; ?>>Available</option>
                                <option value="Rented" <?php echo ($searchParams['availability'] ?? '') === 'Rented' ? 'selected' : ''; ?>>Rented</option>
                                <option value="Maintenance" <?php echo ($searchParams['availability'] ?? '') === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price Range ($ per day)</label>
                            <div class="range-inputs">
                                <input type="number" 
                                       name="min_price" 
                                       placeholder="Min"
                                       step="0.01"
                                       value="<?php echo escape($searchParams['min_price'] ?? ''); ?>">
                                <span>to</span>
                                <input type="number" 
                                       name="max_price" 
                                       placeholder="Max"
                                       step="0.01"
                                       value="<?php echo escape($searchParams['max_price'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Year Range</label>
                            <div class="range-inputs">
                                <input type="number" 
                                       name="min_year" 
                                       placeholder="From"
                                       min="1900"
                                       value="<?php echo escape($searchParams['min_year'] ?? ''); ?>">
                                <span>to</span>
                                <input type="number" 
                                       name="max_year" 
                                       placeholder="To"
                                       max="<?php echo date('Y') + 1; ?>"
                                       value="<?php echo escape($searchParams['max_year'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                        <a href="search.php" class="btn btn-cancel">Clear All</a>
                    </div>
                </form>
            </div>
        </section>
        
        <!-- Search Results -->
        <?php if ($searched): ?>
        <section class="results-section">
            <h2>Search Results (<?php echo count($results); ?> found)</h2>
            
            <?php if (isset($searchError)): ?>
                <div class="error-message"><?php echo escape($searchError); ?></div>
            <?php elseif (count($results) > 0): ?>
                <div class="vehicles-grid">
                    <?php foreach ($results as $vehicle): ?>
                        <div class="vehicle-card">
                            <div class="vehicle-image">
                                <?php if ($vehicle['image_path'] && file_exists('../' . $vehicle['image_path'])): ?>
                                    <img src="../<?php echo escape($vehicle['image_path']); ?>" 
                                         alt="<?php echo escape($vehicle['vehicle_name']); ?>">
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
                                <p class="vehicle-description">
                                    <?php echo escape(substr($vehicle['description'], 0, 100)); ?>...
                                </p>
                                <p class="vehicle-price">
                                    <?php echo formatCurrency($vehicle['price_per_day']); ?> <span>/day</span>
                                </p>
                                
                                <div class="vehicle-actions">
                                    <a href="view-vehicle.php?id=<?php echo $vehicle['id']; ?>" 
                                       class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <p>😕 No vehicles found matching your search criteria.</p>
                    <p>Try adjusting your filters or <a href="search.php">start a new search</a>.</p>
                </div>
            <?php endif; ?>
        </section>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>