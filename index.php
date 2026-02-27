<?php
session_start();
include("./config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* USER NAME */
$userRes = $conn->query("SELECT name FROM users WHERE id = '$user_id'");
$user = $userRes->fetch_assoc();

/* COUNTS */
$totalRes = $conn->query("SELECT COUNT(*) AS total FROM donations WHERE user_id = '$user_id'");
$totalRow = $totalRes->fetch_assoc();
$totalDonations = $totalRow['total'];

$approvedRes = $conn->query("SELECT COUNT(*) AS approved FROM donations WHERE user_id = '$user_id' AND status = 'approved'");
$approvedRow = $approvedRes->fetch_assoc();
$approvedDonations = $approvedRow['approved'];

/* APPROVED ITEM DONATIONS - SHOW ALL USERS NOW */
$itemRes = $conn->query("SELECT * FROM donations 
                          WHERE donation_type = 'item' 
                          AND status = 'approved' 
                          ORDER BY id DESC");

/* VOLUNTEER NOTIFICATIONS */
$volunteerRes = $conn->query("SELECT * FROM volunteers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:#fff;
}

/* NAVBAR */
.topnav{
    background: rgba(0,0,0,0.8);
    backdrop-filter: blur(10px);
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.5);
}

.logo{
    font-size:22px;
    font-weight:600;
    letter-spacing:1px;
}

.nav-links a{
    color:#ddd;
    margin-left:20px;
    text-decoration:none;
    position:relative;
    transition:0.3s;
}

.nav-links a:hover{
    color:#00e0ff;
}

.nav-links a.active{
    color:#00e0ff;
}

.logout{
    color:#ff4d4d !important;
}

/* CONTAINER */
.dashboard-container{
    padding:40px;
    max-width:1300px;
    margin:auto;
}

h2{
    font-weight:500;
    margin-bottom:25px;
}

/* STATS */
.stats{
    display:flex;
    gap:25px;
    margin-top:20px;
    flex-wrap:wrap;
}

.stat-box{
    flex:1;
    min-width:250px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.4);
    transition:0.3s;
}

.stat-box:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.stat-box h2{
    font-size:38px;
    color:#00e0ff;
    margin-bottom:10px;
}

/* ITEMS */
.items-section{
    margin-top:50px;
}

.items-section h3{
    margin-bottom:20px;
    font-weight:500;
}

.items-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}

.item-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.4);
    transition:0.3s;
}

.item-card:hover{
    transform:scale(1.03);
}

.item-card img{
    width:100%;
    height:200px;
    object-fit:cover;
    transition:0.3s;
}

.item-card img:hover{
    transform:scale(1.1);
}

.item-card .content{
    padding:18px;
}

.item-card h4{
    margin-bottom:10px;
    font-weight:500;
}

.badge{
    background:linear-gradient(45deg,#00c853,#00e676);
    padding:6px 12px;
    border-radius:50px;
    font-size:12px;
    font-weight:500;
    display:inline-block;
}

/* VOLUNTEER */
.volunteer-section{
    margin-top:60px;
}

.volunteer-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    padding:20px;
    border-radius:15px;
    margin-bottom:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}

.pending{
    background:#ffc107;
    color:#000;
}

.approved{
    background:#28a745;
    color:#fff;
}

.rejected{
    background:#dc3545;
    color:#fff;
}
</style>
</head>

<body>

<div class="topnav">
    <div class="logo">NGO Dashboard</div>
    <div class="nav-links">
        <a href="index.php" class="active">Dashboard</a>
        <a href="donate.php">Donate</a>
        <a href="donation_history.php">My Donations</a>
        <a href="notifications.php">Notification</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="dashboard-container">

<h2>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>

<div class="stats">
    <div class="stat-box">
        <h2><?php echo $totalDonations; ?></h2>
        <p>Total Donations</p>
    </div>
    <div class="stat-box">
        <h2><?php echo $approvedDonations; ?></h2>
        <p>Approved Donations</p>
    </div>
</div>

<div class="items-section">
<h3>Approved Item Donations</h3>

<?php if($itemRes && $itemRes->num_rows > 0){ ?>
<div class="items-grid">

<?php while($row = $itemRes->fetch_assoc()){ ?>
<div class="item-card">
    <img src="../uploads/items/<?php echo $row['item_image']; ?>" alt="Item">
    <div class="content">
        <h4><?php echo htmlspecialchars($row['item_details']); ?></h4>
        <span class="badge">Approved</span>
    </div>
</div>
<?php } ?>

</div>
<?php } else { ?>
<p>No approved item donations yet.</p>
<?php } ?>

</div>

</body>
</html>