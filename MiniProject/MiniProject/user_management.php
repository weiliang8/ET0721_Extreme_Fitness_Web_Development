<?php  include 'secondNavbar.php';?> 
<?php  include('server.php'); 


if (isset($_GET['edit'])) {
		$id = $_GET['edit'];
		$update = true;
		$record = mysqli_query($db, "SELECT * FROM users WHERE id=$id");

		if ($record->num_rows == 1 ) {
			$n = mysqli_fetch_array($record);
			$username = $n['username'];
			$email = $n['email'];
                        $password = $n['password'];
			$ut = $n['user_type'];
		}
	}


?>

<!DOCTYPE html>
<html>
<head>
	<title>CRUD: CReate, Update, Delete PHP MySQL</title>
        <link rel="stylesheet" type="text/css" href="shopping/list_style.css">
</head>


<body style="font-family: arial">
    <?php $results = mysqli_query($db, "SELECT * FROM users"); ?>
    <table border="1">
	<thead>
		<tr>
			<th>Name</th>
			<th>email</th>
                        <th>user type</th>
			<th colspan="2">Action</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
		<tr>
            <td><?php echo $row['username'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['user_type'] ?></td>
           
            
			<td>
			<a href="server.php?del=<?php echo $row['id']; ?>" class="del_btn">Delete</a>
			</td>
        </tr>
	<?php } ?>
</table>
    <br>
    <br>
    
    
    
    <h2 style="text-align: center">Add User</h2>
	<form method="post" action="register.php">
  	<?php include('errors.php'); ?>
  	<div class="input-group">
            <input type="hidden" name="id" value="">
  	  <label>Username</label>
  	  <input type="text" name="username" value="">
  	</div>
  	<div class="input-group">
  	  <label>Email</label>
  	  <input type="email" name="email" value="">
  	</div>
  	<div class="input-group">
  	  <label>Password</label>
  	  <input type="password" name="password_1">
  	</div>
  	<div class="input-group">
  	  <label>Confirm password</label>
  	  <input type="password" name="password_2">
  	</div>
        <div class="input-group">
			<label>User type</label>
			<select name="user_type" id="user_type" >
				<option value=""></option>
				<option value="admin">Admin</option>
				<option value="user">User</option>
			</select>
		</div>
  	<div class="input-group">
            <button type="submit" class="btn" name="Admin_reg_user">Register</button>
            
  	</div>
  	<p>
  		Already a member? <a href="login.php">Sign in</a>
  	</p>
  </form>
</body>
</html>

<?php  include 'footer.php';?> 