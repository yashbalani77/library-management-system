<?php

include 'db.php';

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $fine_amount = $_POST['fine_amount'];

    $query = "INSERT INTO fines(student_id,book_id,fine_amount,status)
              VALUES('$student_id','$book_id','$fine_amount','Pending')";

    mysqli_query($conn,$query);

    echo "<h3 class='text-center text-success'>
          Fine Added Successfully
          </h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Fine System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center">Fine System</h1>

<form method="POST"
class="w-50 mx-auto bg-white p-4 shadow">

<input type="number"
name="student_id"
class="form-control mt-3"
placeholder="Student ID"
required>

<input type="number"
name="book_id"
class="form-control mt-3"
placeholder="Book ID"
required>

<input type="number"
name="fine_amount"
class="form-control mt-3"
placeholder="Fine Amount"
required>

<button name="submit"
class="btn btn-danger w-100 mt-3">

Add Fine

</button>

</form>

</div>

</body>
</html>