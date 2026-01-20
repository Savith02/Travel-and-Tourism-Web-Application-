 
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Booking & reservation</title>
        <link rel="stylesheet" href="\es\styless\booking.css">
        <script src="/booking.js"></script>
        <?php include 'header.php';?>

        <img src="/es/images/plane.png" alt="Travel" class="image">
    </head> 

    <body>
    
        <main>
            <div class="container"> 
                <header>Booking and Reservation</header>

            <form action="./booking.inc.php" method="POST" onsubmit="return validateForm()">
                <div class="form first">
                    
                    <!-- Contact Details -->
                    <div class="details Contact">
                        <span class="titile"><b>Contact Details</b></span>

                        
                        <div class="fields">

                            <div class="input-field">
                                <label>First Name :</label>
                                <input type="text" name="name" placeholder = "First Name"required>
                            </div>

                            <div class="input-field">
                                <label>Last Name :</label>
                                <input type="text" name="name1" placeholder = "Last Name"required>
                            </div>

                            <div class="input-field">
                                <label>Country Code Number :</label>
                                <input type="number"name="number" placeholder = "(+94)"required>
                            </div>

                            <div class="input-field">
                                <label>Mobile Number :</label>
                                <input type="number" name="number3" placeholder = "0123456789"required>
                            </div>

                            <div class="input-field">
                                <label>Email Address :</label>
                                <input type="email"id="email" name="email" placeholder = "abc123@gmail.com"required>
                            </div>

                        </div>
                    </div>



                    <!-- Guest Details -->
                    <div class="details Guests">
                        <span class="titile"><b>Guests</b></span>


                        <div class="fields">

                            <div class="input-field">
                                <label>Adults (Age 12+) :</label>
                                <input type="number" id="guests" name="number1" placeholder = "Number of Adults"required>
                            </div>

                            <div class="input-field">
                                <label>Childern (Age 13-) :</label>
                                <input type="number" name="number2" placeholder = "Number of Childern"required>
                            </div>
                        </div>
                    </div>


                    <!-- Tour Bookings -->
                    <div class="details Tour">
                        <span class="titile"><b>Tour Bookings</b></span>


                        <div class="fields">

                            <div class="input-field">
                                <label>Arrival Date :</label>
                                <input type="date" id="datepicker" name="date" class="datepicker" placeholder = "Enter your arival date"required>
                            </div>

                            <div class="input-field">
                                <label>Departure Date :</label>
                                <input type="date" name="date1" placeholder = "Enter your Departing date" required>
                            </div>

                            <div class="input-field">
                                <label>No of Dates :</label>
                                <input type="number" name="date2" placeholder = "" required>
                            </div>

                            <div class="input-field">
                                <label>Destinations :</label>
                                <select class="select" name="name2" required>
                                    <option value="" selected enable>Select destination</option>
                                    <option value="Paris">Paris</option>
                                    <option value="New York">New York</option>
                                    <option value="Tokyo">Tokyo</option>
                                </select>
                            </div>

                            <div class="input-field">
                                <label>Special Requests :</label>
                                <input type="text" name="name3"placeholder = "">
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="button">

                        <div class="fields">

                            <input type="reset" value="Delete" class="delete-button">
                            
                            <input type="submit" value ="Book Now"class="submit-button">
                                                           
                        </div>
                    </div>
                    

                </div>

            </form>
            </div>

        </main>
        
            <!-- footer -->
        <footer>
        <?php include 'footer.php';?>
</footer>
       
    </body>
    
    

</html> 