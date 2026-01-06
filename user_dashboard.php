<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get user details from the database

$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if form was submitted to update details

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    
    if ($password && $password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {

        // Update username and email

        $sql = "UPDATE users SET username = :username, email = :email WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':id' => $user_id
        ]);

        // Update password 

        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "UPDATE users SET password = :password WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':password' => $hashed_password,
                ':id' => $user_id
            ]);
        }

        $success_message = "Your details have been updated successfully.";
        // Refresh the page 
        header("Refresh:0");
    }
}

// Check if the delete account button was clicked

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    // Delete the user's account

    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $user_id]);

    // Log out the user and destroy the session

    session_destroy();
    header("Location: index.html"); // Redirect to a home
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Details</title>
    <link rel="stylesheet" href="Styles/Header-style.css">
    <link rel="stylesheet" href="Styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="Styles/dashboard-styles.css">
</head>
<body>

<!-- Header Starting -->

<header>
        <div class="header-container">
            <div class="logo">
                <a href="index.html"><img src="images/Logo-transparent.png" alt="Land Sale Logo"></a>
            </div>
            <nav>
                <ul class="menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="all_lands.php">All Ads</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <?php

            if (!isset($_SESSION['role'])) {
             echo '
                <div class="header-buttons">
                    <a href="login.html" class="login-btn">Login</a>
                    <a href="register.html" class="register-btn">Register</a>
                </div>';
            } else {
                if ($_SESSION['role'] === 'seller') {
                    echo '
                    <div class="header-buttons">
                        <a href="submit_ad.php" class="create-ad-btn">Create Ad</a>
                        
                    </div>';
                } else {
                    echo '
                    <div class="header-buttons">
                        <a href="logout.php" class="logout-btn">Logout</a>
                    </div>';
                }
            }
            ?>
        </div>
</header>

    <!-- Header Ends -->

<div class="edit-container">
    <h1>Edit Your Details</h1>

    <!-- Display error or success messages -->
    <?php if (isset($error_message)): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <?php if (isset($success_message)): ?>
        <p style="color: green;"><?php echo $success_message; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" placeholder="Enter your username" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your new password">
        </div>

        <div class="form-group">
            <label for="confirm-password">Confirm New Password</label>
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your new password">
        </div>

        <button type="submit" name="update" class="submit-btn">Save Changes</button>
    </form>

    <!-- Form to delete the account -->
    <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
        <button type="submit" name="delete" class="delete-btn">Delete Account</button>
    </form>
</div>

<!-- Footer Starting -->

<footer>
        <div class="footer-container">
            <div class="footer-section about">
                <h3>About Us</h3>
                <p>We are the leading platform for buying and selling lands. Our goal is to connect buyers and sellers with ease and transparency.</p>
            </div>
    
            <div class="footer-section quick-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="seller-registration.html">Seller Registration</a></li>
                    <li><a href="user_dashboard.php">User Dashboard</a></li>
                    <li><a href="seller_dashboard.php">Seller Dashboard</a></li>
                    <li><a href="Feedback.php">Feedback</a></li>
                </ul>
            </div>
    
            <div class="footer-section contact">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Land Street, Malabe</li>
                    <li><i class="fas fa-phone"></i> +94 123 456 789</li>
                    <li><i class="fas fa-envelope"></i> info@easylands.com</li>
                </ul>
            </div>
    
            <div class="footer-section social">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    
        <div class="footer-bottom">
            <p>&copy; 2024 Easy Lands. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Footer ends -->

</body>
</html>
