<?php
require_once 'connection.php';

$sql = "SELECT * FROM contact_us ";
$result = $conn->query($sql);

if($result->num_rows > 0 ){
    while ($row = $result -> fetch_assoc()){
    echo "<br><tr>";
    echo "<td>" .$row["ContactID"] . "</td>";
    echo "<td>" .$row["FirstName"] . "</td>";
    echo "<td>" .$row["LastName"] . "</td>";
    echo "<td>" .$row["Email"] . "</td>";
    echo "<td>" .$row["Mobile"] . "</td>";
    echo "<td>" .$row["Inquiries"] . "</td>";
   
    echo "<td>";
    echo "<button>update</button>";
    echo "<a href=\"delete.php?delete_ID=" . $row["ContactID"] . "\"> Delete</a>";
    echo "<td>";
    echo "<tr><br>";
}
}else{
    echo"no data available";
}
$conn->close();

?>