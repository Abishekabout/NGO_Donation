<?php
session_start();
include("../config/db.php");

/* LOGIN CHECK */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* COUNTS */
$userCount = 0;
$donCount  = 0;
$volCount  = 0;

/* USERS COUNT */
$userRes = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($userRes) {
    $row = $userRes->fetch_assoc();
    $userCount = $row['total'];
}

/* DONATIONS COUNT */
$donRes = $conn->query("SELECT COUNT(*) AS total FROM donations");
if ($donRes) {
    $row = $donRes->fetch_assoc();
    $donCount = $row['total'];
}

/* VOLUNTEERS / NOTIFICATIONS COUNT */
$volRes = $conn->query("SELECT COUNT(*) AS total FROM notifications");
if ($volRes) {
    $row = $volRes->fetch_assoc();
    $volCount = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:'Poppins', sans-serif;
}

body{
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
    color:#fff;
}

/* NAVBAR */
.navbar{
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(10px);
    padding:18px 40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 4px 20px rgba(0,0,0,0.4);
}

.navbar h1{
    font-size:22px;
    letter-spacing:1px;
}

.nav-links a{
    color:#fff;
    text-decoration:none;
    margin-left:25px;
    font-weight:500;
    transition:.3s;
    position:relative;
}

.nav-links a::after{
    content:"";
    position:absolute;
    width:0%;
    height:2px;
    left:0;
    bottom:-5px;
    background:#00f2fe;
    transition:.3s;
}

.nav-links a:hover{
    color:#00f2fe;
}

.nav-links a:hover::after{
    width:100%;
}

/* CONTENT */
.container{
    padding:50px 40px;
}

h2{
    text-align:center;
    margin-bottom:40px;
    font-weight:600;
    letter-spacing:1px;
}

/* STATS GRID */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

/* STAT CARD */
.stat-card{
    padding:35px;
    border-radius:20px;
    text-align:center;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    transition:.4s;
    position:relative;
    overflow:hidden;
}

.stat-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.6);
}

/* Gradient top border */
.stat-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(90deg,#ff416c,#ff4b2b,#00f2fe,#4facfe);
}

/* NUMBER */
.stat-card h3{
    font-size:42px;
    margin-bottom:10px;
    background:linear-gradient(45deg,#00f2fe,#4facfe);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* LABEL */
.stat-card p{
    font-size:16px;
    opacity:0.85;
    font-weight:500;
}

/* RESPONSIVE */
@media(max-width:768px){
    .navbar{
        flex-direction:column;
        align-items:flex-start;
    }
    .nav-links{
        margin-top:10px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>NGO Admin Panel</h1>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="approve.php">Approve</a>
        <a href="admin_add_notification.php">Notification</a>
        <a href="donations.php">Donations</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>Admin Dashboard</h2>

<div class="stats">
    <div class="stat-card">
        <h3><?php echo $userCount; ?></h3>
        <p>Total Users</p>
    </div>

    <div class="stat-card">
        <h3><?php echo $donCount; ?></h3>
        <p>Total Donations</p>
    </div>

    <div class="stat-card">
        <h3><?php echo $volCount; ?></h3>
        <p>Total Notification</p>
    </div>
</div>

</div>

</body>
</html>