<?php

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM movies");

?>

<!DOCTYPE html>
<html>

<head>

<title>Master List of Movies</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">Master List of Movies</h1>

<table class="table table-bordered table-striped">

<tr>

<th>Serial No</th>
<th>Movie Name</th>
<th>Category</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['movie_name']; ?></td>

<td><?php echo $row['category']; ?></td>

</tr>

<?php } ?>

</table>

<a href="reports.php" class="btn btn-primary">
Back
</a>

</div>

</body>
</html>