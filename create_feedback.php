<?php

$con = new mysqli("localhost", "root", "", "easy_lands");

// Check if the connection is successful
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$name = $_POST['Name'];
$email = $_POST['Email'];
$message = $_POST['Message'];

$sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')";

if ($con->query($sql)) {
 
    header('Location: Feedback.php');
} else {
   
    echo "Error: " . $con->error;
}

$con->close();
?>

