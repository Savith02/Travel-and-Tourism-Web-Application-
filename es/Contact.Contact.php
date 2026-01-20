<?php

require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Fname = $_POST["Fname"];
    $Lname = $_POST["Lname"];
    $email = $_POST["Email"];
    $mobile = $_POST["Mobile"];
    $inquiries = $_POST["Inquiries"];

    $sql = "INSERT INTO contact_us (FirstName, LastName, Email, Mobile, Inquiries) 
    VALUES ('$Fname', '$Lname', '$email', '$mobile','$inquiries')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Added Successfully');</script>";
        // Assuming dashboardbackend.php is in the same directory:
        echo "<script>window.location.href='display.php'</script>";
        // OR (if in backend/ subdirectory):
        // echo "<script>window.location.href='backend/dashboardbackend.php'</script>";
    } else {
        echo "Error : " . $sql . "<br>" . $conn->error;
    }
}
    $conn->close();
?>
