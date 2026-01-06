<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get the contact message to edit

if (isset($_GET['contact_id'])) {
    $contact_id = $_GET['contact_id'];
    $sql = "SELECT * FROM contacts WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $contact_id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        die("Message not found.");
    }
}

// Handle form submission to update the contact

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "UPDATE contacts SET name = :name, email = :email, message = :message WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,
        ':id' => $contact_id
    ]);

    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact Message</title>
    <link rel="stylesheet" href="Styles/edit-contact-style.css">

</head>
<body>

<div class="edit-container">
    <h1>Edit Message</h1>
    <form action="" method="POST">
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($contact['name']); ?>" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>" required>
        </div>
        <div>
            <label for="message">Message:</label>
            <textarea name="message" required><?php echo htmlspecialchars($contact['message']); ?></textarea>
        </div>
        <button type="submit">Update Message</button>
    </form>
</div>

</body>
</html>
