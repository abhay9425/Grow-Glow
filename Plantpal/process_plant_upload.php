<?php
session_start();
require_once 'config/database.php';
require_once 'config/api_config.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start output buffering to prevent any output before redirects
ob_start();

// Debug output
error_log("Starting process_plant_upload.php");
error_log("POST data: " . print_r($_POST, true));
error_log("FILES data: " . print_r($_FILES, true));

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to use the plant identification feature.";
    header('Location: login.php');
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['plant_image']) || $_FILES['plant_image']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['error'] = "Error uploading image. Please try again.";
    header('Location: plant_identifier.php');
    exit;
}

// Validate file type
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$file_type = $_FILES['plant_image']['type'];
if (!in_array($file_type, $allowed_types)) {
    $_SESSION['error'] = "Invalid file type. Please upload a JPEG, PNG, or GIF image.";
    header('Location: plant_identifier.php');
    exit;
}

// Validate file size (5MB max)
$max_size = 5 * 1024 * 1024; // 5MB in bytes
if ($_FILES['plant_image']['size'] > $max_size) {
    $_SESSION['error'] = "File too large. Maximum size is 5MB.";
    header('Location: plant_identifier.php');
    exit;
}

// Create uploads directory if it doesn't exist
$upload_dir = 'uploads/plant_images/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$file_extension = pathinfo($_FILES['plant_image']['name'], PATHINFO_EXTENSION);
$filename = uniqid('plant_') . '.' . $file_extension;
$filepath = $upload_dir . $filename;

// Move uploaded file
if (!move_uploaded_file($_FILES['plant_image']['tmp_name'], $filepath)) {
    $_SESSION['error'] = "Error saving uploaded file.";
    header('Location: plant_identifier.php');
    exit;
}

// Store the image path in session for the results page
$_SESSION['plant_image_path'] = $filepath;

// Generate a unique ID for this identification
$identification_id = uniqid('plant_id_');
$_SESSION['identification_id'] = $identification_id;

// Store sample plant data for demonstration
$plant_data = [
    'common_name' => 'Sample Plant',
    'scientific_name' => 'Sampleus plantus',
    'plant_type' => 'Indoor/Outdoor',
    'light_requirements' => 'Bright indirect light',
    'watering_needs' => 'Water when top inch of soil is dry',
    'soil_type' => 'Well-draining potting mix',
    'temperature_preferences' => '65-75°F (18-24°C)',
    'fertilization_needs' => 'Monthly during growing season',
    'common_problems' => 'Yellow leaves, root rot',
    'propagation_methods' => 'Stem cuttings, division',
    'growth_rate' => 'Moderate',
    'special_care_instructions' => 'Keep away from drafts, mist occasionally'
];

// Store the plant data in session
$_SESSION['plant_data'] = $plant_data;

// Redirect to the results page
header('Location: plant_identification_result.php?id=' . $identification_id);
exit;

// End output buffering and discard any output
ob_end_clean();
?> 