<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Database connection
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }

    // Get form data

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Get user from the database

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // If successful login, set session variables

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin'];  // Admin user
        $_SESSION['role'] = $user['role'];  // Seller or normal user

        // Redirect based on user role and admin status
        
        if ($user['is_admin'] == 1) {
            // Admin
            header("Location: admin_dashboard.php");
        } elseif ($user['role'] == 'seller') {
            // Seller
            header("Location: seller_dashboard.php");
        } else {
            // Normal user
            header("Location: user_dashboard.php");
        }
        exit();
    } else {
        echo "Invalid login credentials.";
    }
}
?>
