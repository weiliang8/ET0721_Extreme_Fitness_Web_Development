<?php  include 'secondNavbar.php';?> 
<?php 
  session_start(); 
  
 /* if($_SESSION['status']!="Active")
{
    header("location:login.php");
}


  if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	
  	unset($_SESSION['username']);
        session_destroy();
  	header("location: index.php");
        exit;
  }
  
  unset($_SESSION['logged_in']);  
      session_destroy(); */
?>
<!DOCTYPE html>
<html>
<head>
	<title>Registration system PHP and MySQL</title>
        <style>
            .centerAD{
                display:block;
                margin: auto;
            }
            
            .centerAD a{
                padding:6px;
                color:white;
                background-color:red;
            }
            
        </style>
	
</head>
<body>
    <button onclick="goBack()">Back</button>
<center>
    <div class="centerAD" style="border: 1">
        <div>
        <h2 style="margin:auto">Admin Access Control</h2>
        <br>
        <a href="\MiniProject\shopping\shop_list.php">Shop</a>
        <br>
        <br>
        <a href="\MiniProject\feedback\feedback_list.php">Feedback</a>
        <br>
        <br>
        <a href="\MiniProject\shopping\announcement_list.php">Announcement control</a>
        <br>
        <br>
        <a href="\MiniProject\user_management.php">User Control</a>
        </div>
    </div>
    </center>
    
    <br><br><br>
    
</body>
</html>

<script>
    function goBack(){
        window.history.back();
    }
    </script>
        <?php include 'footer.php'?>