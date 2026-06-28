<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

include("db.php");

/* Save Member */

if(isset($_POST['save']))
{
    $member_no = $_POST['member_no'];
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $policy_no = $_POST['policy_no'];

    $sql = "INSERT INTO members
    (member_no,name,dob,gender,mobile,email,address,policy_no)
    VALUES
    ('$member_no','$name','$dob','$gender','$mobile','$email','$address','$policy_no')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Member Added Successfully');
        window.location='member.php';
        </script>";
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Member Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fb;
font-family:Arial,sans-serif;
}

.sidebar{
width:250px;
height:100vh;
background:#111827;
position:fixed;
left:0;
top:0;
padding:20px;
}

.sidebar h2{
color:white;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:8px;
}

.sidebar a:hover{
background:#2563eb;
}

.main{
margin-left:270px;
padding:30px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 10px rgba(0,0,0,.15);
padding:25px;
}

h2{
font-weight:bold;
color:#111827;
}

label{
font-weight:bold;
margin-top:10px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Healthcare AI</h2>

<a href="dashboard.php">🏥 Dashboard</a>
<a href="patient.php">👨‍⚕️ Patient Records</a>
<a href="member.php">👥 Member Management</a>
<a href="#">🤖 AI Analysis</a>
<a href="#">📊 Reports</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="card">

<h2>Member Management</h2>

<p class="text-muted">
Add Healthcare Members
</p>

<form method="POST">

<div class="row"></div>

<div class="col-md-6 mb-3">
<label>Member No</label>
<input type="text" name="member_no" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Member Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>
<select name="gender" class="form-select">
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Email Address</label>
<input type="email" name="email" class="form-control">
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control" rows="3"></textarea>
</div>

<div class="col-md-6 mb-3">
<label>Policy Number</label>
<input type="text" name="policy_no" class="form-control">
</div>

</div>

<div class="mt-4">

<button type="submit" name="save" class="btn btn-success">
Save Member
</button>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</div>

</form>

<hr>

<h3 class="mt-4">Member List</h3>
<table class="table table-bordered table-hover mt-3">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Member No</th>
<th>Name</th>
<th>DOB</th>
<th>Gender</th>
<th>Mobile</th>
<th>Email</th>
<th>Policy No</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$result = mysqli_query($conn,"SELECT * FROM members ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['member_no']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['dob']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['policy_no']; ?></td>

<td>

<a href="edit_member.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_member.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this member?')">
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

</div>

</body>
</html>