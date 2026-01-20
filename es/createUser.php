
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


if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['passwd'];
    $email = $_POST['email'];

    $sql = "INSERT INTO useracc (username, passwd, email) VALUES ('$username', '$password', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>