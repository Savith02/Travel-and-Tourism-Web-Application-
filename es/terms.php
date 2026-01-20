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
        <title>Terms and Conditions</title>
        <link rel="stylesheet" href="\es\styless\terms.css">

        <?php include 'header.php';?>
        
        <img src="\es\images\Hd bar11.jpg" alt="Travel" class="image">
    </head> 

    <body>
        
        <main>
            <br>
            <h1>Terms & Conditions</h1>

<!--create table-->
          

            <table border="0">
                <tr>
                    <th>Term of use</th>
                    <th>Global availability</th>
                </tr>

                <tr>
                    <td>
                        Welcome to Travel Holidays, your online portal to World's wonders. You accept that you have read, comprehended, and agree to abide by the following terms and conditions by accessing or using this website. As you navigate our virtual environment, you agree to be bound by these terms and by all applicable laws and regulations that apply to our platform. Exploring our website grants you access to a world of information, inspiration, and adventure. Whether you're seeking travel tips, cultural insights, or planning your next escapade, we're here to guide you on your quest for discovery.<br><br>
                        We are dedicated to offering accurate and current information as stewards of World's tourism story in order to improve your experience. But before committing to anything, we urge users to independently confirm any information regarding travel plans, lodging, or nearby attractions.<br><br>
                        Although we work hard to ensure that our website is constantly accessible, we are unable to promise that it will always be error-free. You understand that there may occasionally be technical difficulties or downtime with our platform, and that you assume all liability for any loss or inconvenience resulting from such events. We place a high priority on your security and privacy. To learn how we gather, utilize, and safeguard your personal information when you visit our website, please read our Privacy Policy.
                    </td>
                    <td>
                        The official website for global travel and tourism is a vital resource for adventurers seeking to explore the world's wonders.The official website for global travel and tourism is a vital resource for adventurers seeking to explore the world's wonders. With its extensive information and easy-to-use layout, it serves all types of travelers, from adventurous adventurers to relaxed tourists. It is a one-stop shop for travel planning, providing information on cultural attractions, lodging choices, transit systems, and safety advice.<br><br>
                        The journey from dream to reality isn't always smooth.  Even with the best of intentions, plans can be derailed by problems such as political unrest, natural disasters, or pandemics. Gaining an understanding of visa procedures and requirements particularly for foreign travel can be difficult as well. Therefore, even while the website encourages discovery, it emphasizes the value of being prepared, flexible, and cautious when traveling abroad.
                        
                    </td>
                </tr>
                <tr>
                    <th>
                        <td></td>
                    </th>
                </tr>
                
                <tr><br>
                    <th>Confidential Information</th>
                    <th>General</th>
                </tr>

                <tr>
                    <td>
                        Welcome to Travel Holidays, your online portal to World's wonders. You accept that you have read, comprehended, and agree to abide by the following terms and conditions by accessing or using this website. As you navigate our virtual environment, you agree to be bound by these terms and by all applicable laws and regulations that apply to our platform. Exploring our website grants you access to a world of information, inspiration, and adventure. Whether you're seeking travel tips, cultural insights, or planning your next escapade, we're here to guide you on your quest for discovery.
                    </td>
                    <td>
                        Explore our comprehensive destination guides, where you'll discover hidden gems, iconic landmarks, and insider tips to help you get the most out of your travels. Whether your interests lie in the quiet countryside or the energetic streets of big cities, our guides offer in-depth explanations to pique the interest of any tourist. Take advantage of our carefully chosen range of tours and activities, designed to fully immerse you in the natural beauty, history, and culture of each location. Take a culinary class with expert local chefs, go on a guided hike through gorgeous mountain paths, or take a sunset boat along immaculate coasts.<br><br>
                        There is something for every kind of traveler, from adrenaline-pumping experiences to gastronomic explorations. We are committed to offering genuine experiences and assisting local communities, so you can go with intention and make lifelong memories in the process. Come along with us as we satiate your wanderlust and lead you on an exploration voyage.
                    </td>
                </tr>
            </table>
        </main>

       
    </body>

     <!--create footer-->
    <footer>
    <?php include 'footer.php';?>
        
    </footer>

</html>
