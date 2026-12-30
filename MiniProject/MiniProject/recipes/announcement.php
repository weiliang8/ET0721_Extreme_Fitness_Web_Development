<!DOCTYPE html>
<?php include 'announcement_server.php'; ?>
<html>
    <head>
        <title>Announcement</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body style= "background-color: #636363">
         <?php $results = mysqli_query($db, "SELECT * FROM $table");
         $announcement = "|".str_repeat("&nbsp;", 10);
          while ($row = mysqli_fetch_assoc($results)) 
                    $announcement .= $row['msg'] . str_repeat("&nbsp;", 10)."|".str_repeat("&nbsp;", 10); ?>
        <marquee direction="left"><?php echo $announcement ?></marquee>
    </body>
</html>
