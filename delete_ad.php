<?php
session_start();
$ad_id = $_GET['id']; // Get the relavent ad ID
$current_seller_id = $_SESSION['user_id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Delete the ad if ad is relevant

    $stmt = $pdo->prepare("DELETE FROM ads WHERE id = :id AND seller_id = :seller_id");
    $stmt->execute([':id' => $ad_id, ':seller_id' => $current_seller_id]);

    // Redirect back to the all ads page

    header("Location: all_lands.php");
    exit();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
