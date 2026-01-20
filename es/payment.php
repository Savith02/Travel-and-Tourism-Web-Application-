<!DOCTYPE html>
<html>

<head>
    <title>Payment</title>
    <link rel="stylesheet" href="\es\styless\pay.css">
    
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> -->
</head>

<body>
<script>
        <?php include '\es\styless\pay.js';?>
</script>
<?php require "./header.php" ?>
    </div>
    <div class="package">
    <label for="from_lable" text-align="left">Select The Package</label>
    <select name ="Package">
    <option value = "Europe Travel Family ">Europe Travel Family</option>
    <option value = "Island Hopings ">Island Hopings</option>
    <option value = "Europe Travel Family ">Europe Travel Family</option>
    </select><br>
    </div>

    <div class="heading">
    <h2>Please select your Payment Method</h2><br>
    MASTER / VISA<br>
    </div>
    
    <div class="container">
        <div class="payment_details">
            <div class="form">
             <label for="from_lable">Enter Card Name</label>
                <input type="text" placeholder="Card Name"><br>
                <!-- </div> -->
                <!-- <div class="from_group"> -->
                <label for="from_lable">Enter Card Number</label>
                <input type="text" placeholder="Card Number"><br>
                <!-- </div> -->
                <!-- <div class="from_group"> -->
                <label for="from_lable">Expire Date</label>
                <select name="month" id="month">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                </select>

                <select name="year" id="year">
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                    <option value="2031">2031</option>
                    <option value="2032">2032</option>
                    <option value="2033">2033</option>
                    <option value="2034">2034</option>
                </select>
                <br>
                <label for="from_lable">CVV</label>
                <input type="password" placeholder="CVV">
            </div>
           
            <input type="checkbox" name="save" id="save" class="save">Save my card details.
            <p>Your Payment Amount : </p>
            <button type="submit" value="Submit" class="btn_1" onclick="openPopup()">Confirm Payment</button>
        </div>
        </div>

    <div class="heading">
        <h2>Package Over View</h2><br>
        </div>
</div>
    <!-- <div class="container_1"> -->
    <!-- <div class="total_pay"> -->
    <!-- </div> -->
    <!--Payment Succsessfully popup-->
    <!-- <div class="container_2"> -->

    <div class="popup" id="popup">
        <!-- <img src="ok.jpg" > -->
        <p>Your payment was <br>SUCCESSFUL!</p>
        <p><i>Thank you for your payment</i></p>
        <button type="reset" value="cancel" class="btn_2" onclick="closePopup()">Cancel</button>
    </div>
    <!-- </div> -->
    <div class="container">
    <form method="post"  class ="pay" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
    User Name :<input type="text" name="username" placeholder="Username"><br>
    Password :<input type="password" name="passwd" placeholder="Password"><br>
    Add your slip :<input type="file" name="image" accept="image/*"><br> <!-- File upload input -->
    E-mail:<input type="email" name="email" placeholder="Email"><br>
    <input type="submit" name="submit" value="Submit">
</form>
</div>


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

    


// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$db = "travel";

$conn = new mysqli($servername, $username, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['passwd'];
    $email = $_POST['email'];

    // File upload handling
    $targetDirectory = "uploads/";
    $targetFile = $targetDirectory . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if file is a valid image
    if (getimagesize($_FILES["image"]["tmp_name"]) !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $sql = "INSERT INTO Payment (username, password, email, Image, uploads)
                    VALUES ('$username','$password','$email','$targetFile','$targetDirectory')";

            if ($conn->query($sql) === TRUE) {
                echo '<script>alert("New record created successfully"); window.location.href = "http://localhost/view_payment.php";</script>';
                exit;
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Error uploading image.";
        }
    } else {
        echo "Invalid file type. Allowed types are JPG, PNG, and GIF.";
    }
}

$conn->close();
?>
</body>
<footer>
<?php require "./footer.php" ?>

</footer>

</html>