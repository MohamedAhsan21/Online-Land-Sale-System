<html>
    <head>
        <script>
            function del_feedback(id) {
                var result = confirm("Do you wish to delete this feedback?");
                return result;
            }
        </script>
        <link rel="stylesheet" href="styles/feedback-styles.css">
    </head>
    <body>
            <h2 style="color:white">Feedback Details</h2>
            <?php
                $con = new mysqli("localhost", "root", "", "easy_lands");

                // Check if the connection is successful
                if ($con->connect_error) {
                    die("Connection failed: " . $con->connect_error);
                }         

            $sql = "SELECT * FROM feedback"; 
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='ftable' border=1>";
                echo "<tr><th>Name</th><th>Email Address</th><th>Message</th><th>Action</th></tr>";

                while ($row = $result->fetch_assoc()) {
                    $id = $row["F_id"];
                    echo "<tr>
                        <td>".$row["Name"]."</td>
                        <td>".$row["Email"]."</td>
                        <td>".$row["Message"]."</td>
                        <td>
                            <a href='update_feedback.php?Id=$id' class='update-btn';'>Update</a>
                            <a href='delete_feedback.php?Id=$id' class='dlt-btn' onclick='return del_feedback($id);'>Delete</a>
                          </td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "No Results";
            }

            $con->close();
            ?>
    </body>
</html>