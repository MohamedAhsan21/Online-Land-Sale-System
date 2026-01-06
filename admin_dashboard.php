<?php
session_start();

// Allow access for users with admin role

if (!isset($_SESSION['is_admin'])) {
    header("Location: login.html");
    exit();
}

// Database connection

try {
    $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Delete the contact entry 

if (isset($_POST['delete'])) {
    $contact_id = $_POST['contact_id'];
    $sql = "DELETE FROM contacts WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $contact_id]);
}

// Get all contact messages from DB

$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Contact Messages</title>
    <link rel="stylesheet" href="Styles/admin-dashboard-style.css">
</head>
<body>

<div class="dashboard-container">
    <h1>Contact Messages</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?php echo $contact['id']; ?></td>
                    <td><?php echo htmlspecialchars($contact['name']); ?></td>
                    <td><?php echo htmlspecialchars($contact['email']); ?></td>
                    <td><?php echo htmlspecialchars($contact['message']); ?></td>
                    <td>
                        <form action="edit_contact.php" method="GET" style="display: inline-block;">
                            <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                            <button type="submit">Edit</button>
                        </form>
                        <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');" style="display: inline-block;">
                            <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                            <button type="submit" name="delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
