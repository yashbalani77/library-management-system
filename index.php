<!DOCTYPE html>
<html>

<head>

<title>Library Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    height:100vh;
    background:#343a40;
    padding-top:20px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:15px;
    font-size:18px;
}

.sidebar a:hover{
    background:#495057;
}

.card{
    border:none;
    box-shadow:0px 0px 10px lightgray;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<h3 class="text-white text-center mb-4">Library</h3>

<a href="add_book.php">Add Book</a>

<a href="view_books.php">View Books</a>

<a href="add_student.php">Add Student</a>

<a href="issue_book.php">Issue Book</a>

<a href="return_book.php">Return Book</a>

</div>

<div class="col-md-10 p-4">

<h1>Library Management Dashboard</h1>

<div class="row mt-4">

<div class="col-md-3">

<div class="card p-4">

<h4>Total Books</h4>

<h2>120</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4">

<h4>Students</h4>

<h2>50</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4">

<h4>Issued Books</h4>

<h2>35</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-4">

<h4>Returned</h4>

<h2>20</h2>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>