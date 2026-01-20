<?php

    require_once "./database.php";

    $sql = "SELECT * FROM rating";
    $result = mysqli_query($conn,$sql);


    if(isset($_POST['delete'])){
        // print_r($_POST);
        // die();
        $id = $_POST['id'];
        $sql1 = "DELETE FROM rating WHERE rating_id = $id";
        $result1 = mysqli_query($conn,$sql1);

        if($result1){
            header("location: allReview.php");
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/allReview.css">
    <title>Home</title>
    <script>
        function rating(starRating, id){
            console.log(starRating)
            for (var i = 1; i <= starRating; i++) {
                var star = document.getElementById(id+"-"+i);   
                star.classList.add("checked");
            }
        }
    </script>
</head>
<body>
    <?php require "./header.php" ?>

    <div class="background">
        <h1>My Reviews  <span class="add-review"><a href="./index.php">+ Add Review</a></span></h1>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <div class="review-box">
                    <div class="star-rating">
                        <p>Star Rating :</p>
                        <span id="<?php echo $row['rating_id'] ?>-1" class="fa fa-star star"></span>
                        <span id="<?php echo $row['rating_id'] ?>-2" class="fa fa-star star"></span>
                        <span id="<?php echo $row['rating_id'] ?>-3" class="fa fa-star star"></span>
                        <span id="<?php echo $row['rating_id'] ?>-4" class="fa fa-star star"></span>
                        <span id="<?php echo $row['rating_id'] ?>-5" class="fa fa-star star"></span>

                        <script>
                            rating(<?php echo $row['star_rating'] ?>, <?php echo $row['rating_id'] ?>);                            
                        </script>

                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $row['rating_id'] ?>">
                            <a href="./editReview.php?id=<?php echo $row['rating_id'] ?>"><button type="button" name="edit">Edit</button></a>
                            <button type="submit" class="delete" name="delete" style="background-color: red;">Delete</button>
                        </form>
                            
                        <input id="rating" name="rating" type="hidden" required>
                    </div>
                    <div class="star-rating" style="margin-top:0">
                        <p>Comment :</p>
                        <textarea name="comment" readonly><?php echo $row['comment'] ?></textarea>
                    </div>
            </div>

        <?php } ?>

    </div>

    <?php require "./footer.php" ?>
    
</body>
</html>
