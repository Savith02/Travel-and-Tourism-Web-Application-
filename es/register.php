<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="\es\styless\register.css">
    <?php include 'header.php';?>
</head>

<body>
    <header>
        <nav>
            <ul class="nav">
                <a href="\es\privacy.php">Privacy and Policies | </a>
                <a href="\es\register.php">Registration | </a>
                <a href="\es\login.php">Login</a>
            </ul>
        </nav>
    </header>
    <hr>
    <!-- <img src="\register image.jpg" alt="registration" class="register1"></td> -->

    <div class="center-container">
        <table>

            <tr>
                <td><img src="/images/registration.jpeg" alt="registration" class="register"></td>

                <td>
                    <div class="container">
                        <h2>User Registration</h2>
                        <form id="registrationForm">
                            <input type="text" id="username" name= "username" placeholder="Username" required>
                            <br><br>
                            <input type="email" id="email" name="email" placeholder="Email" required>
                            <br><br>
                            <input type="password" id="password" name = "password"placeholder="Password" required>
                            <br><br>
                            <input type="Confirm password" id="Confirm password" name = "confirmpass " placeholder="Confirm Password" required>
                            <br><br>
                            <button type="submit" name = "submit">Register</button class="submit"><br>

                            <button><a href="\es\login.php">Sign In</a></button>
                            <!-- <> -->


                            <hr>
                            <a href="#" class="google-btn" alt="Sign Up With Google"><i class="fa-brands fa-google"></i> Sign Up with Google</a><br>
                            <a href="#" class="facebook-btn" alt="Sign Up With Facebook"><i class="fa-brands fa-facebook"></i> Sign Up with Facebook</a>
                    </div>

                    </form>
    </div>
    </td>


    </tr>

    </table>
    </div>
    <!-- footer -->
    <footer>
    <?php include 'footer.php';?>
    </footer>
</body>

</html>
