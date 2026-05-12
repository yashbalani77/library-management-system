<?php

include 'db.php';

if(isset($_POST['submit'])){

    $member_name = $_POST['member_name'];
    $membership_type = $_POST['membership_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $query = "INSERT INTO memberships
              (member_name,membership_type,start_date,end_date)

              VALUES
              ('$member_name','$membership_type',
              '$start_date','$end_date')";

    mysqli_query($conn,$query);

    echo "<h3 class='text-success text-center'>
          Membership Added Successfully
          </h3>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Membership</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center">Add Membership</h1>

<form method="POST"
class="bg-white p-4 shadow w-50 mx-auto">

<input type="text"
name="member_name"
class="form-control mt-3"
placeholder="Member Name"
required>

<select name="membership_type"
class="form-control mt-3">

<option>Monthly</option>

<option>Quarterly</option>

<option>Yearly</option>

</select>

<input type="date"
name="start_date"
class="form-control mt-3"
required>

<input type="date"
name="end_date"
class="form-control mt-3"
required>

<button name="submit"
class="btn btn-primary w-100 mt-3">

Add Membership

</button>

</form>

</div>

</body>
</html>