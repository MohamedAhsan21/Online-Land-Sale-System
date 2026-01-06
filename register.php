<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Database connection

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=easy_lands", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }

    // Get form data

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password
    $role = $_POST['role']; 

    // For sellers, retrieve dob and nic if provided

    $dob = isset($_POST['dob']) ? $_POST['dob'] : null;
    $nic = isset($_POST['nic']) ? $_POST['nic'] : null;

    // Validation

    if (empty($username) || empty($email) || empty($_POST['password']) || empty($role)) {
        echo "All fields are required.";
        exit();
    }
    

    // Prepare SQL query based on user role

    if ($role === 'seller') {

        // Insert for sellers with dob and nic

        if (empty($dob) || empty($nic)) {
            echo "Date of Birth and NIC are required for sellers.";
            exit();
        }
        $sql = "INSERT INTO users (username, email, password, role, dob, nic) VALUES (:username, :email, :password, :role, :dob, :nic)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $password,
            ':role' => $role,
            ':dob' => $dob,
            ':nic' => $nic
        ]);
    } else {

        // Insert for normal users without dob and nic

        $sql = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $password,
            ':role' => $role
        ]);
    }

    // Redirect to login page after successful registration

    header("Location: login.html");
    exit();
}
?>
