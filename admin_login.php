<?php

session_start();

include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0){

        $_SESSION['admin']=$username;

        header("Location: admin_dashboard.php");

    }else{

        echo "<h3 style='color:red;text-align:center;'>
              Invalid Admin Login
              </h3>";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card mt-5 p-4">

<h2 class="text-center">Admin Login</h2>

<form method="POST">

<input type="text"
name="username"
class="form-control mt-3"
placeholder="Admin Username"
required>

<input type="password"
name="password"
class="form-control mt-3"
placeholder="Password"
required>

<button name="login"
class="btn btn-primary w-100 mt-3">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>