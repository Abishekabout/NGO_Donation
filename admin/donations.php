<?php
session_start();
include("../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Donations</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins",sans-serif;
}

body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    padding:40px;
    color:#fff;
}

.container{
    max-width:1300px;
    margin:auto;
}

h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:600;
    letter-spacing:1px;
}

.table-box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    border-radius:20px;
    padding:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
    animation:fadeIn 0.8s ease-in-out;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1000px;
}

th{
    background:#111;
    color:#fff;
    padding:14px;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:1px;
}

td{
    padding:12px;
    text-align:center;
    font-size:13px;
    color:#fff;
}

tr{
    transition:0.3s;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

tr:hover{
    background:rgba(0,198,255,0.2);
    transform:scale(1.01);
}

img{
    border-radius:8px;
    transition:0.3s;
}

img:hover{
    transform:scale(1.2);
}

.status-approved{
    color:#00ffae;
    font-weight:bold;
}

.status-rejected{
    color:#ff4d4d;
    font-weight:bold;
}

.status-pending{
    color:#ffb347;
    font-weight:bold;
}

.no-data{
    text-align:center;
    margin-top:20px;
    font-weight:500;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="container">

<?php
// Simple query to read all donations
$sql = "SELECT * FROM donations ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}

// Display all donations
if ($result->num_rows > 0) {
    echo "<h2>All Donations</h2>";
    echo "<div class='table-box'>";
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Item Details</th>
            <th>Item Image</th>
            <th>Status</th>
            <th>Created At</th>
          </tr>";
    while ($row = $result->fetch_assoc()) {

        $statusClass = "status-" . strtolower($row['status']);

        $itemImage = $row['item_image'] 
            ? "<a href='uploads/items/".$row['item_image']."' target='_blank'>
                  <img src='uploads/items/".$row['item_image']."' width='60'>
               </a>" 
            : '-';

        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['user_id']."</td>";
        echo "<td>".$row['donation_type']."</td>";
        echo "<td>".$row['amount']."</td>";
        echo "<td>".$row['item_details']."</td>";
        echo "<td>".$itemImage."</td>";
        echo "<td class='".$statusClass."'>".$row['status']."</td>";
        echo "<td>".$row['created_at']."</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
} else {
    echo "<p class='no-data'>No donations found in the database.</p>";
}
?>

</div>

</body>
</html>