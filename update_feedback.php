<?php

$con = new mysqli("localhost", "root", "", "easy_lands");

// Check if the connection is successful
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if (isset($_GET['Id'])) {
    $id = $_GET['Id'];

    $query = "SELECT * FROM feedback WHERE F_id = $id";
    $result = $con->query($query);
    $row = $result->fetch_assoc(); 
?>
    <form action="" method="POST">
    <label for="name" class="form">Name</label><br>
    <input type="text" name="Name" class="textbox1" value="<?php echo $row['Name'];?>"><br><br>
    <label for="email" class="form">Email</label><br>
    <input type="email" name="Email" class="textbox1" value="<?php echo $row['Email'];?>"><br><br>
    <label for="message" class="form">Message</label><br>
    <input type="text" name="Message" class="textbox2" value="<?php echo $row['Message'];?>"><br><br>
    <br>
    <button type="submit" class="Submit-Button" name="submit">Update Feedback</button>
    </form>

<?php

    if (isset($_POST['submit'])) {
        $name = $_POST['Name'];
        $email = $_POST['Email'];
        $message = $_POST['Message'];

        $sql = "UPDATE feedback SET `Name`='$name', `Email`='$email', `Message`='$message' where F_id = $id";

        if ($con->query($sql)) {
            header("Location: feedback.php");
            exit();
        } else {
            echo "Error: " . $con->error;
        }
    }
}
$con->close();
?>