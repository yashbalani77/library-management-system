<?php

include 'db.php';

$books = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books"));

$students = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));

$issued = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM issue_books"));

$fines = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM fines"));

?>

<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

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

.list-group a{
    font-size:18px;
}

</style>

</head>

<body>

<div class="container mt-5">

<h1 class="text-center mb-5">Library Reports</h1>

<!-- Report Cards -->

<div class="row mb-5">

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Total Books</h4>

<h2><?php echo $books; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Total Students</h4>

<h2><?php echo $students; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Issued Books</h4>

<h2><?php echo $issued; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4 text-center">

<h4>Total Fines</h4>

<h2><?php echo $fines; ?></h2>

</div>

</div>

</div>

<!-- Reports Links -->

<div class="list-group">

<a href="master_books.php"
class="list-group-item list-group-item-action">

Master List of Books

</a>

<a href="master_movies.php"
class="list-group-item list-group-item-action">

Master List of Movies

</a>

<a href="master_memberships.php"
class="list-group-item list-group-item-action">

Master List of Memberships

</a>

<a href="active_issues.php"
class="list-group-item list-group-item-action">

Active Issues

</a>

<a href="overdue_returns.php"
class="list-group-item list-group-item-action">

Overdue Returns

</a>

<a href="transactions.php"
class="list-group-item list-group-item-action">

Transactions
<a href="product_details.php"
class="list-group-item list-group-item-action">

Product Details

</a>

</a>

</div>

<br>

<a href="admin_dashboard.php"
class="btn btn-primary">

Back to Dashboard

</a>

</div>

</body>
</html>