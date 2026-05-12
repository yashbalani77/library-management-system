<?php

include 'db.php';

if(isset($_POST['submit'])){

    $book_name = $_POST['book_name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];
    $cost = $_POST['cost'];
    $procurement_date = $_POST['procurement_date'];

    $query = "INSERT INTO books
    (book_name,author,category,quantity,status,cost,procurement_date)

    VALUES

    ('$book_name','$author','$category','$quantity',
    '$status','$cost','$procurement_date')";

    mysqli_query($conn,$query);

    echo "<h3 class='text-success text-center'>
          Book Added Successfully
          </h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center">Add Book</h1>

<form method="POST"
class="bg-white p-4 shadow w-50 mx-auto">

<input type="text"
name="book_name"
class="form-control mt-3"
placeholder="Book Name"
required>

<input type="text"
name="author"
class="form-control mt-3"
placeholder="Author Name"
required>

<input type="text"
name="category"
class="form-control mt-3"
placeholder="Category"
required>

<input type="number"
name="quantity"
class="form-control mt-3"
placeholder="Quantity"
required>

<select name="status"
class="form-control mt-3">

<option>Available</option>

<option>Issued</option>

<option>Maintenance</option>

</select>

<input type="number"
name="cost"
class="form-control mt-3"
placeholder="Book Cost"
required>

<input type="date"
name="procurement_date"
class="form-control mt-3"
required>

<button name="submit"
class="btn btn-primary w-100 mt-3">

Add Book

</button>

</form>

</div>

</body>
</html>