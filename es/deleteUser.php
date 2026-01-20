
<?php
$servername = "localhost";
$username = "root";
$password = "";
$db="travel";


// Create connection
$conn = new mysqli($servername, $username, $password, $db);

// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
// else{echo "Connected successfully";
// }


        if(isset($_POST['Reset'])) {
         $UserID= $_POST['id'];

            $sql = "DELETE FROM useracc WHERE id=$UserID";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
