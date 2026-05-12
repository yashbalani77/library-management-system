<?php

include 'db.php';

if(isset($_POST['submit'])){

    $student_name = $_POST['student_name'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO students(student_name,course,phone)
              VALUES('$student_name','$course','$phone')";

    mysqli_query($conn,$query);

    echo "<h3 style='text-align:center;color:green;'>Student Added Successfully</h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1 style="text-align:center;">Add Student</h1>

<form method="POST">

<input type="text" name="student_name" placeholder="Student Name" required>

<input type="text" name="course" placeholder="Course" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<button name="submit">Add Student</button>

</form>

</body>
</html>