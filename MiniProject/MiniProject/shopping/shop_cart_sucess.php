<?php  include 'secondNavbar.php';?> 

<?php 
  session_start(); 
?>
<!DOCTYPE html>
<html>
<head>
	<title>Feedback submission</title>
        <link rel="stylesheet" type="text/css" href="shop_cart_success_style.css">
        <meta http-equiv="refresh" content="10; URL=shop.php">
</head>
<body>

<div class="header">
	<h2>Shop confirmation page</h2>
</div>
<div class="content">
  	<!-- notification message -->
      <div class="error success" >
      	<h3>
          	Your Payment is successful
          	<?php unset($_SESSION["cart_item"])?>
      	</h3>
      </div>
        Thank you for shopping with us!<br/>
        We will prepare your shipment soon.
        <div style="font-size: small;margin-top: 5px">You will be directed to shop page in 10 seconds</div>
         <a href="shop.php" style="text-decoration:underline; color:black;font-size: small;">Click here to skip</a>
</div>	<br><br>
</body>
</html>
<?php include 'footer.php'?>