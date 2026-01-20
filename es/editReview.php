<?php

    require_once "./database.php";

    $id = isset($_GET['id']) ? $_GET['id'] : "";

    $sql = "SELECT * FROM rating WHERE rating_id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['submit'])){
        $starRating = isset($_POST['rating']) ? $_POST['rating'] : 0;
        $comment = isset($_POST['comment']) ? $_POST['comment'] : "";
        
        $sql = "UPDATE rating SET star_rating = $starRating, comment = '$comment' WHERE rating_id='$id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("location: allReview.php");
        } else {
             die("Something went wrong. Please try again !");
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/index.css">
    <title>Home</title>
    <script>
        function rating(starRating){
            console.log(starRating)
            for (var i = 1; i <= starRating; i++) {
                var star = document.getElementById(i);   
                star.classList.add("checked");
            }
        }
    </script>
</head>
<body>
    <?php require "./header.php" ?>

    <div class="background">
        <div class="rating-form">
            <h4>Edit Review</h4>
            <form method="POST">
                <div class="star-rating">
                    <p>Star Rating :</p>
                    <span id="1" class="fa fa-star star" onclick="rating(1)"></span>
                    <span id="2" class="fa fa-star star" onclick="rating(2)"></span>
                    <span id="3" class="fa fa-star star" onclick="rating(3)"></span>
                    <span id="4" class="fa fa-star star" onclick="rating(4)"></span>
                    <span id="5" class="fa fa-star star" onclick="rating(5)"></span>
                    <input id="rating" name="rating" type="hidden" required>
                </div>
                <div class="star-rating">
                    <p>Comment :</p>
                    <textarea name="comment"><?php echo $row['comment'] ?></textarea>
                </div>
                <div class="submit-btn">
                    <button type="submit" name="submit">Submit</button>
                </div>
            </form>
        </div>
        
    </div>

    <?php require "./footer.php" ?>
    
</body>
</html>

<script>
    rating(<?php echo $row['star_rating'] ?>)
    function rating(starCount){
        for (var i = 1; i <= 5; i++) {
            var star = document.getElementById(i);
            if (i <= starCount) {
                star.classList.add("checked");
            } else {
                star.classList.remove("checked");
            }
        }
        document.getElementById("rating").value = starCount;
    }
</script>

