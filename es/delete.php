<?php
//connection db
require_once 'connection.php';

//chech the delete_ID parameter i the url
if(isset($_GET['delete_ID'])){
    $deleteID = $_GET['delete_ID'];

    $sql = "DELETE FROM contact_us WHERE ContactID = '$deleteID'";
    if($conn->query($sql) === TRUE){
       echo"<script> alert ('user Account Deleted');</script>";
    echo"<script> window.location.href = 'display.php';</script> ";

    }else{
        echo"Account deleted Failed";
    }
}else{
    echo"delete id parameter not found";
}
$conn->close();

?>