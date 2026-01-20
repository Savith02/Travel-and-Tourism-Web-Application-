<?php

$servername = "localhost";
$username = "root";
$password = "";
$db = "travel";

// Create connection
$conn = new mysqli($servername, $username, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Agent</title>
    <link rel="stylesheet" href="\es\styless\travelagent.css">
   
</head>
<body>
<?php include 'header.php';?>

    <fieldset>
        <table>

            <tr>
                <td>
                    <h1>Travel Agents</h1>

                    <p>Travel Agents can organise our holiday getting you the best deals and providing you with the<br>
                        hotels, transportation and other assistance needed to make your holiday an unforgettable one.
                    </p>
                    <fieldset>

                        <div class="travel-agent">
                            <h2>Global Adventures Travel Agency</h2>
                            <p>Address: 123 Main Street, Cityville, USA</p>
                            <p>Web: www.globaladventures.com </p>
                            <p>Telephone: +1 (555) 123-4567</p>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="travel-agent">
                            <h2>Wanderlust Voyages</h2>
                            <p>Address: 456 Oak Avenue, Townsville, USA</p>
                            <p>Web: www.wanderlustvoyages.com</p>
                            <p>Telephone: +1 (555) 987-6543</p>
                        </div>
                </td>
    </fieldset>


    <td>

        <img src="\es\images\AC.jpg" alt="Travel agent" class="picture">

        <fieldset>
            <h2>Search for a Travel Agent</h2>
            <hr>
            <div class="search">
                <label for="Travel Agent">Enter a Travel Agent:</label><br>
                <input type="text" placeholder="Enter a Travel Agent"><br>
                <br>
                <select name="location">
                    <option value="">All Location</option><br>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="India">India</option>
                    <option value="China">China</option>
                    <option value="Middle East">Middle East</option>
                    <option value="Canada">Canada</option>
                </select>

                <br><br>
                <button type="button" class="button">Search</button><br>
                <button type="button" class="button">Request</button><br>
        </fieldset>


    </td>
    </div>
    </tr>


    </fieldset>
    </th>
    </table>
    <!-- footer -->
    <footer>
    <?php include 'footer.php';?>
    </footer>
</body>

</html>