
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
    else{echo "Connected successfully";
    }

if (isset($_POST['login_Btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    // $sql = "SELECT * FROM websitelogin.logindetails WHERE username = ?";

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $resultPassword = $row["password"];
            if ($password == $resultPassword) {
                header('Location: welcome.php'); // Change to the appropriate location
            } else {
                echo "<script>alert('Login unsuccessful');</script>";
            }
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Login</title>
    <link rel="stylesheet" href="\es\styless\login.css">
    <?php include 'header.php';?>

</head>

<body>

    <h1>Welcome to Travel Holidays</h1>

    <div class="center-container">
        <div class="LOGIN">
            <fieldset>

                <h2>Login your Account</h2>

                <div class="login">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username"><br>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">

                    <div class="checkbox">
                        <label for="remember-me">
                            <br><input type="checkbox" id="remember-me" name="remember-me">
                            Remember Me
                        </label>
                        <a href="#">Forgot Password?</a>
                    </div>
                    <br>
                    <button type="button" class="button1">Sign In</button><br><br><br>

                    <a href="#" class="google-btn"><i class="fa-brands fa-google"></i> Sign In with Google</a>
                </div>

            </fieldset>
        </div>
    </div>
    <!-- footer -->
    <footer>
    <?php include 'footer.php';?>
    </footer>
</body>

</html>
   