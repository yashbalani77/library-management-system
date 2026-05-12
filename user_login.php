<?php

session_start();

include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0){

        $_SESSION['student']=$username;

        header("Location: user_dashboard.php");

    }else{

        echo "<h3 class='text-danger text-center mt-3'>
              Invalid Login
              </h3>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    box-shadow:0px 0px 10px lightgray;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card mt-5 p-4">

<h2 class="text-center mb-4">
Student Login
</h2>

<form method="POST">

<input type="text"
name="username"
class="form-control mt-3"
placeholder="Username"
required>

<input type="password"
name="password"
class="form-control mt-3"
placeholder="Password"
required>

<button name="login"
class="btn btn-success w-100 mt-4">

Login

</button>

</form>

<p class="text-center mt-3">

Admin Login?

<a href="admin_login.php">

Click Here

</a>

</p>

</div>

</div>

</div>

</div>

</body>
</html>