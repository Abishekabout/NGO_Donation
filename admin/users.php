<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT id, name, email, phone, created_at FROM users";
$result = $conn->query($sql);

if(!$result){
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>All Users</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    padding:40px;
    color:#fff;
}

.container{
    max-width:1200px;
    margin:auto;
}

h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:600;
    letter-spacing:1px;
}

.table-wrapper{
    background:#ffffff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
    animation:fadeIn 0.8s ease-in-out;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#111;
    color:#fff;
    padding:15px;
    font-size:15px;
    text-transform:uppercase;
    letter-spacing:1px;
}

td{
    padding:15px;
    text-align:center;
    color:#333;
    font-size:14px;
}

tr{
    transition:0.3s ease;
}

tr:nth-child(even){
    background:#f4f6f9;
}

tr:hover{
    background:#e3f2fd;
    transform:scale(1.01);
}

.back{
    display:inline-block;
    margin-top:25px;
    padding:10px 20px;
    background:#00c6ff;
    background:linear-gradient(to right,#0072ff,#00c6ff);
    color:#fff;
    text-decoration:none;
    border-radius:25px;
    font-weight:600;
    transition:0.3s;
}

.back:hover{
    transform:scale(1.1);
    box-shadow:0 5px 15px rgba(0,0,0,0.4);
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="container">
<h2>All Users</h2>

<div class="table-wrapper">
<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Joined</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['phone']}</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='5'>No users found</td></tr>";
}
?>
</table>
</div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

</body>
</html>