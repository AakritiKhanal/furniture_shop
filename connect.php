<?php
// Database connection
$db_name = 'mysql:host=localhost;dbname=furniture_db;charset=utf8mb4';
$user_name = 'root';
$user_password = '';

try {
    $conn = new PDO($db_name, $user_name, $user_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

// Function to generate unique ID
function unique_id($length = 20) {
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charLength = strlen($chars);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $chars[random_int(0, $charLength - 1)];
    }
    return $randomString;
}

// Define user_id globally from cookie
$user_id = $_COOKIE['user_id'] ?? '';
?>
