<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    height:100vh;
    background:#343a40;
    padding-top:20px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:15px;
    font-size:18px;
}

.sidebar a:hover{
    background:#495057;
}

.card{
    box-shadow:0px 0px 10px lightgray;
    border:none;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar Start -->

<div class="col-md-2 sidebar">

<h3 class="text-white text-center mb-4">Library</h3>

<a href="admin_dashboard.php">Dashboard</a>

<a href="add_book.php">Add Book</a>

<a href="view_books.php">View Books</a>

<a href="books_available.php">Books Available</a>

<a href="add_student.php">Add Student</a>

<a href="issue_book.php">Issue Book</a>

<a href="return_book.php">Return Book</a>



<a href="fine.php">Fine System</a>

<a href="reports.php">Reports</a>
<a href="add_membership.php">Add Membership</a>



<a href="user_management.php">User Management</a>

<a href="logout.php">Logout</a>

</div>

<!-- Sidebar End -->

<!-- Main Content -->

<div class="col-md-10 p-4">

<h1>Admin Dashboard</h1>

<div class="row mt-4">

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Total Books</h4>

<h2>120</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Students</h4>

<h2>50</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Issued Books</h4>

<h2>35</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Returned</h4>

<h2>20</h2>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>