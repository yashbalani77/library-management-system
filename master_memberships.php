<?php

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM memberships");

?>

<!DOCTYPE html>
<html>

<head>

<title>Master Memberships</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">
Master List of Memberships
</h1>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Member Name</th>
<th>Membership Type</th>
<th>Start Date</th>
<th>End Date</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['member_name']; ?></td>

<td><?php echo $row['membership_type']; ?></td>

<td><?php echo $row['start_date']; ?></td>

<td><?php echo $row['end_date']; ?></td>

</tr>

<?php } ?>

</table>

<a href="reports.php" class="btn btn-primary">
Back
</a>

</div>

</body>
</html>