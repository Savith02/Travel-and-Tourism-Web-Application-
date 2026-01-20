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
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <!-- connect css to html -->
    <link rel="stylesheet" href="\es\styless\home.css">
    <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/glide.min.js"></script>
    <!-- apply library ( cdn )-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css">
     <!-- apply library ( cdn )-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

        <nav class="navbar">
            <div class="navdiv">
                <img src="\es\images\A.jpg" alt="logo" class="lo">
                <div class="logo"><a href="#">Travel Holidays</a></div>
                <ul class="nav">
                    <li class="li1"><a href="\es\home.php">Home</a></li>
                    <li class="li1"><a href="\es\AboutUs.PHP">About Us</a></li>
                    <li class="li1"><a href="\es\booking.php">Bookings</a></li>
                    <li class="li1"><a href="\es\backend\payment.php">Payments</a></li>
                    <li class="li1"><a href="\es\backend\coustomer profile.php">Customer Profile</a></li>
                    <li class="li1"><a href="\es\user.php">Admin</a></li>
                    <li class="li1"><a href="#"><i class="fa-regular fa-user"></a></i></li>
                    <button><a href="\es\login.php">LOGIN</a></button>
                    <button><a href="\es\register.php">REGISTER</a></button>
                </ul>
            </div>    
        </nav>
</head>

<body>
    <hr>

    <h1 class="topic">-TRAVEL HOLIDAYS-</h1>

    <div class="content-center">
        <div class="glide">
            <div class="glide__track" data-glide-el="track">
                <ul class="glide__slides">
                    <li class="glide__slide"><img src="\es\images\w.jpg" class="slider-image" alt="Slide 1" >  </li>
                    <li class="glide__slide"> <img src="\es\images\b.jpg" alt="Slide 2" class="slider-image"> </li>
                    <li class="glide__slide"> <img src="\es\images\m.jpg" alt="Slide 3" class="slider-image"> </li>
                    <li class="glide__slide"> <img src="\es\images\w.jpg" alt="Slide 4" class="slider-image"> </li>
                </ul>
            </div>
            <div data-glide-el="controls">
                <button data-glide-dir="<">prev</button>
                <button data-glide-dir=">">next</button>
            </div>

        </div>
    </div>
    <br>
    <h1 class="mid">WELCOME TO TRAVEL HOLIDAYS </h1>

    <p id="us"> Make Your Tour Amazing With Us </p>



    <table>
        <tr>
            <td>
            <a href = "\es\tour guide.php">  <img src="\es\images\AA.jpg" alt="travel guide" class="tab"></a>
            </td>
            <td>
            <a href = "\es\destination.php">  <img src="\es\images\AB.jpg" alt="destination" class="tab"></a>
            </td>
            <td>
            <a href = "\es\travel agent.php"> <img src="\es\images\AC.jpg" alt="travel agent" class="tab"></a>
            </td>
        </tr>
    </table>
    <hr>
    <footer>
        <div id="footer-container"></div>
        <div class="foot">
            <div class="footer-content">
                <h4>Contact Us</h4><br><br>
                <p>Email : travelholidayofficial@gmail.com</p><br>
                <p>Phone :  (+001)(0225701946) (0227824901)</p><br>
                <p>Address : 13th Street, New York,USA.</p><br>
            </div>
            <div class="footer-content">
                <h4>Quick links</h4><br><br>
                <ul class="list">
                    <li><a href="\es\home.php">Home</a></li>
                    <li><a href="\es\AboutUs.PHP">About US</a></li>
                    <li><a href="\es\terms.php">Terms & Conditions</a></li>
                    <li><a href="\es\privacy.php">Privacy & Policies</a></li>
                    <li><a href="\es\Contact.php">Contact Us</a></li>
                    <li><a href="\es\project\index.php">FAQs</a></li>
                    <li><a href="">Rate and reviews</a></li>
                    <li><a href="C:\xampp\htdocs\backend\user.php">Admin</a></li>
                    <li><a href="\es\destination.php">Destination</a></li>
                </ul>
            </div>
            <div class="footer-content">
                <h4>Follow Us</h4><br><br>
                <ul class="social-icons">
                <li><a href="https://www.google.com/search?q=facebook"><i class="fa-brands fa-facebook"></i></a></li>
                <li><a href="https://www.google.com/search?q=instergram.com"><i class="fa-brands fa-square-instagram"></i></a></li>
                <li><a href="https://www.google.com/search?q=twitter"><i class="fa-brands fa-twitter"></i></a></li>
                <li><a href="https://www.google.com/search?q=google+plus"><i class="fa-brands fa-google-plus-g"></i></a></li>
                <li><a href="https://www.google.com/search?q=youtube.com"><i class="fa-brands fa-youtube"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="bottom-bar">
            <p><b>&copy;Travel Holidays . All rights reserved</b></p>
        </div>
    </div>
        <script src="\JS\home.js"></script>
    </footer>
</body>
<script>
    new Glide('.glide').mount()
</script>

</html>