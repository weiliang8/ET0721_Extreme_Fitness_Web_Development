<?php

session_start();
$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');
$table = "shop";
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
// initialize variables
$name = "";
$errorname = "";
$code = "";
$errorcode = "";
$price = 0.00;
$errorprice = "";
$id = 0;
$update = false;
$status = $statusMsg = '';
$errorfile = "";
$errorstatus = false;

if (isset($_POST['save'])) {
    if ($_POST['name'] != "") {
        $name = $_POST['name'];
        $errorname = "";
    } else {
        $errorname = "Please fill in name";
    }

    if ($_POST['code'] != "") {
        $code = $_POST['code'];
        $errorcode = "";
        $code_check_query = "SELECT * FROM $table WHERE code='$code' LIMIT 1";
        $result = mysqli_query($db, $code_check_query);
        $coderesult = mysqli_fetch_assoc($result);
        if ($coderesult) { // if code exists
            if ($coderesult['code'] === $code) {
                $errorcode = "Product code already existed";
            }
        }
    } else {
        $errorcode = "Please fill in code";
    }
    if ((is_numeric($_POST['price'])) && ($_POST['price'] != "")) {
        $price = $_POST['price'];
        $errorprice = "";
    } else {
        $errorprice = "Please fill in vaild price";
    }
    // Get file info 
    if (isset($_FILES['image'])) {
        $fileName = basename($_FILES["image"]["name"]);
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);

        // Allow certain file formats 
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($fileType, $allowTypes)) {
            $image = $_FILES['image']['tmp_name'];
            $imgContent = addslashes(file_get_contents($image));
            $errorfile = "";
        } else {
            $errorfile = "Please upload file in JPG, JPEG or PNG format";
        }
    }


    if (($errorname == "") && ($errorcode == "") && ($errorprice == "") && ($errorfile == "")) {
        $errorstatus = false;
        $sql = "INSERT INTO $table (name, code, price, image) VALUES ('$name', '$code', '$price','$imgContent')";
        if (mysqli_query($db, $sql)) {
            $_SESSION['message'] = "Product ($name) Saved";
        } else {
            $_SESSION['message'] = "Product ($name) Save Failed!";
        }
    } else {
        $errorstatus = true;
    }
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    if ($_POST['name'] != "") {
        $name = $_POST['name'];
        $errorname = "";
    } else {
        $errorname = "Please fill in name";
    }

    if ($_POST['code'] != "") {
        $code = $_POST['code'];
        $errorcode = "";
        $code_check_query = "SELECT * FROM $table WHERE code='$code' and id!=$id LIMIT 1";
        $result = mysqli_query($db, $code_check_query);
        $coderesult = mysqli_fetch_assoc($result);
        if ($coderesult) { // if code exists
            if ($coderesult['code'] === $code) {
                $errorcode = "Product code already existed";
            }
        }
    } else {
        $errorcode = "Please fill in code";
    }
    if ((is_numeric($_POST['price'])) && ($_POST['price'] != "")) {
        $price = $_POST['price'];
        $errorprice = "";
    } else {
        $errorprice = "Please fill in vaild price";
    }
    

    // Get file info 
    if (isset($_FILES['image'])) {
        $fileName = basename($_FILES["image"]["name"]);
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);

        // Allow certain file formats 
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($fileType, $allowTypes)) {
            $image = $_FILES['image']['tmp_name'];
            $imgContent = addslashes(file_get_contents($image));
            //Errormsg
        } else {
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.';
        }
    } else {
        $statusMsg = 'not set';
        $imageupdated = FALSE;
    }
    if (($errorname == "") && ($errorcode == "") && ($errorprice == "") && ($errorfile == "") && (isset($imgContent))) {
        $errorstatus = false;
        $sql = "UPDATE $table SET name='$name', code='$code', price='$price',image='$imgContent' WHERE id=$id";
        if (mysqli_query($db, $sql)) {
            $_SESSION['message'] = "Product ($name) Updated";
        } else {
            $_SESSION['message'] = "Product ($name) Update Failed!";
        }
    } else if (($errorname == "") && ($errorcode == "") && ($errorprice == "") && ($errorfile == "") && (!(isset($imgContent)))) {
        $errorstatus = false;
        $sql = "UPDATE $table SET name='$name', code='$code', price='$price' WHERE id=$id";
        if (mysqli_query($db, $sql)) {
            $_SESSION['message'] = "Product ($name) Updated";
        } else {
            $_SESSION['message'] = "Product ($name) Update Failed!";
        }
    } else {
        $update = true;
        $errorstatus = true;
    }
}
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $sql2 = "SELECT name FROM $table WHERE id=$id LIMIT 1";
    $result = mysqli_query($db, $sql2);
    while ($row = mysqli_fetch_assoc($result)) {
        $storename = $row['name'];
    }
    $sql = "DELETE FROM $table WHERE id=$id";
    if (mysqli_query($db, $sql)) {
        $_SESSION['message'] = "Product (" . $storename . ") Deleted";
    } else {
        $_SESSION['message'] = "Product (" . $storename . ") Delete Failed!";
    }
    header('location: shop_list.php');
}
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $record = mysqli_query($db, "SELECT name, code, price FROM $table WHERE id=$id");
    if (mysqli_num_rows($record) == 1) {
        $n = mysqli_fetch_array($record);
        $name = $n['name'];
        $code = $n['code'];
        $price = $n['price'];
    }
}