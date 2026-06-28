<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

include("db.php");
?>

<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Healthcare Reports</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Patient ID</th>
<th>Name</th>
<th>Disease</th>
<th>Doctor</th>
<th>Visit Date</th>

</tr>

</thead>

<tbody>

<?php

$result=mysqli_query($conn,"SELECT * FROM patients");

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['disease']; ?></td>

<td><?php echo $row['doctor']; ?></td>

<td><?php echo $row['visit_date']; ?></td>

</tr>

<?php
}
?>

</tbody>

</table>

<a href="dashboard.php" class="btn btn-primary">
Back to Dashboard
</a>

<button onclick="window.print()" class="btn btn-success">
Print Report
</button>

</div>

</body>

</html>