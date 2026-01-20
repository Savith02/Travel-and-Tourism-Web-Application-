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
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destination </title>
    <link rel="stylesheet" href="\es\styless\des.css">
  

</head>

<body>
<?php require "./header.php" ?>
    <table>

        <tr>

            <td colspan="2">
                <fieldset class="destination">
                    <h3>FEATURED DESTINATION</h3><br>
                    <h3>Europe</h3> <br>
                    <figure>
                        <img src="\es\images\p.jpeg" alt="Paris" class="click">

                        <img src="\es\images\v.webp" alt="Venice" class="click">

                        <img src="\es\images\l.jpg" alt="London" class="click">

                        <img src="\es\images\se.jpg" alt="switzerland" class="click">
                        <figcaption><span class="caption">Paris</span><span class="caption">Venice</span><span
                                class="caption">London</span><span class="caption">Switzerland</span></figcaption>
                    </figure>
                    <br><br>
                    <h3> Asia</h3>
                    <br>
                    <figure>
                        <img src="\es\images\i.jpeg" alt="India" class="click">

                        <img src="\es\images\m.jpeg" alt="maldives" class="click">

                        <img src="\es\images\singa.jpeg" alt="singapore" class="click">

                        <img src="\es\images\s.jpeg" alt="Sri lanka" class="clicksl">
                        <figcaption><span class="caption">India</span><span class="caption">Maldives</span><span
                                class="caption">Singapore</span><span class="captio">Sri lanka</span></figcaption>
                    </figure>

                    <br><br>
                    <h3> Middle East</h3>
                    <br>
                    <figure>
                        <img src="\es\images\Egy.jpg" alt="Egypt" class="click">

                        <img src="\es\images\Kua.jpg" alt="Kuwait" class="click">

                        <img src="\es\images\Geo.jpg" alt="Georgia" class="click">

                        <img src="\es\images\UAE.jpeg" alt="UAE" class="clicksl">
                        <figcaption><span class="caption">Egypt</span><span class="caption">Kuwait</span><span
                                class="caption">Georgia</span><span class="captio">UAE</span></figcaption>
                    </figure>
                </fieldset>
            </td>

            <td colspan="2">
                <fieldset>
                    <h3>FEATURED PACKAGES</h3>
                    <ol>
                        <li>European Summer Adventure</li>

                        <ul type="disc">
                            <li><b>Rome: </b>Explore the Colosseum, marvel at St. Peter's Square, and toss a coin into
                                the Trevi Fountain for good luck.</li>
                            <li><b>Paris:</b> Wander the Champs-Élysées, ascend the Eiffel Tower for breathtaking views,
                                and lose yourself in the magic of the Louvre Museum.</li>
                            <li><b>Santorini:</b>Relax on volcanic black sand beaches, cruise the Aegean Sea, and
                                witness breathtaking sunsets from whitewashed villages perched on cliffs.</li>
                            <figure>
                                <img src="\es\images\ESA.webp" alt="European Summer Adventure" class="logo">
                            </figure>
                        </ul>
                        <br>
                        <li>Island Hopping in Southeast Asia: Beaches, Jungles & Temples</li>
                        <ul type="disc">
                            <li><b>Bali Indonesia: </b>Immerse yourself in the vibrant culture, explore ancient temples
                                like Tanah Lot, and relax on world-famous beaches like Seminyak.</li>
                            <li><b>Langkawi, Malaysia: </b>Discover lush rainforests teeming with wildlife, unwind on
                                pristine beaches like Pantai Cenang, and experience the thrill of the Telaga Harbour
                                cable car.</li>
                            <li> <b>Phuket, Thailand:</b> Explore bustling markets brimming with local crafts, indulge
                                in delicious Thai cuisine, and discover hidden coves like Ao Yon Beach.</li>

                            <figure>
                                <img src="\es\images\IHSA.webp" alt="Island Hopping in Southeast Asia: Beaches, Jungles & Temples" class="logo">
                            </figure>
                        </ul>
                        <li>Unveiling the Enchantment of Asia</li>
                        <ul type="disc">
                            <li><b>Cultural Immersion:</b Witness the grandeur of Sigiriya Rock Fortress, a UNESCO World
                                    Heritage Site. Explore the sacred Temple of the Tooth in Kandy, a site of immense
                                    spiritual significance.<br> Immerse yourself in the vibrant cultural tapestry of
                                Galle
                                Fort, a historic Dutch colonial town.</li>
                            <li> <b>Scenic Wonders: </b>Hike amidst the lush greenery of the Knuckles Mountain Range,
                                adorned
                                with cascading waterfalls and breathtaking views. Relax on the pristine beaches of
                                Mirissa, <br>known for whale watching opportunities. Take a scenic train ride through
                                Sri Lanka's hill country, capturing panoramic vistas of tea plantations and mountains.
                            </li>
                            <figure>
                                <img src="\es\images\UTEA.jpg" alt="Unveiling the Enchantment of Asia" class="logo">
                            </figure>
                        </ul>
            </td>
        </Tr>
    </table>
    </fieldset>

    </td>

    </tr>

    </table>

    <hr>
    <footer>
    <?php require "./footer.php" ?>
    </footer>
</body>

</html>