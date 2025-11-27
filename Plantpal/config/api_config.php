<?php

// Load environment variables from .env file
$env_file = __DIR__ . '/../.env';
if (file_exists($env_file)) {
    $env_content = file_get_contents($env_file);
    $lines = explode("\n", $env_content);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            putenv("$key=$value");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

// Define API keys as constants
if (!defined('GOOGLE_API_KEY')) {
    define('GOOGLE_API_KEY', 'AIzaSyDsucGMRRmBAsr1eXIu2Lz-WKMM6IGN1QI');
}

if (!defined('PLANT_ID_API_KEY')) {
    define('PLANT_ID_API_KEY', 'AIzaSyDsucGMRRmBAsr1eXIu2Lz-WKMM6IGN1QI');
}

// Log API key status for debugging
error_log("API Config: GOOGLE_API_KEY is " . (defined('GOOGLE_API_KEY') ? "defined" : "not defined"));
error_log("API Config: PLANT_ID_API_KEY is " . (defined('PLANT_ID_API_KEY') ? "defined" : "not defined"));

?> 