<?php
//include connection 
require_once "connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $firstname =$_POST["name"];
    $lastname =$_POST["name1"];
    $countrycodenumber =$_POST["number"];
    $mobilenumber =$_POST["number3"];
    $email =$_POST["email"];
    $adults =$_POST["number1"];
    $children=$_POST["number2"];
    $arrivaldate=$_POST["date"];
    $departuredate =$_POST["date1"];
    $noofdates =$_POST["date2"];
    $destinations =$_POST["name2"];
    $specialrequests =$_POST["name3"];

    //insert data into the database
   $sql = "INSERT INTO Booking (firstname,lastname,countrycodenumber,mobilenumber,email,adults,children,arrivaldate,departuredate,noofdates,destinations,specialrequests) 
    VALUES('$firstname','$lastname','$countrycodenumber','$mobilenumber','$email','$adults','$children',' $arrivaldate','$departuredate','$noofdates','$destinations','$specialrequests')";

    //check if the insert was successful

    if ($conn->query($sql) === TRUE) {
        echo "Data Added Successfully";
        // Assuming dashboardbackend.php is in the same directory:
        echo "<script>window.location.href='display.php'";
        // OR (if in backend/ subdirectory):
        // echo "<script>window.location.href='backend/dashboardbackend.php'</script>";
    } else {
        echo "Error : " . $sql . "<br>" . $conn->error;
    }

}
$conn->close();

?>