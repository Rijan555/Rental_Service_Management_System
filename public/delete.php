<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Require login and admin/employee role
requireRole(['admin', 'employee']);

// Get vehicle ID
$vehicleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$vehicleId) {
    setFlashMessage('error', 'Invalid vehicle ID');
    redirect('vehicles.php');
}

// Handle POST request (actual deletion)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid security token');
        redirect('vehicles.php');
    }
    
    try {
        // Fetch vehicle to get image path
        $stmt = $pdo->prepare("SELECT image_path FROM vehicles WHERE id = ?");
        $stmt->execute([$vehicleId]);
        $vehicle = $stmt->fetch();
        
        if ($vehicle) {
            // Delete the vehicle
            $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");
            $stmt->execute([$vehicleId]);
            
            // Delete associated image file
            if ($vehicle['image_path'] && file_exists('../' . $vehicle['image_path'])) {
                unlink('../' . $vehicle['image_path']);
            }
            
            setFlashMessage('success', 'Vehicle deleted successfully');
        } else {
            setFlashMessage('error', 'Vehicle not found');
        }
    } catch (PDOException $e) {
        setFlashMessage('error', 'Error deleting vehicle');
        error_log("Delete error: " . $e->getMessage());
    }
    
    redirect('vehicles.php');
}

// GET request - show confirmation page
try {
    $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
    $stmt->execute([$vehicleId]);
    $vehicle = $stmt->fetch();
    
    if (!$vehicle) {
        setFlashMessage('error', 'Vehicle not found');
        redirect('vehicles.php');
    }
} catch (PDOException $e) {
    setFlashMessage('error', 'Error loading vehicle');
    redirect('vehicles.php');
}

$pageTitle = 'Delete Vehicle - Rental Management System';
include '../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <h1>Delete Vehicle</h1>
        
        <section class="form-section">
            <div class="form-card delete-confirmation">
                <div class="warning-icon">⚠️</div>
                <h2>Are you sure you want to delete this vehicle?</h2>
                
                <div class="vehicle-details">
                    <?php if ($vehicle['image_path']): ?>
                        <img src="../<?php echo escape($vehicle['image_path']); ?>" 
                             alt="<?php echo escape($vehicle['vehicle_name']); ?>"
                             style="max-width: 200px; border-radius: 8px; margin: 1rem auto; display: block;">
                    <?php endif; ?>
                    
                    <p><strong>Vehicle Name:</strong> <?php echo escape($vehicle['vehicle_name']); ?></p>
                    <p><strong>Type:</strong> <?php echo escape($vehicle['vehicle_type']); ?></p>
                    <p><strong>Brand:</strong> <?php echo escape($vehicle['brand']); ?></p>
                    <p><strong>Model:</strong> <?php echo escape($vehicle['model']); ?></p>
                    <p><strong>Year:</strong> <?php echo escape($vehicle['year']); ?></p>
                    <p><strong>Price:</strong> <?php echo formatCurrency($vehicle['price_per_day']); ?>/day</p>
                </div>
                
                <div class="warning-message">
                    <p>⚠️ This action cannot be undone. All data associated with this vehicle will be permanently deleted.</p>
                </div>
                
                <form method="POST" action="delete-vehicle.php?id=<?php echo $vehicleId; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-delete">Yes, Delete Vehicle</button>
                        <a href="vehicles.php" class="btn btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>