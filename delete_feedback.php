<?php
$con = new mysqli("localhost", "root", "", "easy_lands");

// Check if the connection is successful
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if(isset($_GET['Id'])) { 
    $id = $_GET['Id'];

    $sql = "DELETE FROM feedback WHERE F_id = $id"; 
    
    if($con->query($sql)) {
        header('Location: feedback.php'); 
    } else {
        echo "Error: " . $con->error;
    }
}

$con->close();
?>