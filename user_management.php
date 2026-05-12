<?php

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM users");

?>

<!DOCTYPE html>
<html>

<head>

<title>User Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">User Management</h1>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Username</th>
<th>Full Name</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['full_name']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>