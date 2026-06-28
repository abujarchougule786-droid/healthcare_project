<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

include("db.php");

// Dashboard Statistics
$patient_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM patients"));
$member_count  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM members"));

// Temporary values
$report_count = 0;
$claim_count  = 0;

$date = date("d M Y");
$time = date("h:i A");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Healthcare AI Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
}

body{
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100%;
background:#111827;
padding:20px;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:14px;
margin-bottom:12px;
color:white;
text-decoration:none;
border-radius:10px;
transition:.3s;
font-size:16px;
}

.sidebar a:hover{
background:#2563eb;
}

/* Main */

.main{
margin-left:250px;
padding:30px;
}

/* Header */

.header{
display:flex;
justify-content:space-between;
align-items:center;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
margin-bottom:30px;
}

.header h2{
font-weight:bold;
}

.user-box{
background:#2563eb;
color:white;
padding:10px 20px;
border-radius:25px;
font-weight:bold;
}

/* Cards */

.card{
border:none;
border-radius:18px;
box-shadow:0 3px 12px rgba(0,0,0,.15);
}

.card h2{
font-weight:bold;
}

.card:hover{
transform:translateY(-4px);
transition:.3s;
}

/* Footer */

footer{
text-align:center;
margin-top:30px;
color:#666;
}

</style>

</head>

<body>
    <div class="sidebar">

<h2>🏥 Healthcare AI</h2>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="patient.php">👨‍⚕️ Patient Records</a>

<a href="member.php">👥 Member Management</a>

<a href="ai_analytics.php">🤖 AI Analytics</a>

<a href="reports.php">📊 Reports</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="header">

<div>

<h2>Healthcare AI Dashboard</h2>

<p class="text-secondary">
Welcome,
<b><?php echo $_SESSION['username']; ?></b>
</p>

</div>

<div class="text-end">

<div class="user-box">
👤 Admin
</div>

<br>

<small class="text-muted">
📅 <?php echo $date; ?>
&nbsp;&nbsp;
🕒 <?php echo $time; ?>
</small>

</div>

</div>

<div class="row">

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>Total Patients</h5>

<h2 class="text-primary">
<?php echo $patient_count; ?>
</h2>

<p class="text-muted">
Registered Patients
</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>Total Members</h5>

<h2 class="text-success">
<?php echo $member_count; ?>
</h2>

<p class="text-muted">
Healthcare Members
</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>AI Health Score</h5>

<h2 class="text-danger">
95%
</h2>

<p class="text-muted">
System Performance
</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>Reports</h5>

<h2 class="text-warning">
<?php echo $report_count; ?>
</h2>

<p class="text-muted">
Generated Reports
</p>

</div>

</div>
<div class="row">

<!-- Healthcare Chart -->

<div class="col-md-8 mb-4">

<div class="card p-4">

<h4 class="mb-3">📈 Patient Analytics</h4>

<canvas id="healthChart" height="100"></canvas>

</div>

</div>

<!-- AI Status -->

<div class="col-md-4 mb-4">

<div class="card p-4">

<h4>🤖 AI System Status</h4>

<p>Database</p>

<div class="progress mb-3">
<div class="progress-bar bg-success" style="width:100%">
Connected
</div>
</div>

<p>AI Engine</p>

<div class="progress mb-3">
<div class="progress-bar bg-primary" style="width:95%">
95%
</div>
</div>

<p>Server Health</p>

<div class="progress mb-3">
<div class="progress-bar bg-warning" style="width:90%">
90%
</div>
</div>

<p>Security</p>

<div class="progress">
<div class="progress-bar bg-danger" style="width:98%">
Protected
</div>
</div>

</div>

</div>

</div>

<!-- Recent Patients -->

<div class="card p-4">

<h4 class="mb-3">👨‍⚕️ Recent Patients</h4>

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Patient ID</th>
<th>Name</th>
<th>Disease</th>
<th>Doctor</th>

</tr>

</thead>

<tbody>

<?php

$result = mysqli_query($conn,"SELECT * FROM patients ORDER BY id DESC LIMIT 5");

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['disease']; ?></td>

<td><?php echo $row['doctor']; ?></td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>
<div class="row mt-4">

<div class="col-md-6">

<a href="patient.php" class="btn btn-primary w-100 p-3">
👨‍⚕️ Manage Patients
</a>

</div>

<div class="col-md-6">

<a href="member.php" class="btn btn-success w-100 p-3">
👥 Manage Members
</a>

</div>

</div>

<footer class="mt-5">

<hr>

<p class="text-center text-secondary">

© 2026 Healthcare AI Powered UX Portal

<br>

Designed using PHP, MySQL, Bootstrap & AI Analytics

</p>

</footer>

</div>

<script>

const ctx = document.getElementById('healthChart');

new Chart(ctx,{

type:'line',

data:{

labels:['Jan','Feb','Mar','Apr','May','Jun'],

datasets:[{

label:'Patients',

data:[12,18,25,35,48,60],

borderColor:'#2563eb',

backgroundColor:'rgba(37,99,235,0.2)',

fill:true,

tension:0.4

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:true

}

}

}

});

</script>

</body>

</html>

