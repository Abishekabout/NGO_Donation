<?php
session_start();
include("../config/db.php");

/* SESSION CHECK */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>All Notifications</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins",sans-serif;
}

body{
    background: linear-gradient(135deg,#141e30,#243b55);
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
}

.table-box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    border-radius:20px;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:14px;
    text-align:center;
}

th{
    background:#111;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

tr:hover{
    background:rgba(0,198,255,0.2);
}

.img-icon{
    width:40px;
    cursor:pointer;
}

/* IMAGE POPUP */
#imgModal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.85);
    justify-content:center;
    align-items:center;
    z-index:999;
}

#imgModal img{
    max-width:90%;
    max-height:85%;
    border-radius:12px;
}

.closeBtn{
    position:absolute;
    top:20px;
    right:40px;
    color:white;
    font-size:35px;
    cursor:pointer;
}

.back{
    display:inline-block;
    margin-top:25px;
    padding:10px 20px;
    border-radius:25px;
    background:linear-gradient(to right,#00c6ff,#0072ff);
    color:#fff;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<h2>All Notifications</h2>

<div class="table-box">

<?php
$sql = "SELECT * FROM notifications ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

echo "<table>";
echo "<tr>
        <th>ID</th>
        <th>Message</th>
        <th>Created At</th>
        <th>User Reply</th>
        <th>Event Image</th>
      </tr>";

while ($row = $result->fetch_assoc()) {

    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".htmlspecialchars($row['message'])."</td>";
    echo "<td>".$row['created_at']."</td>";
    echo "<td>".(!empty($row['user_reply_msg']) ? htmlspecialchars($row['user_reply_msg']) : '-')."</td>";

    /* ---------- EVENT IMAGE SHOW ---------- */
    echo "<td>";

    if(!empty($row['event_image'])){

        // DB already contains event_images/filename.jpg
        $imgPath = "../admin/" . $row['event_image'];

        echo "
        <img src='../image-icon.png'
             class='img-icon'
             data-img='".$imgPath."'
             onclick='openImage(this.dataset.img)'>
        ";
    }else{
        echo "-";
    }

    echo "</td>";

    echo "</tr>";
}

echo "</table>";

}else{
    echo "<p style='text-align:center;'>No notifications found</p>";
}
?>

</div>

<a class="back" href="dashboard.php">← Back to Dashboard</a>

</div>

<!-- IMAGE POPUP -->
<div id="imgModal">
    <span class="closeBtn" onclick="closeImage()">✖</span>
    <img id="modalImg">
</div>

<script>
function openImage(path){
    document.getElementById("modalImg").src =
        path + "?t=" + new Date().getTime(); // cache fix
    document.getElementById("imgModal").style.display="flex";
}

function closeImage(){
    document.getElementById("imgModal").style.display="none";
}
</script>

</body>
</html>