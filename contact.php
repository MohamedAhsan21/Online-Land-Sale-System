<?php
session_start();

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Post the contact entry to DB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)"; // Insert data to DB tables
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message
    ]);

    $success_message = "Your message has been submitted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Lands - Contact Us</title>
    <link rel="stylesheet" href="Styles/Header-style.css">
    <link rel="stylesheet" href="Styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="Styles/Contactpage-style.css">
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

    <main>
        <section class="contact-section">
            <div class="container">

            <h1>Contact Us</h1>
            <br>

            <div class="contact-info">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p><strong>Address:</strong> 123 Land Street, Malabe</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <p><strong>Phone:</strong> +94 123 456 789</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <p><strong>Email:</strong> info@landsale.com</p>
                    </div>
                </div>
            

                
                <?php if (isset($success_message)): ?>
                    <p style="color: green;"><?php echo $success_message; ?></p>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="name">Your Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message:</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </section>
    </main>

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
