<?php

session_start();

// initializing variables
$name2 = "";
$email = "";
$msg = "";
$checkbox_update = "";
$checkbox_tnc = "";
$errorname2 = "";
$error_fbemail = "";
$error_fbmsg = "";
$error_fbtnc = "";
$error_fbfollow="";
$table = "feedback";


// connect to the database
$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');

if (isset($_POST['submitform'])) {

    $name2 = mysqli_real_escape_string($db, $_POST['name2']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $msg = mysqli_real_escape_string($db, $_POST['message']);

    if (isset($_POST['checkupdate'])) {
        $checkbox_update = "checked";
    } else {
        $checkbox_update = "";
    }
    if (isset($_POST['checktnc'])) {
        $checkbox_tnc = "checked";
    } else {
        $checkbox_tnc = "";
    }

    if (empty($name2)) {
        $errorname2 = "Name is required";
    } else {
        $errorname2="";
    }
    
    if (empty($email)) {
        $error_fbemail = "Email is required";
    } else {
        $error_fbemail = "";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_fbemail = "Invalid email format";
        }
    }
    
    if (empty($msg)) {
        $error_fbmsg = "Message is required";
    }else{
        $error_fbmsg = "";
        if (strlen($msg)<20) {
            $error_fbmsg ="Message content cannot be less than 10 letters";
        }
    }
    
    if ($checkbox_tnc == "") {
        $error_fbtnc =  "Please agree to our Terms and Condition";
    }else{
        $error_fbtnc = "";
    }
    if ($checkbox_update == "") {
        $error_fbfollow = "Please agree receive follow-up from us";
    }else{
        $error_fbfollow = "";
    }


   
    if (($errorname2 == "") && ($error_fbemail == "") && ($error_fbmsg == "") && ($error_fbtnc == "") &&($error_fbfollow=="")) {
        $query = "INSERT INTO feedback (name, email, message) 
  			  VALUES('$name2', '$email', '$msg')";
        mysqli_query($db, $query);
        $_SESSION['name'] = $name;
        $_SESSION['success'] = "You submitted your feedback successfully";
        header('location: feedback_status.php');
    }
}
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $sql = "DELETE FROM $table WHERE id=$id";
    if (mysqli_query($db, $sql)) {
        $_SESSION['message'] = "Feedback ($id) Deleted";
    } else {
        $_SESSION['message'] = "Feedback ($id) Delete Failed!";
    }
    header('location: feedback_list.php');
}
?>