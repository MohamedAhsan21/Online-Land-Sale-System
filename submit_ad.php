<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Assign seller_id from session
$seller_id = $_SESSION['user_id'];

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get data
    $title = htmlspecialchars($_POST['ad-title']);
    $description = htmlspecialchars($_POST['ad-description']);
    $category = htmlspecialchars($_POST['category']);
    $price = floatval($_POST['price']);
    $contact_email = filter_var($_POST['contact-email'], FILTER_SANITIZE_EMAIL);
    $contact_phone = htmlspecialchars($_POST['contact-phone']);

    // Validate all required fields
    if (empty($title) || empty($description) || empty($category) || empty($price) || empty($contact_email) || empty($contact_phone)) {
        die("Please fill in all required fields.");
    }

    // Validate email
    if (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Upload the ad image
    $image_paths = [];
    $upload_dir = "uploads/";
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_file_size = 2 * 1024 * 1024; 

    if (isset($_FILES['image-upload']) && is_array($_FILES['image-upload']['tmp_name'])) {
        foreach ($_FILES['image-upload']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['image-upload']['name'][$key];
            $file_tmp = $_FILES['image-upload']['tmp_name'][$key];
            $file_type = $_FILES['image-upload']['type'][$key];
            $file_size = $_FILES['image-upload']['size'][$key];

            // Validate image type and size
            if (!in_array($file_type, $allowed_types)) {
                die("Only JPG, PNG, and GIF files are allowed.");
            }

            if ($file_size > $max_file_size) {
                die("File size should not exceed 2 MB.");
            }

            // Set image upload path with a unique name
            $upload_file = $upload_dir . uniqid() . "_" . basename($file_name);

            // Move the uploaded file to the directory
            if (move_uploaded_file($file_tmp, $upload_file)) {
                $image_paths[] = $upload_file; // Save relative img path
            } else {
                die("Error uploading file: " . $file_name);
            }
        }
    }

    // Convert image paths array to string

    $image_paths_string = implode(",", $image_paths);

    // Insert data into the database

    $sql = "INSERT INTO ads (title, description, category, price, image_paths, contact_email, contact_phone, seller_id)
            VALUES (:title, :description, :category, :price, :image_paths, :contact_email, :contact_phone, :seller_id)";

    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':category' => $category,
            ':price' => $price,
            ':image_paths' => $image_paths_string,
            ':contact_email' => $contact_email,
            ':contact_phone' => $contact_phone,
            ':seller_id' => $seller_id 
        ]);

        // Redirect after successful submission
        
        header("Location: all_lands.php");
        exit();
    } catch (PDOException $e) {
        die("Error submitting the ad: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Ad</title>
    <link rel="stylesheet" href="Styles/Header-style.css">
    <link rel="stylesheet" href="Styles/Footer-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../IWT/Styles/submit-ad-styles.css">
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

    
    <div class="create-ad-container">
        <h1>Create New Ad</h1>

        <form action="submit_ad.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="ad-title">Ad Title:</label>
                <input type="text" id="ad-title" name="ad-title" required>
            </div>

            
            <div class="form-group">
                <label for="ad-description">Description:</label>
                <textarea id="ad-description" name="ad-description" rows="5" required></textarea>
            </div>

            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="residential">Residential</option>
                    <option value="forest">Forest</option>
                    <option value="agriculture">Agriculture</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>

            
            <div class="form-group">
                <label for="price">Price (LKR):</label>
                <input type="number" id="price" name="price" required>
            </div>

            
            <div class="form-group">
                <label for="image-upload">Upload Images:</label>
                <input type="file" id="image-upload" name="image-upload" accept="image/*" multiple required>
            </div>

            
            <div class="form-group">
                <label for="contact-email">Contact Email:</label>
                <input type="email" id="contact-email" name="contact-email" required>
            </div>

            <div class="form-group">
                <label for="contact-phone">Contact Phone:</label>
                <input type="tel" id="contact-phone" name="contact-phone" pattern="^\d{10}$" required>
            </div>

            
            <div class="form-group">
                <button type="submit" class="submit-btn">Submit Ad</button>
            </div>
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
                    <li><a href="Feedback.html">Feedback</a></li>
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
