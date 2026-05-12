<?php

include 'db.php';

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];

    $query = "INSERT INTO issue_books(student_id,book_id,issue_date,status)
              VALUES('$student_id','$book_id','$issue_date','Issued')";

    mysqli_query($conn,$query);

    echo "<h3 style='text-align:center;color:green;'>Book Issued Successfully</h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1 style="text-align:center;">Issue Book</h1>

<form method="POST">

<input type="number" name="student_id" placeholder="Student ID" required>

<input type="number" name="book_id" placeholder="Book ID" required>

<input type="date" name="issue_date" required>

<button name="submit">Issue Book</button>

</form>

</body>
</html>