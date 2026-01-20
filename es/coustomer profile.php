
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coustomer Profile</title>
    <link rel="stylesheet" href="\es\styless\profile.css">
    <script src="profile.js"></script> 
</head>
<meta charset="UTF-8">
    <title>Header</title>
    
    </nav>
<body class="body">
<?php require "./header.php" ?>
<?php require "./connection.php" ?>
<?php

        if(isset($_POST['Reset'])) {
         $UserID= $_POST['id'];

            $sql = "DELETE FROM useracc WHERE id=$UserID";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

      // Fetch form data
      $fname = $_POST["FirstName"];
      $lname = $_POST["LastName"];
      $country = $_POST["Country"];
      $email = $_POST["Email"];
      $phone = $_POST["PhoneNo"];
      $username = $_POST["username"];
      $password = $_POST["passwd"];
      

    // Prepare and bind SQL statement
    $sql = "INSERT INTO useracc (FirstName, LastName, Country, Email, PhoneNo ,username, Passwd) 
    VALUES ('$fname','$lname','$country', '$email','$phone','$username', '$password')";
   


   // Execute SQL statement
   if ($conn->query($sql) === TRUE) {
    echo "Data inserted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

?>

<div class = "container" style="display:flex">
<div class="help1">
    </div>
        <div class="first">
        <h3>
            Account Details:
        </h3>       
        <form action= "update_user.php" >            
                               <!-- <div class=""> -->
                                    <label class="form-label" >User Name</label>
                                    <input type="text" class="form-control"  name="username" placeholder="User Name"><br>
                                <!-- <div class="form-group"> -->
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control"name="password" placeholder="Passwd"><br>
                                <!-- </div> -->
                                <a href = "C:\xampp\htdocs\backend\change password.php">Change Password?</a>
                                <br>
                                <!-- <div class="form-group"> -->
                                    <label class="form-label">First name</label>
                                    <input type="text" class="form-control mb-1" name="FirstName"placeholder="First name"><br>
                                <!-- </div> -->
                                <!-- <div class="form-group"> -->
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="LastName" placeholder="Last Name"><br>
                                <!-- </div> -->
                                <!-- <div class="form-group"> -->
                                    <label class="form-label">E-mail</label>
                                    <input type="text" class="form-control mb-1" name="Email" placeholder="name@mail.com">
                                    <br>
                                <!-- </div> -->
                                <!-- <div class="form-group"> -->
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="PhoneNo" placeholder="07x xxxxxxx"><br>
                                <!-- </div> -->
                                <!-- <div class="form-group"> -->
                                    <label class="form-label" >Country</label>
                                    <select class="custom-select" name="Country">
                                        <option>Sri Lanka</option>
                                        <option>USA</option>
                                        <option>Canada</option>
                                        <option>UK</option>
                                        <option>Germany</option>
                                        <option>France</option>
                                    </select>
                                 
             <div class="button1">
            <!-- <button type="button" class="btn-primary">Confirm</button>&nbsp;-->
            <button type="submit" value="Submit" class="button3" onclick="openPopup()">Confirm</button> 
            <button type="reset" class="button3">Reset</button>
            <br><br>
            </div>
             
    </div>
    <div class="help">
    </div>
    <div class= "second">
    <label class="secondlabel" >User Name</label><br>
    <input type="text" class="form-control"  name="username" ><br>
    <h3>Enter your profile Pic</h3>
    <img src ="/es/images/profile.jpg" class = "img1"><br>
    <label class="secondlabel" >Add Your Bio</label><br>
    <input type="text"class="form-label" name="bio" placeholder = "Make your bio"><br><br>
    <button type="submit" value="Submit" class="button3" onclick="openPopup()">Update</button> 
    </div>
    
       
    <div class="popup" id="popup">
            <p><i>Your changes saved <br>SUCCESSFUL!</i></p>
             <button type="reset" value="reset" class="popup" onclick="closePopup()">Reset</button>
            </div>

         
        </div>      
    </div> 
</form>
<footer>
    
<?php require "./footer.php" ?>

    </footer>`
</body>
<script>

    function logout(){
        window.location.href = '../log out.php';
    }
</script>
</html>