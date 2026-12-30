<?php  include 'secondNavbar.php';?> 
<iframe src="announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
<?php include('feedback_server.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Feedback</title>
  <link rel="stylesheet" type="text/css" href="feedback_style.css">
</head>
<body>
  <div class="header" >
  	<h2>Feedback</h2>
  </div>
	
  <form method="post" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
  	<div class="input-group">
  	  <label>Name:</label>
          <input type="text" name="name2" value="<?php echo $name2; ?>" maxlength="50">
           <span style="color:red"><?php echo"<br/>$errorname2"?></span>
  	</div>
  	<div class="input-group">
  	  <label>Email:</label>
  	  <input type="email" name="email" value="<?php echo $email; ?>" maxlength="50">
           <span style="color:red"><?php echo"<br/>$error_fbemail"?></span>
  	</div>
  	<div class="input-group">
  	  <label>Message:</label>
          <textarea name="message" rows="5" maxlength="100"><?php echo $msg?></textarea>
           <span style="color:red"><?php echo"<br/>$error_fbmsg"?></span>
  	</div>
      <input type="checkbox" name="checkupdate" <?php if(isset($_POST['checkupdate']))echo'checked' ?> >By ticking this you allows you to follow up with the email you provided<br/>
       <span style="color:red"><?php echo"$error_fbfollow<br/>"?></span>
            <input type="checkbox" name="checktnc" <?php if(isset($_POST['checktnc']))echo'checked' ?>>By ticking this, you agree to our terms and conditions
  	 <span style="color:red"><?php echo"<br/>$error_fbtnc"?></span>
            <div class="input-group">
  	  <button type="submit" class="btn" name="submitform">Submit</button>
  	</div>
  </form>
    <br><br><br><br>
</body>
</html>

<?php include 'footer.php'?>