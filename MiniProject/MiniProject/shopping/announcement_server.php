<?php

$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');
$table = "announcement";
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
// initialize variables
$msg = "";
$id = 0;
$update = false;
$error_announcement = "";

if (isset($_POST['save'])) {
    if ($_POST['amsg']!="") {
        $error_announcement = "";
        $msg = $_POST['amsg'];
        $sql = "INSERT INTO $table (msg) VALUES ('$msg')";
        if (mysqli_query($db, $sql)) {
            $_SESSION['message'] = " New Announcement Added";
        } else {
            $_SESSION['message'] = "Announcement Add Failed!";
        }
    } else {
        $error_announcement = "Announcement cannot be empty";
    }
}
if (isset($_POST['update'])) {
    if ($_POST['amsg']!="") {
        $msg = $_POST['amsg'];
        $id = $_POST['id'];
        $error_announcement = "";
        $sql = "UPDATE $table SET msg='$msg' WHERE id=$id";
        if (mysqli_query($db, $sql)) {
            $_SESSION['message'] = "Announcement ($id) Updated";
        } else {
            $_SESSION['message'] = "Announcement ($id) Update Failed!";
        }
    } else {
        $error_announcement = "Announcement cannot be empty";
    }
}
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $sql = "DELETE FROM $table WHERE id=$id";
    if (mysqli_query($db, $sql)) {
        $_SESSION['message'] = "Announcement ($id) Deleted";
    } else {
        $_SESSION['message'] = "Announcement ($id) Delete Failed!";
    }
    header('location: announcement_list.php');
}
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $record = mysqli_query($db, "SELECT msg FROM $table WHERE id=$id");
    if (mysqli_num_rows($record) == 1) {
        $n = mysqli_fetch_array($record);
        $msg = $n['msg'];
    }
}