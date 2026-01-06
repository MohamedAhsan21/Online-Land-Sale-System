<?php
session_start();

// Restrict access for logged in user only

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to edit an ad.");
}

$current_seller_id = $_SESSION['user_id'];  
$ad_id = $_GET['id'];  

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get the ad details from the database, but only if it belongs to the logged-in seller

$stmt = $pdo->prepare("SELECT * FROM ads WHERE id = :id AND seller_id = :seller_id");
$stmt->execute([':id' => $ad_id, ':seller_id' => $current_seller_id]);
$ad = $stmt->fetch(PDO::FETCH_ASSOC);

// If no ad is found, or the ad does not belong to the seller, show an no ads message

if (!$ad) {
    die("Ad not found or you do not have permission to edit this ad.");
}

// Update the ad details

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['ad-title'];
    $description = $_POST['ad-description'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    // Update ad details

    $stmt = $pdo->prepare("UPDATE ads SET title = :title, description = :description, category = :category, price = :price WHERE id = :id AND seller_id = :seller_id");
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':category' => $category,
        ':price' => $price,
        ':id' => $ad_id,
        ':seller_id' => $current_seller_id
    ]);

    // Redirect to the All Ads page after successful update

    header("Location: all_lands.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ad</title>
    <link rel="stylesheet" href="Styles/Header-style.css">
    <link rel="stylesheet" href="Styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="Styles/edit_ad_styles.css">
</head>
<body>

    <!-- Header Starting -->

    <header>
        <div class="header-container">
            <div class="logo">
                <a href="http://localhost/IWT/"><img src="images/Logo-transparent.png" alt="Land Sale Logo"></a>
            </div>
            <nav>
                <ul class="menu">
                    <li><a href="http://localhost/IWT/">Home</a></li>
                    <li><a href="http://localhost/IWT/all_lands.php">All Ads</a></li>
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

    <div class="edit-ad-container">
        <h1>Edit Ad</h1>
        <form action="" method="POST">
            <label for="ad-title">Ad Title:</label>
            <input type="text" id="ad-title" name="ad-title" value="<?php echo htmlspecialchars($ad['title']); ?>" required>

            <label for="ad-description">Description:</label>
            <textarea id="ad-description" name="ad-description" rows="5" required><?php echo htmlspecialchars($ad['description']); ?></textarea>

            <label for="category">Category:</label>
            <select id="category" name="category" required>
                <option value="land" <?php echo $ad['category'] == 'land' ? 'selected' : ''; ?>>Land</option>
                <option value="house" <?php echo $ad['category'] == 'house' ? 'selected' : ''; ?>>House</option>
                <option value="apartment" <?php echo $ad['category'] == 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                <option value="commercial" <?php echo $ad['category'] == 'commercial' ? 'selected' : ''; ?>>Commercial</option>
            </select>

            <label for="price">Price (LKR):</label>
            <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($ad['price']); ?>" required>

            <button type="submit">Update Ad</button>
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
