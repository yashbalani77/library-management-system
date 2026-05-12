<?php

include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM books");

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1 style="text-align:center;">All Books</h1>

<table border="1" cellpadding="15" cellspacing="0">

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Author</th>
<th>Category</th>
<th>Quantity</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['quantity']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>