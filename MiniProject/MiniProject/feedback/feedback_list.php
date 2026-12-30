<!DOCTYPE html>
<?php  include 'secondNavbar.php';?> 
<?php include 'feedback_server.php'; ?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Feedback List</title>
        <link rel="stylesheet" type="text/css" href="feedback_list_style">
    </head>
    <body>
        <br><br>
        <h2 style="text-align: center">Feedback List</h2>
         <?php $results = mysqli_query($db, "SELECT * FROM $table");
         $results2 = mysqli_query($db, "SELECT * FROM $table");
        if (($row2 = mysqli_fetch_assoc($results2))==0)$_SESSION['message']="No feedback received";
         if (isset($_SESSION['message'])): ?>
            <div class="msg">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif ?>
       
        <table>
            <thead>
                <tr>
                </tr>
            <?php while ($row = mysqli_fetch_assoc($results)) { ?>
            <tr style="border:none">
                    <td><?php echo "ID: " . $row['id'] . " Name: " . $row['name']; ?></td>
                    <td><?php echo "Email: <a href='mailto:".$row['email']."\'>".$row['email']."</a>"; ?></td>
                    <td><a href="feedback_server.php?del=<?php echo $row['id']; ?>" class="del_btn">Delete</a></td>
                </tr>
                <tr>
                    <td colspan="3"><?php echo "Message: " . $row['message']; ?></td>
                <tr>
                <tr>
            </td></tr>
    </tr>
<?php } ?>
</table>
        <br><br><br>
</body>
</html>
<?php include 'footer.php'?>