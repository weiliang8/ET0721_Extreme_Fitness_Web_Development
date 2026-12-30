<!DOCTYPE html>
<?php  include 'secondNavbar.php';?> 

<?php include 'shop_list_server.php'; ?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Shop list</title>
        <link rel="stylesheet" type="text/css" href="list_style.css">
    </head>
    <body>
        <br><br>
        <h2 style="text-align: center">Shop Items List</h2>
        <?php if (isset($_SESSION['message'])): ?>
            <div class="msg">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif ?>
        <?php $results = mysqli_query($db, "SELECT * FROM $table");?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Price($)</th>
                    <th>Image</th>
                    <th colspan="2"></th>
                    
                </tr>
            </thead>
            
            <?php $i=0;
            while ($row = mysqli_fetch_assoc($results)) {$i++;?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['code']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><img src="data:image/jpg;charset=utf8;base64,<?php echo base64_encode($row['image']); ?>" /> </td>
                    <td>
                        <a href="shop_list.php?edit=<?php echo $row['id']; ?>" class="edit_btn" >Edit</a>
                    </td>
                    <td>
                        <a href="shop_list_server.php?del=<?php echo $row['id']; ?>" class="del_btn">Delete</a>
                    </td>
                </tr>
                <?php?>
            <?php } if ($i==0)$_SESSION['message']="No item found"; ?>
                
        </table>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="input-group">
                <label>Name:</label>
                <input type="text" name="name" maxlength="20" value="<?php if ((isset($_GET['edit']))||($errorstatus))echo $name; ?>">
                <span style="color:red"><?php echo"<br/>$errorname"?></span>
            </div>
            <div class="input-group">
                <label>Code:</label>
                <input type="text" name="code" maxlength="10" value="<?php if ((isset($_GET['edit'])||($errorstatus)))echo $code; ?>">
                <span style="color:red"><?php echo"<br/>$errorcode"?></span>
            </div>
            <div class="input-group">
                <label>Price($):</label>
                <input type="number" name="price" step="0.01" value="<?php if ((isset($_GET['edit']))||($errorstatus))echo $price; ?>">
                <span style="color:red"><?php echo"<br/>$errorprice"?></span>
            </div>
            <label style="padding-left:5px">Image:</label><br/>
            <input style="margin-top:5px"type="file" name="image">
            <span style="color:red"><?php echo"<br/>$errorfile"?></span>
            <div class="input-group">
                <?php if ($update == true): ?>
                    <button class="btn" type="submit" name="update">Update</button>
                <?php else: ?>
                    <button class="btn" type="submit" name="save" >Save</button>
                <?php endif ?>
            </div>
        </form>
        <br><br><br><br>
    </body>
</html>
<?php include 'footer.php'?>