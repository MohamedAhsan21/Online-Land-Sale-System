<?php
session_start();

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get ads from DB

$sql = "SELECT * FROM ads";
$stmt = $pdo->query($sql);
$ads = $stmt->fetchAll(PDO::FETCH_ASSOC);  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Lands for Sale</title>
    <link rel="stylesheet" href="Styles/Header-style.css">
    <link rel="stylesheet" href="Styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="Styles/all-Lands-styles.css">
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


<!-- Ads Container -->
<div class="ads-container">
    <h1>All Lands for Sale</h1>
    
    <?php if (!$ads): ?>
        <p>No ads found.</p>
    <?php else: ?>
        <?php foreach ($ads as $ad): ?>
            <div class="ad-item">
                <h2><?php echo htmlspecialchars($ad['title']); ?></h2>
                <p><?php echo htmlspecialchars($ad['description']); ?></p>
                <p>Category: <?php echo htmlspecialchars($ad['category']); ?></p>
                <p>Price: LKR <?php echo number_format($ad['price'], 2); ?></p>
                <p>Contact Email: <?php echo htmlspecialchars($ad['contact_email']); ?></p>
                <p>Contact Phone: <?php echo htmlspecialchars($ad['contact_phone']); ?></p>

                
                <?php
                $image_paths = explode(",", $ad['image_paths']);
                foreach ($image_paths as $image): ?>
                    <img src="<?php echo htmlspecialchars($image); ?>" alt="Ad Image" width="200" height="150">
                <?php endforeach; ?>

                
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $ad['seller_id']): ?>
                    <div class="ad-actions">
                        <a href="edit_ad.php?id=<?php echo $ad['id']; ?>">Edit</a> |
                        <a href="delete_ad.php?id=<?php echo $ad['id']; ?>" onclick="return confirm('Are you sure you want to delete this ad?');">Delete</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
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
