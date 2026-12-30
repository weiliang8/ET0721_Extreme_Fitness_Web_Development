<?php
session_start();

// initializing variables
$username = "";
$email    = "";
$password = "";
$id = 0;
$update = false;
$errors = array(); 

// connect to the database
$db = mysqli_connect('localhost', '<REPLACE_USERNAME>', '<REPLACE_PASSWORD>', 'project');




//Admin Add User
// REGISTER USER
if (isset($_POST['Admin_reg_user'])) {
  // receive all input values from the form
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $email = mysqli_real_escape_string($db, $_POST['email']);
  $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
  $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

  // form validation: ensure that the form is correctly filled ...
  // by adding (array_push()) corresponding error unto $errors array
  if (empty($username)) { array_push($errors, "Username is required"); }
  if (empty($email)) { array_push($errors, "Email is required"); }
  if (empty($password_1)) { array_push($errors, "Password is required"); }
  if ($password_1 != $password_2) {
	array_push($errors, "The two passwords do not match");
  }

  // first check the database to make sure 
  // a user does not already exist with the same username and/or email
  $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email' LIMIT 1";
  $result = mysqli_query($db, $user_check_query);
  $user = mysqli_fetch_assoc($result);
  
  if ($user) { // if user exists
    if ($user['username'] === $username) {
      array_push($errors, "Username already exists");
    }

    if ($user['email'] === $email) {
      array_push($errors, "email already exists");
      echo"EXISTS";
    }
  }

  // Finally, register user if there are no errors in the form
  if (count($errors) == 0) {
  	$password = $password_1;//encrypt the password before saving in the database
        
        if (isset($_POST['user_type'])) {
			$user_type = $_POST['user_type'];
			
                        $query = "INSERT INTO users (username, email, password, user_type) 
                                            VALUES('$username', '$email', '$password', '$user_type')";
                          mysqli_query($db, $query);
                          $_SESSION['username'] = $username;
                          $_SESSION['success'] = "User Added";
                          header('location: user_management.php');
		}else{
			$query = "INSERT INTO users (username, email, password, user_type) 
					  VALUES('$username', '$email', '$password', 'user')";
			mysqli_query($db, $query);

			$_SESSION['user'] = $username;
			$_SESSION['success']  = "User Added";
			header('location: user_management.php');				
		}
        

  	/*$query = "INSERT INTO users (username, email, password, user_type) 
  			  VALUES('$username', '$email', '$password', '$user_type')";
  	mysqli_query($db, $query);
  	$_SESSION['username'] = $username;
  	$_SESSION['success'] = "You are now logged in";
  	header('location: index.php');*/
  }
}










// REGISTER USER
if (isset($_POST['reg_user'])) {
  // receive all input values from the form
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $email = mysqli_real_escape_string($db, $_POST['email']);
  $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
  $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

  // form validation: ensure that the form is correctly filled ...
  // by adding (array_push()) corresponding error unto $errors array
  if (empty($username)) { array_push($errors, "Username is required"); }
  if (empty($email)) { array_push($errors, "Email is required"); }
  if (empty($password_1)) { array_push($errors, "Password is required"); }
  if ($password_1 != $password_2) {
	array_push($errors, "The two passwords do not match");
  }

  // first check the database to make sure 
  // a user does not already exist with the same username and/or email
  $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email' LIMIT 1";
  $result = mysqli_query($db, $user_check_query);
  $user = mysqli_fetch_assoc($result);
  
  if ($user) { // if user exists
    if ($user['username'] === $username) {
      array_push($errors, "Username already exists");
    }

    if ($user['email'] === $email) {
      array_push($errors, "email already exists");
      echo"EXISTS";
    }
  }

  // Finally, register user if there are no errors in the form
  if (count($errors) == 0) {
  	$password = $password_1;//encrypt the password before saving in the database
        
        if (isset($_POST['user_type'])) {
			$user_type = $_POST['user_type'];
			
                        $query = "INSERT INTO users (username, email, password, user_type) 
                                            VALUES('$username', '$email', '$password', '$user_type')";
                          mysqli_query($db, $query);
                          $_SESSION['username'] = $username;
                          $_SESSION['success'] = "You are now logged in";
                          header('location: login.php');
		}else{
			$query = "INSERT INTO users (username, email, password, user_type) 
					  VALUES('$username', '$email', '$password', 'user')";
			mysqli_query($db, $query);

			$_SESSION['user'] = $username;
			$_SESSION['success']  = "You are now logged in";
			header('location: login.php');				
		}
        

  	/*$query = "INSERT INTO users (username, email, password, user_type) 
  			  VALUES('$username', '$email', '$password', '$user_type')";
  	mysqli_query($db, $query);
  	$_SESSION['username'] = $username;
  	$_SESSION['success'] = "You are now logged in";
  	header('location: index.php');*/
  }
}






// LOGIN USER
if (isset($_POST['login_user'])) {
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $password = mysqli_real_escape_string($db, $_POST['password']);

  if (empty($username)) {
  	array_push($errors, "Username is required");
  }
  if (empty($password)) {
  	array_push($errors, "Password is required");
  }

  if (count($errors) == 0) {
  	$password = $password;
  	$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  	$results = mysqli_query($db, $query);
  	if (mysqli_num_rows($results) == 1) {
            
            $logged_in_user = mysqli_fetch_assoc($results);
            if($logged_in_user['user_type'] == 'admin'){
                $_SESSION['username'] = $username;
                $_SESSION['status']="Active";
                $_SESSION['success'] = "ADMIN";
                $_SERVER['user_type'] = "admin";
                header('location: admin_ONLY_Page.php');
            } else{
                $_SESSION['username'] = $username;
                $_SESSION['status']="Active";
                $_SESSION['success'] = "You are now logged in as User";
                $_SERVER['user_type'] = "user";
                header('location: admin_ONLY_Page.php');
            }
            
  	  
  	}else {
  		array_push($errors, "Wrong username/password combination");
  	}
  }
}




if (isset($_POST['update'])) {
	$username = $_POST['username'];
	$email = $_POST['email'];
        $password = $_POST['password'];
	$ut = $_POST['user_type'];
        $id = $_POST['update'];
        echo $id; 

	mysqli_query($db, "UPDATE users SET username='$username', email='$email', password='$password', user_type='$ut', WHERE id=$id");
	$_SESSION['message'] = "Address updated!"; 
	header('location: user_management.php');
}

if (isset($_GET['del'])) {
	$id = $_GET['del'];
	mysqli_query($db, "DELETE FROM users WHERE id=$id");
	$_SESSION['message'] = "Address deleted!"; 
	header('location: user_management.php');
}

?>