<?php

session_start();

if(!isset($_SESSION['student'])){

    header("Location: user_login.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    box-shadow:0px 0px 10px lightgray;
}

</style>

</head>

<body>

<div class="container mt-5">

<h1 class="text-center mb-5">
Student Dashboard
</h1>

<div class="row">

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>View Books</h4>

<a href="view_books.php"
class="btn btn-primary mt-3">

Open

</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>Search Books</h4>

<a href="search_book.php"
class="btn btn-success mt-3">

Search

</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>Logout</h4>

<a href="logout.php"
class="btn btn-danger mt-3">

Logout

</a>

</div>

</div>

</div>

</div>

</body>
</html>