<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}

include("db.php");

$patients = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM patients"));
$members = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM members"));

$ai_score = 95;
$date = date("d M Y");
$time = date("h:i A");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Healthcare AI Analytics</title>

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
}

.sidebar a:hover{
background:#2563eb;
}

.main{
margin-left:250px;
padding:30px;
}

.header{
background:white;
padding:20px;
border-radius:15px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 10px rgba(0,0,0,.1);
margin-bottom:30px;
}

.card{
border:none;
border-radius:18px;
box-shadow:0 3px 12px rgba(0,0,0,.15);
}

</style>

</head>

<body>
    <div class="sidebar">

<h2>🏥 Healthcare AI</h2>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="patient.php">👨‍⚕️ Patient Records</a>

<a href="member.php">👥 Member Management</a>

<a href="ai_analytics.php" style="background:#2563eb;">🤖 AI Analytics</a>

<a href="reports.php">📊 Reports</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="header">

<div>

<h2>🤖 AI Healthcare Analytics</h2>

<p class="text-secondary">
Welcome,
<b><?php echo $_SESSION['username']; ?></b>
</p>

</div>

<div class="text-end">

<h5>📅 <?php echo $date; ?></h5>

<p class="text-secondary">
🕒 <?php echo $time; ?>
</p>

</div>

</div>

<div class="row justify-content-center">

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>❤️ AI Health Score</h5>

<h2 class="text-danger">
<?php echo $ai_score; ?>%
</h2>

<p class="text-success">
Excellent
</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>👨 Patients</h5>

<h2 class="text-primary">

<?php echo $patients; ?>

</h2>

<p class="text-muted">

Registered Patients

</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>👥 Members</h5>

<h2 class="text-success">

<?php echo $members; ?>

</h2>

<p class="text-muted">

Healthcare Members

</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card p-4 text-center">

<h5>🟢 AI Status</h5>

<h2 class="text-success">

Online

</h2>

<p class="text-muted">

System Running
</p>

</div>

</div>

<div class="row justify-content-center">

<!-- Disease Analysis Chart -->

<div class="col-md-8 mb-4">

<div class="card p-4">

<h4 class="mb-3">📊 Disease Analysis</h4>

<canvas id="diseaseChart" height="120"></canvas>

</div>

</div>

<!-- AI Recommendations -->

<div class="col-md-4 mb-4">

<div class="card p-4">

<h4>🤖 AI Recommendations</h4>

<ul class="list-group">

<li class="list-group-item">✅ Regular Health Checkup</li>

<li class="list-group-item">🥗 Eat Healthy Food</li>

<li class="list-group-item">💧 Drink 2–3 Litres Water Daily</li>

<li class="list-group-item">🚶 Walk 30 Minutes Every Day</li>

<li class="list-group-item">❤️ Monitor Blood Pressure</li>

<li class="list-group-item">😴 Sleep 7–8 Hours Daily</li>

</ul>

</div>

</div>

</div>

<div class="row justify-content-center">

<!-- Monthly Trend -->

<div class="col-md-8">

<div class="card p-4">

<h4 class="mb-3">📈 Monthly Patient Trend</h4>

<canvas id="patientTrend" height="120"></canvas>

</div>

</div>

<!-- System Health -->

<div class="col-md-4">

<div class="card p-4">

<h4>🖥️ System Health</h4>

<p>🟢 Database Connected</p>

<div class="progress mb-3">
<div class="progress-bar bg-success" style="width:100%">
100%
</div>
</div>

<p>🟢 AI Engine Running</p>

<div class="progress mb-3">
<div class="progress-bar bg-primary" style="width:95%">
95%
</div>
</div>

<p>🟢 Server Online</p>

<div class="progress mb-3">
<div class="progress-bar bg-warning" style="width:90%">
90%
</div>
</div>

<p>🟢 Security Protected</p>

<div class="progress">
<div class="progress-bar bg-danger" style="width:98%">
98%
</div>
</div>

</div>

</div>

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

<footer class="text-center mt-5">

<hr>

<p class="text-secondary">

© 2026 Healthcare AI Powered UX Portal

<br>

AI Analytics Module | PHP | MySQL | Bootstrap | Chart.js

</p>

</footer>

</div>

<script>

// Disease Analysis Chart

const diseaseChart = document.getElementById('diseaseChart');

new Chart(diseaseChart,{

type:'bar',

data:{

labels:['Fever','Diabetes','Heart','COVID','Cancer'],

datasets:[{

label:'Patients',

data:[18,25,12,8,5],

backgroundColor:[
'#2563eb',
'#16a34a',
'#dc2626',
'#f59e0b',
'#7c3aed'
]

}]

},

options:{
responsive:true
}

});


// Monthly Patient Trend

const patientTrend = document.getElementById('patientTrend');

new Chart(patientTrend,{

type:'line',

data:{

labels:['Jan','Feb','Mar','Apr','May','Jun'],

datasets:[{

label:'Monthly Visits',

data:[20,28,35,42,58,70],

borderColor:'#2563eb',

backgroundColor:'rgba(37,99,235,.2)',

fill:true,

tension:.4

}]

},

options:{
responsive:true
}

});

</script>

</body>

</html>
</p>

</div>

</div>

</div>