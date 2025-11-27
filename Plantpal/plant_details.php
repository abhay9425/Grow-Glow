<?php
session_start();
require_once 'config/database.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if we have plant identification results
$identified_plant = isset($_SESSION['identified_plant']) ? $_SESSION['identified_plant'] : null;
$plant_image = isset($_SESSION['plant_image']) ? $_SESSION['plant_image'] : null;

// Clear the session data after retrieving it
unset($_SESSION['identified_plant']);
unset($_SESSION['plant_image']);

// If no plant data is available, redirect back to index
if (!$identified_plant) {
    $_SESSION['error'] = "No plant identification data available. Please try again.";
    header('Location: index.php');
    exit;
}

// Function to format plant details for display
function formatPlantDetails($plant_info) {
    $details = [];
    
    // Basic information
    $details[] = "Plant Name: " . ($plant_info['plant_name'] ?? 'Unknown');
    $details[] = "Scientific Name: " . ($plant_info['plant_details']['scientific_name'] ?? 'Unknown');
    
    if (!empty($plant_info['plant_details']['common_names'])) {
        $details[] = "Common Names: " . implode(", ", $plant_info['plant_details']['common_names']);
    }
    
    $details[] = "Confidence: " . number_format(($plant_info['probability'] ?? 0) * 100, 1) . "%";
    
    // Wiki description
    if (!empty($plant_info['plant_details']['wiki_description']['value'])) {
        $details[] = "\nDescription:\n" . $plant_info['plant_details']['wiki_description']['value'];
    }
    
    // Care information
    if (!empty($plant_info['plant_details']['watering'])) {
        $details[] = "\nWatering Requirements:\n" . $plant_info['plant_details']['watering'];
    }
    
    if (!empty($plant_info['plant_details']['propagation_methods'])) {
        $details[] = "\nPropagation Methods:\n" . implode("\n- ", array_map(function($method) {
            return "- " . $method;
        }, $plant_info['plant_details']['propagation_methods']));
    }
    
    // Additional resources
    if (!empty($plant_info['plant_details']['url'])) {
        $details[] = "\nMore Information:\n" . $plant_info['plant_details']['url'];
    }
    
    return implode("\n\n", $details);
}

// Format the plant details for display
$plant_details = formatPlantDetails($identified_plant);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Details - Grow-Glow</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #2e8b57;
            --primary-light: #3cb371;
            --secondary: #f8f9fa;
            --accent: #ff7f50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5fef5;
            color: #333;
        }
        
        .plant-details-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 2rem;
            margin-top: 2rem;
        }
        
        .plant-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .plant-info {
            white-space: pre-line;
            line-height: 1.6;
        }
        
        .confidence-badge {
            background-color: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .similar-images {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .similar-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .similar-image:hover {
            transform: scale(1.05);
        }
        
        .btn-back {
            background-color: var(--primary);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 2rem;
        }
        
        .btn-back:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="plant-details-container">
            <div class="row">
                <div class="col-md-6">
                    <?php if ($plant_image && file_exists($plant_image)): ?>
                        <img src="<?php echo htmlspecialchars($plant_image); ?>" alt="Uploaded plant" class="plant-image mb-4">
                    <?php endif; ?>
                    
                    <?php if (!empty($identified_plant['similar_images'])): ?>
                        <h3 class="mt-4 mb-3">Similar Plants</h3>
                        <div class="similar-images">
                            <?php foreach ($identified_plant['similar_images'] as $image): ?>
                                <?php if (!empty($image['url'])): ?>
                                    <img src="<?php echo htmlspecialchars($image['url']); ?>" 
                                         alt="Similar plant" 
                                         class="similar-image"
                                         loading="lazy">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6">
                    <h2 class="mb-4">Plant Identification Results</h2>
                    <?php if (isset($identified_plant['probability'])): ?>
                        <div class="mb-4">
                            <span class="confidence-badge">
                                Confidence: <?php echo number_format($identified_plant['probability'] * 100, 1); ?>%
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="plant-info">
                        <?php echo nl2br(htmlspecialchars($plant_details)); ?>
                    </div>
                    
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 