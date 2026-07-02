<?php
include 'db.php';

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
        $message = "Email already exists!";
    }
    else{

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(name,email,password)
        VALUES('$name','$email','$password')";

        if(mysqli_query($conn,$sql)){
            $message = "Registration Successful!";
        }
        else{
            $message = "Registration Failed!";
        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>User Registration</h2>

<p><?php echo $message; ?></p>

<form method="POST">

<input type="text"
name="name"
placeholder="Enter Name"
required>

<input type="email"
name="email"
placeholder="Enter Email"
required>

<input type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit"
name="register">
Register
</button>

</form>

<br>

<a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>