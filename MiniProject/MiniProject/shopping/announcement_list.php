<!DOCTYPE html>
<?php  include 'secondNavbar.php';?> 

<?php include 'announcement_server.php'; ?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Announcement Setting</title>
        <link rel="stylesheet" type="text/css" href="list_style.css">
    </head>
    <body>
        <br><br>
        <h2 style="text-align: center">Announcement Setting</h2>
        
        <?php 
        $results2 = mysqli_query($db, "SELECT * FROM $table");
        if (($row2 = mysqli_fetch_assoc($results2))==0)$_SESSION['message']="No announcement set";
        if (isset($_SESSION['message'])): ?>
            <div class="msg">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif ?>
        <?php $results = mysqli_query($db, "SELECT * FROM $table"); ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Announcement</th>
                    <th colspan="2"></th>

                </tr>
            </thead>
            <?php while ($row = mysqli_fetch_assoc($results)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['msg']; ?></td>
                    <td>
                        <a href="announcement_list.php?edit=<?php echo $row['id']; ?>" class="edit_btn" >Edit</a>
                    </td>
                    <td>
                        <a href="announcement_server.php?del=<?php echo $row['id']; ?>" class="del_btn">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="input-group">
                <label>Announcement:</label>
                <input type="text" name="amsg" maxlength="100" value="<?php if (isset($_GET['edit']))echo $msg; ?>">
                <br/><span style="color: red"><?php echo $error_announcement?></span>
            </div>
            <div class="input-group">
                <?php if ($update == true): ?>
                    <button class="btn" type="submit" name="update">Update</button>
                <?php else: ?>
                    <button class="btn" type="submit" name="save" >Save</button>
                <?php endif ?>
            </div>
        </form>
    </body>
</html>
<?php include 'footer.php'?>