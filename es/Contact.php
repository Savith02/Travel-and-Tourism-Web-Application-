<html>
    <head>

        <meta charset="UTF-8">
        <title>Contact us</title>
        <link rel = "stylesheet" href ="\es\styless\contact.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="footer.js"></script>

        <?php require "./header.php" ?>
        <script>
function validateEmail() {
    var email = document.getElementById("email").value; 
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailPattern.test(email)) { 
        alert("Valid email address!");
        return true;
    } else {
        alert("Invalid email address! Please enter a valid email.");
        return false;
    }
}
</script>

    </head>
    
    <body>
        <div class= "container">
        <br>
        <center><h2>HOW CAN WE HELP?</h2></center>
        </div> 
        <table align=center>
            <tr>
                
                <th>Location</th>
                <th>Telephone</th>
                <th>E-mail</th>
                
            </tr>
            <tr>
                    <td>No 21, Galle RD <br> Bambalapitiya <br></td>
                    <td> 077 6331234</td>
                   <td>travelholidaysofficial@gmail.com </td>
            </tr>
            <tr>
                    <td> 02 Floor</td>
                    <td> 077 1584632</td>
            </tr>
            <tr>
                    <td>Colombo 04</td>
            </tr>
        </table>
            
        <!--Create table-->
        <br><br>
        <img class="p_app" src="\es\images\contact-us-banner1.jpg" alt="">
        <div class="image-text">
        <main>
        <form action = "Contact.Contact.php" method = "post" onsubmit = "return checkPassword()" class="form">
                <label for="check-in"><b>First Name:</b></label>
                <input type="text" id="check-in" name="Fname" placeholder = "First Name" required>

                <label for="check-in"><b>Last Name:</b></label>
                <input type="text" id="check-in" name="Lname" placeholder = "Last Name" required><br><br>
            <div class="TTT">
                <label for="check-in"><b>Email: </b></label>
                <input type="email" id="email" name="Email" placeholder = "abc@gmail.com" pattern = "[0-a-z9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}" required><br><br>

                <label for="check-out"><b>Mobile No:</b></label>
                <input type="phone" id="check-in" name="Mobile" placeholder = "07XXXXXXXX" pattern = "[0-9]{10}" required><br><br>

                <label for="guests"><b>Inquries:</b></label>
                <textarea rows="5" cols="35" name ="Inquiries" placeholder = "Hi! Type your inquries here!" ></textarea><br><br>
            </div>
                <button class="TT" type="submit" name="submit">submit</button>
            </form>
        </main>
    </div>
 
         </form>
    
        </div>    
        <hr>
        <!-- footer -->
        <footer>
        <?php require "./footer.php" ?>
               
        </footer>

    </body>
</html>
