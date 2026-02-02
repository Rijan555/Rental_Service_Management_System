<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Require login and admin/employee role
requireRole(['admin', 'employee']);

$pageTitle = 'Edit Vehicle - Rental Management System';

// Get vehicle ID
$vehicleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$vehicleId) {
    setFlashMessage('error', 'Invalid vehicle ID');
    redirect('vehicles.php');
}

// Fetch vehicle data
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

include 'includes/header.php';

$errors = [];
$formData = $vehicle;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid security token. Please try again.');
        redirect('edit-vehicle.php?id=' . $vehicleId);
    }
    
    // Collect form data
    $formData = [
        'vehicle_name' => cleanInput($_POST['vehicle_name'] ?? ''),
        'vehicle_type' => cleanInput($_POST['vehicle_type'] ?? ''),
        'brand' => cleanInput($_POST['brand'] ?? ''),
        'model' => cleanInput($_POST['model'] ?? ''),
        'year' => cleanInput($_POST['year'] ?? ''),
        'price_per_day' => cleanInput($_POST['price_per_day'] ?? ''),
        'availability' => cleanInput($_POST['availability'] ?? 'Available'),
        'description' => cleanInput($_POST['description'] ?? '')
    ];
    
    // Validate required fields
    $required = ['vehicle_name', 'vehicle_type', 'brand', 'model', 'year', 'price_per_day'];
    $errors = validateRequired($required, $formData);
    
    // Validate year
    if (!empty($formData['year']) && (!is_numeric($formData['year']) || $formData['year'] < 1900 || $formData['year'] > date('Y') + 1)) {
        $errors['year'] = 'Please enter a valid year';
    }
    
    // Validate price
    if (!empty($formData['price_per_day']) && (!is_numeric($formData['price_per_day']) || $formData['price_per_day'] <= 0)) {
        $errors['price_per_day'] = 'Please enter a valid price';
    }
    
    // Handle file upload (optional)
    $imagePath = $vehicle['image_path'];
    if (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['vehicle_image'], '../uploads/vehicles/');
        if ($uploadResult['success']) {
            // Delete old image if exists
            if ($imagePath && file_exists('../' . $imagePath)) {
                unlink('../' . $imagePath);
            }
            $imagePath = 'uploads/vehicles/' . $uploadResult['filename'];
        } else {
            $errors['vehicle_image'] = $uploadResult['error'];
        }
    }
    
    // If no errors, update database
    if (empty($errors)) {
        try {
            $sql = "UPDATE vehicles 
                    SET vehicle_name = ?, vehicle_type = ?, brand = ?, model = ?, year = ?, 
                        price_per_day = ?, availability = ?, description = ?, image_path = ?
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $formData['vehicle_name'],
                $formData['vehicle_type'],
                $formData['brand'],
                $formData['model'],
                $formData['year'],
                $formData['price_per_day'],
                $formData['availability'],
                $formData['description'],
                $imagePath,
                $vehicleId
            ]);
            
            setFlashMessage('success', 'Vehicle updated successfully!');
            redirect('vehicles.php');
            
        } catch (PDOException $e) {
            $errors['database'] = 'Error updating vehicle. Please try again.';
            error_log("Database error: " . $e->getMessage());
        }
    }
}
?>

<main class="main-content">
    <div class="container">
        <h1>Edit Vehicle</h1>
        
        <section class="form-section">
            <div class="form-card">
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="edit-vehicle.php?id=<?php echo $vehicleId; ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="vehicle_name">Vehicle Name *</label>
                            <input type="text" 
                                   id="vehicle_name" 
                                   name="vehicle_name" 
                                   value="<?php echo escape($formData['vehicle_name']); ?>"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="vehicle_type">Vehicle Type *</label>
                            <select id="vehicle_type" name="vehicle_type" required>
                                <option value="">Select Type</option>
                                <option value="Car" <?php echo $formData['vehicle_type'] === 'Car' ? 'selected' : ''; ?>>Car</option>
                                <option value="SUV" <?php echo $formData['vehicle_type'] === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                <option value="Van" <?php echo $formData['vehicle_type'] === 'Van' ? 'selected' : ''; ?>>Van</option>
                                <option value="Motorcycle" <?php echo $formData['vehicle_type'] === 'Motorcycle' ? 'selected' : ''; ?>>Motorcycle</option>
                                <option value="Truck" <?php echo $formData['vehicle_type'] === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="brand">Brand *</label>
                            <input type="text" 
                                   id="brand" 
                                   name="brand" 
                                   value="<?php echo escape($formData['brand']); ?>"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="model">Model *</label>
                            <input type="text" 
                                   id="model" 
                                   name="model" 
                                   value="<?php echo escape($formData['model']); ?>"
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="year">Year *</label>
                            <input type="number" 
                                   id="year" 
                                   name="year" 
                                   min="1900" 
                                   max="<?php echo date('Y') + 1; ?>"
                                   value="<?php echo escape($formData['year']); ?>"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="price_per_day">Price Per Day ($) *</label>
                            <input type="number" 
                                   id="price_per_day" 
                                   name="price_per_day" 
                                   step="0.01" 
                                   min="0"
                                   value="<?php echo escape($formData['price_per_day']); ?>"
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="availability">Availability *</label>
                        <select id="availability" name="availability">
                            <option value="Available" <?php echo $formData['availability'] === 'Available' ? 'selected' : ''; ?>>Available</option>
                            <option value="Rented" <?php echo $formData['availability'] === 'Rented' ? 'selected' : ''; ?>>Rented</option>
                            <option value="Maintenance" <?php echo $formData['availability'] === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"><?php echo escape($formData['description']); ?></textarea>
                    </div>
                    
                    <?php if ($formData['image_path']): ?>
                    <div class="form-group">
                        <label>Current Image</label>
                        <img src="../<?php echo escape($formData['image_path']); ?>" 
                             alt="Current vehicle image" 
                             style="max-width: 200px; border-radius: 4px;">
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="vehicle_image">Upload New Image (optional)</label>
                        <input type="file" 
                               id="vehicle_image" 
                               name="vehicle_image" 
                               accept="image/*">
                        <small>Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Vehicle</button>
                        <a href="vehicles.php" class="btn btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>