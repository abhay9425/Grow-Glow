<?php
session_start();
require_once 'config/database.php';

// Load environment variables from .env file
$env_file = __DIR__ . '/.env';
if (file_exists($env_file)) {
    $env = parse_ini_file($env_file);
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Function to get plant details from Gemini API
function getPlantDetailsByName($plant_name) {
    // Get API key from environment variables
    $api_key = getenv('GOOGLE_API_KEY');
    
    // If not found in environment, try to get it from the .env file directly
    if (empty($api_key)) {
        $env_file = __DIR__ . '/.env';
        if (file_exists($env_file)) {
            $env = parse_ini_file($env_file);
            if (isset($env['GOOGLE_API_KEY'])) {
                $api_key = $env['GOOGLE_API_KEY'];
            }
        }
    }
    
    // If still empty, log error and return error message
    if (empty($api_key)) {
        error_log("API key is not set in environment variables or .env file");
        return "Error: API key not configured. Please contact support.";
    }
    
    // Trim any whitespace from the API key
    $api_key = trim($api_key);
    
    // Use the correct API endpoint URL with region
    $base_url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.0-pro/generateContent";
    $endpoint = $base_url . "?key=" . urlencode($api_key);
    
    $prompt = "Provide detailed information about the plant: " . $plant_name . ". Include the following information in a structured format:
    1. Scientific name
    2. Common names
    3. Plant type (indoor/outdoor)
    4. Watering requirements
    5. Light requirements
    6. Temperature preferences
    7. Soil type
    8. Fertilization needs
    9. Common problems and solutions
    10. Propagation methods
    11. Growth rate and size expectations
    12. Special care instructions";
    
    // Format request data according to Gemini API specifications
    $data = [
        "contents" => [
            [
                "role" => "user",
                "parts" => [
                    [
                        "text" => $prompt
                    ]
                ]
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.7,
            "topK" => 40,
            "topP" => 0.95,
            "maxOutputTokens" => 1024,
        ],
        "safetySettings" => [
            [
                "category" => "HARM_CATEGORY_HARASSMENT",
                "threshold" => "BLOCK_NONE"
            ],
            [
                "category" => "HARM_CATEGORY_HATE_SPEECH",
                "threshold" => "BLOCK_NONE"
            ],
            [
                "category" => "HARM_CATEGORY_SEXUALLY_EXPLICIT",
                "threshold" => "BLOCK_NONE"
            ],
            [
                "category" => "HARM_CATEGORY_DANGEROUS_CONTENT",
                "threshold" => "BLOCK_NONE"
            ]
        ]
    ];
    
    // Enable error reporting for debugging
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
    // Log the API request
    error_log("Sending request to Gemini API for plant: " . $plant_name);
    error_log("API Endpoint: " . $endpoint);
    error_log("Request data: " . json_encode($data));
    
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For development only, remove in production
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Log the API response
    error_log("API Response Code: " . $http_code);
    error_log("API Response: " . $response);
    
    if (curl_errno($ch)) {
        error_log("cURL Error: " . curl_error($ch));
        curl_close($ch);
        return "Error connecting to the API. Please try again later.";
    }
    
    curl_close($ch);
    
    if ($http_code === 200) {
        $result = json_decode($response, true);
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        } else {
            error_log("Unexpected API response structure: " . print_r($result, true));
            return "Error: Unexpected response from the API. Please try again later.";
        }
    } else if ($http_code === 404) {
        error_log("API Error: Endpoint not found (404). Check if the API endpoint URL is correct.");
        return "Error: The API endpoint was not found. This may be due to an incorrect API URL or an invalid API key. Please contact support.";
    } else if ($http_code === 403) {
        error_log("API Error: Forbidden (403). Check if the API key has the necessary permissions.");
        return "Error: Access to the API is forbidden. This may be due to an invalid API key or insufficient permissions. Please contact support.";
    } else if ($http_code === 401) {
        error_log("API Error: Unauthorized (401). Check if the API key is valid.");
        return "Error: Unauthorized access to the API. This may be due to an invalid API key. Please contact support.";
    } else {
        error_log("API Error: HTTP Code " . $http_code . " Response: " . $response);
        return "Error: The API returned status code " . $http_code . ". Please try again later.";
    }
}

// Process plant name search if form is submitted
$plant_details = null;
$search_error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_plant'])) {
    error_log("Search form submitted");
    $plant_name = trim($_POST['plant_name']);
    error_log("Plant name received: " . $plant_name);
    
    if (!empty($plant_name)) {
        error_log("Calling getPlantDetailsByName for: " . $plant_name);
        $plant_details = getPlantDetailsByName($plant_name);
        error_log("API Response received: " . ($plant_details ? "yes" : "no"));
        
        if (strpos($plant_details, "Error:") === 0) {
            $search_error = $plant_details;
            $plant_details = null;
        }
    } else {
        $search_error = "Please enter a plant name to search.";
        error_log("Empty plant name submitted");
    }
}

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Debug output
error_log("Session data in index.php: " . print_r($_SESSION, true));
if (isset($_SESSION['last_uploaded_image'])) {
    error_log("Last uploaded image path: " . $_SESSION['last_uploaded_image']);
    error_log("File exists: " . (file_exists($_SESSION['last_uploaded_image']) ? 'Yes' : 'No'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grow-Glow - Your Plant Care Companion</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #2e8b57;
            --primary-light: #3cb371;
            --secondary: #f8f9fa;
            --accent: #ff7f50;
        }
        
        .hero-section {
            background: linear-gradient(135deg, rgba(46,139,87,0.05) 0%, rgba(255,255,255,1) 100%);
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-image-container {
            position: absolute;
            right: -5%;
            top: 50%;
            transform: translateY(-50%);
            width: 55%;
            height: 90%;
            border-radius: 30px 0 0 30px;
            overflow: hidden;
            box-shadow: -10px 10px 40px rgba(0,0,0,0.1);
        }
        
        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }
        
        .hero-image:hover {
            transform: scale(1.15);
        }
        
        .hero-content {
            width: 50%;
            padding-left: 8%;
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: #1a1a1a;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: #666;
            margin-bottom: 2rem;
            max-width: 500px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .btn-hero {
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-hero {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary-hero:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }
        
        .btn-secondary-hero {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        
        .btn-secondary-hero:hover {
            background: var(--primary);
            color: white;
        }
        
        @media (max-width: 1024px) {
            .hero-image-container {
                width: 100%;
                height: 50%;
                position: relative;
                right: 0;
                top: 0;
                transform: none;
                border-radius: 0;
            }
            
            .hero-content {
                width: 100%;
                padding: 2rem;
                text-align: center;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .hero-section {
                flex-direction: column;
            }
        }
        
        .animate-glow {
            animation: glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from {
                filter: drop-shadow(0 0 2px rgba(46, 204, 113, 0.6));
                transform: scale(1);
            }
            to {
                filter: drop-shadow(0 0 12px rgba(46, 204, 113, 0.8));
                transform: scale(1.05);
            }
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5fef5;
            color: #333;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, rgba(46,139,87,0.1) 0%, rgba(255,255,255,1) 100%);
            padding: 0; /* Remove default padding for full-width image */
        }
        
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0));
        }

        .content-section {
            padding-top: 2rem;
        }
        
        .feature-item {
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }
        
        .feature-item:hover {
            transform: translateY(-5px);
            background-color: rgba(46,139,87,0.05);
        }
        
        .upload-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .btn-plant {
            background-color: var(--primary);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-plant:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46,139,87,0.3);
        }
        
        .btn-accent {
            background-color: var(--accent);
            color: white;
        }
        
        .btn-accent:hover {
            background-color: #ff6347;
        }
        
        .reminder-link {
            display: inline-block;
            margin-top: 10px;
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .reminder-link:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Search Form Styles */
        .search-form {
            position: relative;
        }

        .search-input {
            padding-right: 3rem;
        }

        .search-button {
            min-width: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <?php include 'includes/header.php'; ?>
    
    <main class="flex-grow">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">
                    Welcome to <span class="text-green-600">Grow-Glow</span>
                </h1>
                <p class="hero-subtitle">
                    Your ultimate plant care companion for identifying plants, tracking their care, and getting personalized reminders.
                </p>
                <div class="hero-buttons">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn-hero btn-primary-hero">Get Started</a>
                        <a href="login.php" class="btn-hero btn-secondary-hero">Sign In</a>
                    <?php else: ?>
                        <a href="plant_identification.php" class="btn-hero btn-primary-hero">Identify Plants</a>
                        <a href="my_plants.php" class="btn-hero btn-secondary-hero">My Plants</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-image-container">
                <img src="/plantpal/Plantpal/assets/images/Screenshot 2025-04-22 023508.png" 
                     alt="Grow-Glow Hero" 
                     class="hero-image">
            </div>
        </section>

        <div class="content-section">
            <div class="container mx-auto px-4">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <div class="flex">
                            <div class="py-1">
                                <svg class="h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold">Error</p>
                                <p><?php echo htmlspecialchars($_SESSION['error']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <div class="flex flex-col lg:flex-row gap-8 items-center">
                    <!-- Left Column -->
                    <div class="lg:w-1/2 space-y-8">
                        <div>
                            <h1 class="text-5xl font-bold text-gray-800 mb-4">Welcome to <span class="text-green-700">Grow-Glow</span></h1>
                            <p class="text-xl text-gray-600 mb-6">Your ultimate plant care companion for identifying plants, tracking their care, and getting personalized reminders</p>
                            
                            <!-- Search Plant Form -->
                            <div class="mb-8 p-6 bg-white rounded-lg shadow-sm">
                                <h3 class="text-xl font-bold text-green-700 mb-4">Search Plant Information</h3>
                                <form method="GET" action="plant_details.php" id="searchForm" class="search-form flex gap-2">
                                    <input type="text" 
                                           id="plant" 
                                           name="plant" 
                                           class="flex-grow form-control search-input" 
                                           placeholder="Enter plant name (e.g., Monstera, Snake Plant)" 
                                           value="<?php echo isset($_GET['plant']) ? htmlspecialchars($_GET['plant']) : ''; ?>"
                                           required>
                                    <button type="submit" 
                                            class="btn btn-plant search-button px-4 rounded-lg">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </form>
                            </div>

                            <?php if (isset($search_error)): ?>
                                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                                    <p><?php echo htmlspecialchars($search_error); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if (isset($plant_details) && $plant_details): ?>
                                <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
                                    <h3 class="text-xl font-bold text-green-700 mb-4">Plant Information</h3>
                                    <div class="plant-details text-gray-600 whitespace-pre-line">
                                        <?php echo nl2br(htmlspecialchars($plant_details)); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- User Account Options -->
                            <div class="flex flex-wrap gap-4 mb-6">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="profile.php" class="btn btn-outline-primary px-4 py-2 rounded-lg font-medium">
                                        <i class="fas fa-user mr-2"></i> Profile
                                    </a>
                                    <a href="my_plants.php" class="btn btn-outline-success px-4 py-2 rounded-lg font-medium">
                                        <i class="fas fa-leaf mr-2"></i> My Plants
                                    </a>
                                    <a href="logout.php" class="btn btn-outline-danger px-4 py-2 rounded-lg font-medium">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary px-4 py-2 rounded-lg font-medium">
                                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                                    </a>
                                    <a href="register.php" class="btn btn-success px-4 py-2 rounded-lg font-medium">
                                        <i class="fas fa-user-plus mr-2"></i> Create Free Account
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div class="feature-item p-5 rounded-lg bg-white shadow-sm">
                                <h3 class="text-xl font-bold text-green-700 mb-2">Plant Identification</h3>
                                <p class="text-gray-600">Upload a photo to identify any plant instantly with our advanced AI technology.</p>
                            </div>
                            
                            <div class="feature-item p-5 rounded-lg bg-white shadow-sm">
                                <h3 class="text-xl font-bold text-green-700 mb-2">Care Tracking</h3>
                                <p class="text-gray-600">Never forget to water your plants again with our personalized care schedules.</p>
                            </div>
                            
                            <div class="feature-item p-5 rounded-lg bg-white shadow-sm">
                                <h3 class="text-xl font-bold text-green-700 mb-2">Plant Reminders</h3>
                                <p class="text-gray-600">Track when your plants were last watered and get notified when it's time to water them again.</p>
                                <a href="reminders.php" class="reminder-link">View my plant reminders →</a>
                            </div>
                            
                            <div class="feature-item p-5 rounded-lg bg-white shadow-sm">
                                <h3 class="text-xl font-bold text-green-700 mb-2">Pest Control</h3>
                                <p class="text-gray-600">Get expert advice on dealing with common plant pests and diseases.</p>
                                <a href="pest_identification.php" class="reminder-link">Identify plant pests →</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="lg:w-1/2">
                        <div class="upload-section p-8">
                            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Identify Your Plant</h2>
                            <form action="process_upload.php" method="POST" enctype="multipart/form-data" id="plantForm">
                                <div class="mb-6">
                                    <div class="flex items-center justify-center w-full">
                                        <label for="plant_image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-green-300 border-dashed rounded-lg cursor-pointer bg-green-50 hover:bg-green-100 transition">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-12 h-12 mb-4 text-green-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                                </svg>
                                                <p class="mb-2 text-lg text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                                <p class="text-sm text-gray-400">SVG, PNG, JPG or GIF (MAX. 5MB)</p>
                                            </div>
                                            <input id="plant_image" type="file" class="hidden" name="plant_image" accept="image/*" required />
                                        </label>
                                    </div>
                                    <!-- Image Preview Container -->
                                    <div id="imagePreviewContainer" class="mt-4 hidden">
                                        <h3 class="text-lg font-semibold text-gray-700 mb-2">Selected Image:</h3>
                                        <img id="imagePreview" src="" alt="Selected image preview" class="w-full h-64 object-cover rounded-lg shadow-md">
                    </div>
                </div>
                                <button type="submit" class="w-full btn-plant py-3 rounded-lg font-semibold text-lg shadow-md" id="identifyBtn">
                                    Identify Plant
                                </button>
                            </form>

                            <?php if (isset($_SESSION['last_uploaded_image']) && file_exists($_SESSION['last_uploaded_image'])): ?>
                                <div class="mt-6">
                                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Last Uploaded Image</h3>
                                    <img src="<?php echo htmlspecialchars($_SESSION['last_uploaded_image']); ?>" 
                                         alt="Last uploaded plant" 
                                         class="w-full h-64 object-cover rounded-lg shadow-md">
                                </div>
                            <?php endif; ?>
            </div>
                        
                        <div class="mt-8 bg-white p-6 rounded-lg shadow-sm">
                            <h3 class="text-xl font-bold text-green-700 mb-4">New to Grow-Glow?</h3>
                            <p class="text-gray-600 mb-4">Join our community of plant lovers and get access to all features!</p>
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <a href="register.php" class="btn-accent px-6 py-3 rounded-lg font-semibold inline-block text-center">
                                    Create Free Account
                                </a>
                            <?php else: ?>
                                <a href="my_plants.php" class="btn-accent px-6 py-3 rounded-lg font-semibold inline-block text-center">
                                    My Plants
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        document.getElementById('plant_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const previewContainer = document.getElementById('imagePreviewContainer');
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        });

        // Form validation and loading state
        document.getElementById('plantForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('plant_image');
            const submitBtn = document.getElementById('identifyBtn');
            
            if (!fileInput.files.length) {
                e.preventDefault();
                alert('Please select an image to identify.');
                return;
            }
            
            // Change button text to show loading state
            submitBtn.textContent = 'Identifying...';
            submitBtn.disabled = true;
        });
        
        // Search form handling
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            const searchIcon = submitButton.querySelector('i.fas.fa-search');
            
            // Hide the search icon and show the loading spinner
            searchIcon.style.display = 'none';
            submitButton.insertAdjacentHTML('afterbegin', '<span class="loading-spinner"></span>');
            submitButton.disabled = true;
            
            // Scroll to results area
            setTimeout(() => {
                const resultsArea = document.querySelector('.plant-details');
                if (resultsArea) {
                    resultsArea.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 500);
        });
    </script>
</body>
</html> 