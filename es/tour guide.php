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
    <title>Travel Guide</title>
    <link rel="stylesheet" href="\es\styless\tourguide.css">
    <?php include 'header.php';?>

</head>

<body>
    <header>
        <!-- <nav>
            <ul class="nav">
                <a href="first.html">Home | </a>
                <a href="#">Login | </a>
                <a href="#">Tour Guide</a>
            </ul>
        </nav>
    </header> -->

    <table>
        <tr>

            <td>
                Ready for an Unforgettable & Educational Adventure?<br>

                As your knowledge and experienced guide, We'll ensure a seamless and enriching travel expereince.
                <br>We offer tours for all intrests,from history buffs to nature enthusiasts.
                <br> In depth local knowledge and dediction to your satisfaction will make your teip unforgettable.
                <br><br><br>
                Guide types:Chauffeur and national
                <br><br><br>
                Langaugaes Offered:
                <ul>
                    <br>
                    <li>Mandarin</li>
                    <li>German</li>
                    <li>French</li>
                    <li>English</li>
                    <li>Spanish</li>
                    <li>Greek</li>
                    <li>Sinhala</li>
                </ul>


            </td>

            <td>
                <fieldset>
                    <h2>Choose a Tour Guide</h2>
                    <hr>
                    <br>
                    <div class="tour guide">
                        <label for="tour_guide_name">Enter the tour guide name (Optional):</label><br>
                        <input type="text"><br>
                        <br><br>

                        <label for="select">Guide Types</label><br>
                        <select name="Guide Types">
                            <option value="Chauffeur">Chauffeur</option>
                            <option value="National">National</option>
                        </select>
                        <br><br>
                        <br>
                        <label for="select">Languages</label>
                        <br>
                        <select name="Languages">
                            <option value="Mandarin">Mandarin</option>
                            <option value="German">German</option>
                            <option value="French">French</option>
                            <option value="English">English</option>
                            <option value="Spanish">Spanish</option>
                            <option value="Greek">Greek</option>
                            <option value="Sinhala">Sinhala</option>
                        </select>
                        <br>

                        <div class="checkbox">
                            <label for="confirm">
                                <br><input type="checkbox" id="confirm" name="confirm">
                                confirm
                            </label>
                        </div>
                        <br>

                        <button type="button" class="button1">Search</button><br>

                    </div>

                </fieldset>
            </td>

            <td>
                <fieldset>
                    <div class="tour guide">
                        <h3>Sarah Johnson</h3>
                        <p>Category:National</p>
                        <p>Languages:Spanish,French</p>
                        <p>Contact No: +1 (555) 123-4567</p>
                        <p>Address: 123 Main Street, Cityville, USA</p>
                        <p>Registration No: TG-00123</p>
                        <p>Email: sarah.johnson@example.com</p>

                    </div>
                </fieldset>

                <fieldset>
                    <div class="tour guide">
                        <h3>Juan Rodriguez</h3>
                        <p>Category:National</p>
                        <p>Languages:German</p>
                        <p>Contact No: +1 (555) 987-6543</p>
                        <p>Address: 456 Elm Street, Townsville, USA</p>
                        <p>Registration No: TG-00567</p>
                        <p>Email: juan.rodriguez@example.com</p>

                    </div>
                </fieldset>


            </td>
        </tr>
    </table>

    <!-- footer -->
    <footer>
    <?php include 'footer.php';?>

    </footer>
</body>

</html