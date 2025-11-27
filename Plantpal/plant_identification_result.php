<?php
session_start();
require_once 'config/database.php';
require_once 'config/api_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to view plant identification results.";
    header('Location: login.php');
    exit;
}

// Check if identification ID is provided
$identification_id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$identification_id || !isset($_SESSION['identification_id']) || $identification_id !== $_SESSION['identification_id']) {
    $_SESSION['error'] = "Invalid identification ID or session expired.";
    header('Location: plant_identifier.php');
    exit;
}

// Get plant data from session
$plant_data = isset($_SESSION['plant_data']) ? $_SESSION['plant_data'] : null;
$image_path = isset($_SESSION['plant_image_path']) ? $_SESSION['plant_image_path'] : null;

if (!$plant_data || !$image_path) {
    $_SESSION['error'] = "Plant identification data not found.";
    header('Location: plant_identifier.php');
    exit;
}

// Include header
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Plant Identification Results</h1>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Identified Plant</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="<?php echo htmlspecialchars($image_path); ?>" class="img-fluid rounded" alt="Uploaded Plant Image">
                        </div>
                        <div class="col-md-8">
                            <h4><?php echo htmlspecialchars($plant_data['common_name']); ?></h4>
                            <p class="text-muted"><em><?php echo htmlspecialchars($plant_data['scientific_name']); ?></em></p>
                            <p><strong>Plant Type:</strong> <?php echo htmlspecialchars($plant_data['plant_type']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Care Instructions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Light Requirements</h5>
                            <p><?php echo htmlspecialchars($plant_data['light_requirements']); ?></p>
                            
                            <h5>Watering Needs</h5>
                            <p><?php echo htmlspecialchars($plant_data['watering_needs']); ?></p>
                            
                            <h5>Soil Type</h5>
                            <p><?php echo htmlspecialchars($plant_data['soil_type']); ?></p>
                            
                            <h5>Temperature Preferences</h5>
                            <p><?php echo htmlspecialchars($plant_data['temperature_preferences']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5>Fertilization Needs</h5>
                            <p><?php echo htmlspecialchars($plant_data['fertilization_needs']); ?></p>
                            
                            <h5>Common Problems</h5>
                            <p><?php echo htmlspecialchars($plant_data['common_problems']); ?></p>
                            
                            <h5>Propagation Methods</h5>
                            <p><?php echo htmlspecialchars($plant_data['propagation_methods']); ?></p>
                            
                            <h5>Growth Rate</h5>
                            <p><?php echo htmlspecialchars($plant_data['growth_rate']); ?></p>
                        </div>
                    </div>
                    
                    <h5>Special Care Instructions</h5>
                    <p><?php echo htmlspecialchars($plant_data['special_care_instructions']); ?></p>
                </div>
            </div>
            
            <div class="text-center mb-4">
                <a href="plant_identifier.php" class="btn btn-primary">Identify Another Plant</a>
                <a href="my_plants.php" class="btn btn-success">Add to My Plants</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 