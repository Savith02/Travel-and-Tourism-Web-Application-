<?php
$servername = "localhost";
$username = "root";
$password ="";
$dbname ="travel";

//Connection
$conn = new mysqli ($servername, $username, $password, $dbname);

//Checking connection errors
if ($conn -> connect_error){
    die("Connection failed:" .$conn->connect_error);
}
else{
    echo "connection succeeded";
}
?>