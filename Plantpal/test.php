<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Image Test</title>
</head>
<body>
    <h1>Image Test</h1>
    
    <h2>Method 1: Direct Path</h2>
    <img src="assets/images/glowing-leaf-logo.png" alt="Test 1" style="width: 200px;">
    
    <h2>Method 2: PHP Path</h2>
    <?php
    $imagePath = __DIR__ . '/assets/images/glowing-leaf-logo.png';
    echo "Image path: " . $imagePath . "<br>";
    echo "File exists: " . (file_exists($imagePath) ? "Yes" : "No") . "<br>";
    ?>
    <img src="<?php echo 'assets/images/glowing-leaf-logo.png'; ?>" alt="Test 2" style="width: 200px;">
    
    <h2>Current Directory Structure:</h2>
    <pre>
    <?php
    echo "Current directory: " . __DIR__ . "\n";
    echo "Image path: " . realpath('assets/images/glowing-leaf-logo.png') . "\n";
    echo shell_exec('dir /s /b assets\images\glowing-leaf-logo.png');
    ?>
    </pre>
</body>
</html> 