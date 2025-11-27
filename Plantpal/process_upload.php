<?php
session_start();
require_once 'config/database.php';
require_once 'config/api_config.php'; // Include API key config

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start output buffering to prevent any output before redirects
ob_start();

// Debug output
error_log("Starting process_upload.php");
error_log("POST data: " . print_r($_POST, true));
error_log("FILES data: " . print_r($_FILES, true));

// Function to call Plant.id API
function identifyPlant($imagePath, $apiKey) {
    $apiUrl = 'https://api.plant.id/v3/identification';
    
    // Check if file exists and is readable
    if (!file_exists($imagePath) || !is_readable($imagePath)) {
        error_log("Error: Image file not found or not readable: " . $imagePath);
        return ['error' => 'Image file not found or not readable.'];
    }
    
    // Validate API key
    if (empty($apiKey)) {
        error_log("Error: API key is empty");
        return ['error' => 'API key is not configured properly.'];
    }
    
    // Prepare image data
    $image_data = base64_encode(file_get_contents($imagePath));
    
    $data = [
        'api_key' => $apiKey,
        'images' => [$image_data],
        'modifiers' => ["crops_fast", "similar_images"],
        'plant_language' => 'en',
        'plant_details' => [
            "common_names",
            "url",
            "wiki_description",
            "taxonomy",
            "rank",
            "gbif_id",
            "inaturalist_id",
            "image",
            "synonyms",
            "edible_parts",
            "watering",
            "propagation_methods"
        ]
    ];
    
    $payload = json_encode($data);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON Encode Error: " . json_last_error_msg());
        return ['error' => 'Failed to prepare API request data.'];
    }

    // Log the request details (excluding the image data for brevity)
    $log_data = $data;
    $log_data['images'] = ['[BASE64_IMAGE_DATA]'];
    error_log("Plant.id API Request URL: " . $apiUrl);
    error_log("Plant.id API Request Data: " . print_r($log_data, true));

    // Prepare cURL request
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_VERBOSE, true);

    // Create a temporary file handle for CURL debug output
    $verbose = fopen('php://temp', 'w+');
    curl_setopt($ch, CURLOPT_STDERR, $verbose);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    
    // Get CURL debug information
    rewind($verbose);
    $verbose_log = stream_get_contents($verbose);
    fclose($verbose);
    
    curl_close($ch);

    // Log detailed error information
    error_log("Plant.id API Response Code: " . $httpcode);
    error_log("Plant.id API Response: " . $response);
    error_log("CURL Verbose Log: " . $verbose_log);

    if ($curl_error) {
        error_log("cURL Error: " . $curl_error);
        return ['error' => 'API request failed: ' . $curl_error];
    }

    if ($httpcode !== 200) {
        $error_message = "API returned status " . $httpcode;
        if ($response) {
            $error_data = json_decode($response, true);
            if (isset($error_data['message'])) {
                $error_message .= ": " . $error_data['message'];
            }
            error_log("API Error Response: " . print_r($error_data, true));
        }
        error_log("API Error: " . $error_message);
        return ['error' => $error_message];
    }

    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON Decode Error: " . json_last_error_msg());
        return ['error' => 'Failed to parse API response: ' . json_last_error_msg()];
    }
    
    if (!isset($result['suggestions']) || empty($result['suggestions'])) {
        error_log("No plant suggestions found in API response");
        return ['error' => 'Could not identify the plant from the image. Please try a clearer image.'];
    }

    // Get the most likely suggestion
    $suggestion = $result['suggestions'][0];
    
    // Build a structured response
    $plant_info = [
        'plant_name' => $suggestion['plant_name'] ?? 'Unknown Plant',
        'probability' => $suggestion['probability'] ?? 0,
        'plant_details' => [
            'scientific_name' => $suggestion['plant_details']['scientific_name'] ?? null,
            'common_names' => $suggestion['plant_details']['common_names'] ?? [],
            'url' => $suggestion['plant_details']['url'] ?? null,
            'wiki_description' => [
                'value' => $suggestion['plant_details']['wiki_description']['value'] ?? 'No description available.'
            ],
            'watering' => $suggestion['plant_details']['watering']['description'] ?? 'No watering information available.',
            'propagation_methods' => $suggestion['plant_details']['propagation_methods'] ?? []
        ],
        'similar_images' => $suggestion['similar_images'] ?? []
    ];

    return $plant_info;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['plant_image']) || $_FILES['plant_image']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Error uploading image. Please try again.";
        error_log("Upload error: " . print_r($_FILES['plant_image']['error'], true));
        header('Location: index.php');
        exit;
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $file_type = $_FILES['plant_image']['type'];

    if (!in_array($file_type, $allowed_types)) {
        $_SESSION['error'] = "Invalid file type. Please upload a JPEG, PNG, or GIF image.";
        error_log("Invalid file type: " . $file_type);
        header('Location: index.php');
        exit;
    }

    // Check if API key is set
    if (!defined('PLANT_ID_API_KEY') || empty(PLANT_ID_API_KEY)) {
        $_SESSION['error'] = "Plant Identification API key is not configured. Please contact support.";
        error_log("Plant.id API Key not configured.");
        header('Location: index.php');
        exit;
    }

    $upload_dir = 'uploads/plants/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_extension = pathinfo($_FILES['plant_image']['name'], PATHINFO_EXTENSION);
    $file_name = uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $file_name;

    error_log("Attempting to upload file to: " . $target_path);

    if (move_uploaded_file($_FILES['plant_image']['tmp_name'], $target_path)) {
        error_log("File successfully uploaded to: " . $target_path);
        
        // Store the uploaded image path in session for display on index page
        $_SESSION['last_uploaded_image'] = $target_path;
        
        // Call the Plant Identification API
        $identification_result = identifyPlant($target_path, PLANT_ID_API_KEY);

        if (isset($identification_result['error'])) {
            $_SESSION['error'] = $identification_result['error'];
            error_log("Identification error: " . $identification_result['error']);
            header('Location: index.php');
            exit;
        }

        // Store results in session
        $_SESSION['identified_plant'] = $identification_result;
        $_SESSION['plant_image'] = $target_path;
        
        error_log("Redirecting to plant_details.php with identified plant: " . print_r($identification_result, true));
        header('Location: plant_details.php');
        exit;

    } else {
        $_SESSION['error'] = "Error saving the uploaded file.";
        error_log("Failed to move uploaded file to: " . $target_path);
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}

// End output buffering and discard any output
ob_end_clean();
?> 