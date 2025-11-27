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

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: my_plants.php');
    exit;
}

$plant_id = $_GET['id'];

// Fetch plant details from database
$stmt = $pdo->prepare("SELECT * FROM plants WHERE id = ? AND user_id = ?");
$stmt->execute([$plant_id, $_SESSION['user_id']]);
$plant = $stmt->fetch();

if (!$plant) {
    header('Location: my_plants.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($plant['name']); ?> - Plant Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2e8b57;
            --primary-light: #3cb371;
            --secondary: #f8f9fa;
            --accent: #ff7f50;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .plant-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .plant-card:hover {
            transform: translateY(-5px);
        }
        
        .plant-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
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
        
        .last-watered {
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="plant-card p-4">
                    <?php if (!empty($plant['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($plant['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($plant['name']); ?>" 
                             class="plant-image mb-4">
                    <?php endif; ?>
                    
                    <div class="plant-details">
                        <h2 class="text-2xl font-bold mb-3"><?php echo htmlspecialchars($plant['name']); ?></h2>
                        
                        <?php if (!empty($plant['scientific_name'])): ?>
                            <p class="text-gray-600 italic mb-3"><?php echo htmlspecialchars($plant['scientific_name']); ?></p>
                        <?php endif; ?>
                        
                        <p class="last-watered mb-4">
                            <i class="fas fa-tint text-blue-400 mr-2"></i>
                            Last Watered: <?php echo $plant['last_watered'] ? date('F j, Y', strtotime($plant['last_watered'])) : 'Not recorded'; ?>
                        </p>
                        
                        <div class="d-grid gap-2">
                            <a href="add_reminder.php?plant_id=<?php echo $plant_id; ?>" class="btn btn-plant">
                                <i class="fas fa-bell mr-2"></i> Add Reminder
                            </a>
                            <a href="my_plants.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-2"></i> Back to My Plants
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 