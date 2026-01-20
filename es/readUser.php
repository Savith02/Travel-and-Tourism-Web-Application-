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

$sql = "SELECT * FROM useracc";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "Username: " . $row["username"]. " - Email: " . $row["email"]. "<br>";
  }
} else {
  echo "0 results";
}
?>