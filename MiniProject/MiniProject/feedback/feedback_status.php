<?php  include 'secondNavbar.php';?> 
<?php 
  session_start(); 
?>
<!DOCTYPE html>
<html>
<head>
	<title>Feedback submission</title>
	<link rel="stylesheet" type="text/css" href="feedback_style.css">
        <meta http-equiv="refresh" content="5; URL=feedback.php">
</head>
<body>

<div class="header">
	<h2>Feedback submitted Page</h2>
</div>
<div class="content">
  	<!-- notification message -->
  	<?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
      	<h3>
          <?php 
          	echo $_SESSION['success']; 
          	unset($_SESSION['success']);
          ?>
      	</h3>
      </div>
        Thank you for your feedback!
        <div style="font-size: small;margin-top: 5px">You will be directed to home page in 5 seconds</div>
        <a href="feedback.php" style="text-decoration:underline; color:black;font-size: small;">Click here to skip</a>
  	<?php endif ?>
</div>	
    <br><br><br><br>
</body>
</html>
<?php include 'footer.php'?>