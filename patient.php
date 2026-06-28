<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

include("db.php");

if(isset($_POST['save']))
{
    $patient_id = $_POST['patient_id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $disease = $_POST['disease'];
    $doctor = $_POST['doctor'];
    $visit_date = $_POST['visit_date'];

    $sql = "INSERT INTO patients
    (patient_id,name,age,gender,mobile,disease,doctor,visit_date)
    VALUES
    ('$patient_id','$name','$age','$gender','$mobile','$disease','$doctor','$visit_date')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Patient Added Successfully');
        window.location='patient.php';
        </script>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}


?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Patient Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.container{
    margin-top:40px;
}

.card{
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<div class="container">

<div class="card p-4">

<h2>Patient Records</h2>


<form action="" method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Patient ID</label>
<input type="text" name="patient_id" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Patient Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Age</label>
<input type="number" name="age" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Disease</label>
<input type="text" name="disease" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Doctor</label>
<input type="text" name="doctor" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Visit Date</label>
<input type="date" name="visit_date" class="form-control">
</div>

</div>

<button type="submit" name="save" class="btn btn-success">
Save Patient
</button>

<a href="dashboard.php" class="btn btn-primary">
Back
</a>

</form>

<a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>

</div>
<hr>

<h3>Patient List</h3>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Patient ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Doctor</th>
<th>Mobile</th>
<th>Visit Date</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

$result = mysqli_query($conn,"SELECT * FROM patients ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['disease']; ?></td>

<td><?php echo $row['doctor']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['visit_date']; ?></td>

<td>

<a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete any patient?')">
Delete
</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>
</div>

</body>
</html>