<?php
session_start();
include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM members WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $member_no = $_POST['member_no'];
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $policy_no = $_POST['policy_no'];

    $sql = "UPDATE members SET

    member_no='$member_no',
    name='$name',
    dob='$dob',
    gender='$gender',
    mobile='$mobile',
    email='$email',
    address='$address',
    policy_no='$policy_no'

    WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Member Updated Successfully');
        window.location='member.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2>Edit Member</h2>

<form method="POST">

<label>Member No</label>
<input type="text" name="member_no" class="form-control"
value="<?php echo $row['member_no']; ?>">

<label class="mt-3">Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $row['name']; ?>">

<label class="mt-3">Date of Birth</label>
<input type="date" name="dob" class="form-control"
value="<?php echo $row['dob']; ?>">

<label class="mt-3">Gender</label>

<select name="gender" class="form-control">

<option <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>

<option <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>

<option <?php if($row['gender']=="Other") echo "selected"; ?>>Other</option>

</select>

<label class="mt-3">Mobile</label>
<input type="text" name="mobile" class="form-control"
value="<?php echo $row['mobile']; ?>">

<label class="mt-3">Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $row['email']; ?>">

<label class="mt-3">Address</label>
<textarea name="address" class="form-control"><?php echo $row['address']; ?></textarea>

<label class="mt-3">Policy No</label>
<input type="text" name="policy_no" class="form-control"
value="<?php echo $row['policy_no']; ?>">

<br>

<button class="btn btn-success" name="update">
Update Member
</button>

<a href="member.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>

</html>