<?php

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM books");

?>

<!DOCTYPE html>
<html>

<head>

<title>Master List of Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

table{
    background:white;
}

</style>

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">
Master List of Books
</h1>

<table class="table table-bordered table-striped">

<tr>

<th>Serial No</th>
<th>Name of Book</th>
<th>Author Name</th>
<th>Category</th>
<th>Status</th>
<th>Cost</th>
<th>Procurement Date</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['cost']; ?></td>

<td><?php echo $row['procurement_date']; ?></td>

</tr>

<?php } ?>

</table>

<a href="reports.php"
class="btn btn-primary">

Back

</a>

<a href="logout.php"
class="btn btn-danger float-end">

Log Out

</a>

</div>

</body>
</html>