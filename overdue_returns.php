<?php

include 'db.php';

$result = mysqli_query($conn,
"SELECT * FROM issue_books
 WHERE return_date < CURDATE()
 AND status='Issued'");

?>

<!DOCTYPE html>
<html>

<head>

<title>Overdue Returns</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">Overdue Returns</h1>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Student ID</th>
<th>Book ID</th>
<th>Return Date</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['book_id']; ?></td>

<td><?php echo $row['return_date']; ?></td>

</tr>

<?php } ?>

</table>

<a href="reports.php" class="btn btn-primary">
Back
</a>

</div>

</body>
</html>