<?php
/**
 * Ajax Autocomplete API
 * Returns matching vehicles as JSON for autocomplete functionality
 */

require_once '../public/config/db.php';
require_once '../public/includes/functions.php';

header('Content-Type: application/json');

// Get search term
$searchTerm = isset($_GET['term']) ? cleanInput($_GET['term']) : '';

// Minimum 2 characters for search
if (strlen($searchTerm) < 2) {
    echo json_encode([]);
    exit;
}

try {
    // Search in multiple fields
    $sql = "SELECT id, vehicle_name, brand, model, year, price_per_day, availability 
            FROM vehicles 
            WHERE (vehicle_name LIKE ? OR brand LIKE ? OR model LIKE ?)
            AND availability = 'Available'
            ORDER BY vehicle_name ASC 
            LIMIT 10";
    
    $searchPattern = "%$searchTerm%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
    
    $results = $stmt->fetchAll();
    
    // Format results for autocomplete
    $suggestions = [];
    foreach ($results as $vehicle) {
        $suggestions[] = [
            'id' => $vehicle['id'],
            'label' => $vehicle['vehicle_name'] . ' - ' . $vehicle['brand'] . ' ' . $vehicle['model'] . ' (' . $vehicle['year'] . ')',
            'value' => $vehicle['vehicle_name'],
            'price' => $vehicle['price_per_day'],
            'availability' => $vehicle['availability']
        ];
    }
    
    echo json_encode($suggestions);
    
} catch (PDOException $e) {
    error_log("Autocomplete error: " . $e->getMessage());
    echo json_encode(['error' => 'Search failed']);
}
?>