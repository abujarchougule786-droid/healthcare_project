<?php
session_start();
include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM patients WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $patient_id = $_POST['patient_id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $disease = $_POST['disease'];
    $doctor = $_POST['doctor'];
    $visit_date = $_POST['visit_date'];

    $sql = "UPDATE patients SET
    patient_id='$patient_id',
    name='$name',
    age='$age',
    gender='$gender',
    mobile='$mobile',
    disease='$disease',
    doctor='$doctor',
    visit_date='$visit_date'
    WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Patient Updated Successfully');
        window.location='patient.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Patient</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h2>Edit Patient</h2>

<form method="POST">

<label>Patient ID</label>
<input type="text" name="patient_id" class="form-control"
value="<?php echo $row['patient_id']; ?>">

<label class="mt-3">Patient Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $row['name']; ?>">

<label class="mt-3">Age</label>
<input type="number" name="age" class="form-control"
value="<?php echo $row['age']; ?>">

<label class="mt-3">Gender</label>

<select name="gender" class="form-control">

<option <?php if($row['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option <?php if($row['gender']=="Female") echo "selected"; ?>>
Female
</option>

<option <?php if($row['gender']=="Other") echo "selected"; ?>>
Other
</option>

</select>

<label class="mt-3">Mobile</label>
<input type="text" name="mobile" class="form-control"
value="<?php echo $row['mobile']; ?>">

<label class="mt-3">Disease</label>
<input type="text" name="disease" class="form-control"
value="<?php echo $row['disease']; ?>">

<label class="mt-3">Doctor</label>
<input type="text" name="doctor" class="form-control"
value="<?php echo $row['doctor']; ?>">

<label class="mt-3">Visit Date</label>
<input type="date" name="visit_date" class="form-control"
value="<?php echo $row['visit_date']; ?>">

<br>

<button class="btn btn-success" name="update">
Update Patient
</button>

<a href="patient.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>