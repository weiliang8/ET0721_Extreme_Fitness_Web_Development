<?php  include 'secondNavbar.php';?> 
<iframe src="announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
<?php
    $msg = "";
    //if upload button is pressed
    if(isset($_POST['upload'])){
        
        //the path to store the uploaded image
        $target = "images/".basename($_FILES['project_image']['name']);
        
        //connect to the database
        $db = mysqli_connect("localhost", "<REPLACE_USERNAME>", "<REPLACE_PASSWORD>", "project");
        
        //Get all the submitted data from the form
        $image = $_FILES['project_image']['name'];
        $text = $_POST['text'];
        
        $sql = "INSERT INTO images (project_image, project_text) VALUES ('$image', '$text')";
        mysqli_query($db, $sql);//stores the submitted data into the database table: images
        if(move_uploaded_file($_FILES['project_image']['tmp_name'], $target)){
            $msg = "Image uploaded successfully";
        }else{
            $msg = "There was a problem uploading image";
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Image Upload</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>
    <body>
        <br><br>
        <h1 style="text-align: center">Public Blog</h1>
        <div id="content">
            <?php
                $db = mysqli_connect("localhost", "<REPLACE_USERNAME>", "<REPLACE_PASSWORD>", "project");
                $sql = "SELECT * FROM images";
                $result = mysqli_query($db, $sql);
                while($row = mysqli_fetch_array($result)){
                    echo "<div id='img_div'>";
                        echo "<img src='images/".$row['project_image']."' >";
                        echo "<p>".$row['project_text']."</p>";
                    echo "</div><br>";
                }
            ?>
            <br>
            <form method="post" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="size" value="1000000">
                <div>
                    <input type="file" name="project_image">
                </div>
                <div>
                    <textarea name="text" cols="92" rows="4" placeholder="Share about your experience with us"></textarea>
                </div>
                <div>
                    <input class="btn" type="submit" name="upload" value="Upload Image">
                </div>
            </form>
        </div>
        <br><br><br><br>
    </body>
</html>

<?php include 'footer.php'?>