<?php

include 'db.php';

if(isset($_POST['submit'])){

    $id = $_POST['issue_id'];
    $return_date = $_POST['return_date'];

    $query = "UPDATE issue_books
              SET return_date='$return_date',
              status='Returned'
              WHERE id='$id'";

    mysqli_query($conn,$query);

    echo "<h3 style='text-align:center;color:green;'>Book Returned Successfully</h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1 style="text-align:center;">Return Book</h1>

<form method="POST">

<input type="number" name="issue_id" placeholder="Issue ID" required>

<input type="date" name="return_date" required>

<button name="submit">Return Book</button>

</form>

</body>
</html>