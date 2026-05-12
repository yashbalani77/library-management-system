<?php

include 'db.php';

?>

<!DOCTYPE html>
<html>

<head>

<title>Search Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.search-box{
    width:500px;
    margin:auto;
    margin-top:50px;
}

table{
    background:white;
}

</style>

</head>

<body>

<div class="container">

<h1 class="text-center mt-5">Search Books</h1>

<div class="search-box">

<form method="GET">

<input type="text"
name="search"
class="form-control"
placeholder="Enter Book Name">

<button class="btn btn-primary mt-3 w-100">
Search
</button>

</form>

</div>

<br>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Author</th>
<th>Category</th>
<th>Quantity</th>

</tr>

<?php

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $query = "SELECT * FROM books
              WHERE book_name LIKE '%$search%'";

    $result = mysqli_query($conn,$query);

    while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['author']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['quantity']; ?></td>

</tr>

<?php

    }
}

?>

</table>

</div>

</body>
</html>