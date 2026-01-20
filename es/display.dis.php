<?php
require_once 'connection.php';

$sql = "SELECT * FROM booking";
$result = $conn->query($sql);

if($result->num_rows > 0 ){
    while ($row = $result -> fetch_assoc()){
    echo "<br><tr>";
    echo "<td>" .$row["bookingID"] . "</td>";
    echo "<td>" .$row["firstname"] . "</td>";
    echo "<td>" .$row["lastname"] . "</td>";
    echo "<td>" .$row["countrycodenumber"] . "</td>";
    echo "<td>" .$row["mobilenumber"] . "</td>";
    echo "<td>" .$row["email"] . "</td>";
    echo "<td>" .$row["adults"] . "</td>";
    echo "<td>" .$row["children"] . "</td>";
    echo "<td>" .$row["arrivaldate"] . "</td>";
    echo "<td>" .$row["departuredate"] . "</td>";
    echo "<td>" .$row["noofdates"] . "</td>";
    echo "<td>" .$row["destinations"] . "</td>";
    echo "<td>" .$row["specialrequests"] . "</td>";
    echo "<td>";
    echo "<button>update</button>";
    echo "<button>delete</button>";
    echo "<td>";
    echo "<tr><br>";
}
}else{
    echo"no data available";
}
$conn->close();

?>


