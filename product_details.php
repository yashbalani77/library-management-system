<?php

include 'db.php';

$result = mysqli_query($conn,
"SELECT * FROM product_details");

?>

<!DOCTYPE html>
<html>

<head>

<title>Product Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

table{
    background:white;
}

.heading{
    font-weight:bold;
    text-align:center;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between">

<h3>Reports</h3>

<a href="admin_dashboard.php"
class="btn btn-primary">

Home Page

</a>

</div>

<h2 class="text-center mt-4">
Transactions
</h2>

<h4 class="text-center mb-4">
Product Details
</h4>

<table class="table table-bordered text-center">

<tr>

<th>Code No From</th>
<th>Code No To</th>
<th>Category</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['code_from']; ?></td>

<td><?php echo $row['code_to']; ?></td>

<td><?php echo $row['category']; ?></td>

</tr>

<?php } ?>

</table>

<div class="mt-4">

<a href="reports.php"
class="btn btn-primary">

Back

</a>

<a href="logout.php"
class="btn btn-danger float-end">

Log Out

</a>

</div>

</div>

</body>
</html>