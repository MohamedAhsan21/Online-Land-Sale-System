
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Lands</title>
    <link rel="stylesheet" href="styles/Header-style.css">
    <link rel="stylesheet" href="styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="styles/feedback-styles.css">
    <script src="styles/functions.js"></script>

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

    <!-- Homepage -->
	
<fieldset class="fieldset">
    <h2>Customer Feedback</h2>
    <p class="feedback">Thank you for sharing your feedback with us. While we can't respond to each message personally, we will forward your thoughts to the teams dedicated to improving EasyLands for everyone. If you have a specific question or need assistance with an issue, feel free to visit Contact us or reach out to our support team for help.</p>
    <form action="create_feedback.php" method="POST">
        <label for="name" class="form">Name</label><br>
        <input type="text" name="Name" class="textbox1" placeholder="Enter your full name" required><br><br>
        <label for="email" class="form">Email</label><br>
        <input type="email" name="Email" class="textbox1" placeholder="Enter your email address" required><br><br>
        <label for="message" class="form">Message</label><br>
        <input type="text" name="Message" class="textbox2" placeholder="Write your message" required><br><br>
        <br>
        <button type="submit" class="Submit-Button">Submit Feedback</button>
    </form>
</fieldset>

<?php
    require 'read_feedback.php';
?>

    <!-- Footer Starting -->

    <footer>
        <div class="footer-container">
            <div class="footer-section about">
                <h3>About Us</h3>
                <p>We are the leading platform for buying and selling land properties. Our goal is to connect buyers and sellers with ease and transparency.</p>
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
                    <li><i class="fas fa-envelope"></i> info@landsale.com</li>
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
            <p>&copy; 2024 Online Land Sale System. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Footer ends -->

</body>
</html>