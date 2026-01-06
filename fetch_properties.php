<?php

// Database connection

$host = 'localhost';
$dbname = 'easy_lands';  
$username = 'root';  
$password = '';  

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get 3 ads from latest submissions

    $stmt = $pdo->query("SELECT title, price, image_paths FROM ads ORDER BY created_at DESC LIMIT 3");
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return ads details data as JSON 

    echo json_encode($properties);

} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
?>
