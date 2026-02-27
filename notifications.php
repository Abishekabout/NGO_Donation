<?php
session_start();
include("./config/db.php");

$user_id = $_SESSION['user_id'];

/* ---------- SAVE REPLY ---------- */
if(isset($_POST['reply'])){
    $reply = $_POST['reply'];
    $noti_id = $_POST['noti_id'];
    $reply_msg = $_POST['reply_msg'];

    $conn->query("
        UPDATE notifications 
        SET user_reply='$reply', user_reply_msg='$reply_msg'
        WHERE id='$noti_id'
    ");
}

/* ---------- EDIT MODE ---------- */
$edit_id = null;
if(isset($_GET['edit'])){
    $edit_id = $_GET['edit'];
}

$sql = "SELECT * FROM notifications
        WHERE user_id IS NULL OR user_id='$user_id'
        ORDER BY id DESC";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:#fff;
    padding:30px;
}
.noti-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    padding:20px;
    margin-bottom:20px;
    border-radius:15px;
}
.event-img{
    width:120px;
    margin-top:10px;
    border-radius:10px;
    cursor:pointer;
    transition:.3s;
}
.event-img:hover{
    transform:scale(1.05);
}
.time{
    font-size:12px;
    color:#ccc;
}
textarea{
    width:100%;
    height:70px;
    margin-top:10px;
    padding:10px;
    border-radius:8px;
    border:none;
}
.btn{
    padding:8px 16px;
    border:none;
    border-radius:20px;
    cursor:pointer;
}
.btn-yes{
    background:#28a745;
}
.btn-edit{
    background:#007bff;
    color:#fff;
}

/* IMAGE POPUP */
#imgModal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.9);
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
    font-size:35px;
    cursor:pointer;
}
</style>
</head>

<body>

<h2>Notifications 🔔</h2>

<?php
if($res && $res->num_rows > 0){
while($row = $res->fetch_assoc()){

echo "<div class='noti-card'>";

echo "<p><b>Message:</b> ".$row['message']."</p>";

if(!empty($row['event_title'])){
    echo "<p><b>Event:</b> ".$row['event_title']."</p>";
}

if(!empty($row['event_date'])){
    echo "<p><b>Date:</b> ".$row['event_date']."</p>";
}

/* ✅ IMAGE FIX (IMPORTANT) */
if(!empty($row['event_image'])){

    // DB already contains: event_images/file.jpg
    $imgPath = "admin/" . $row['event_image'];

    echo "
        <img src='$imgPath'
             class='event-img'
             onclick=\"openImage('$imgPath')\">
    ";
}

echo "<div class='time'>".$row['created_at']."</div>";

/* ---------- USER REPLY SYSTEM ---------- */
if($row['user_reply'] == NULL || $edit_id == $row['id']){

    echo "<form method='post'>";
    echo "<input type='hidden' name='noti_id' value='".$row['id']."'>";

    $old = isset($row['user_reply_msg']) ? $row['user_reply_msg'] : '';

    echo "<textarea name='reply_msg' required>".$old."</textarea>";
    echo "<button class='btn btn-yes' name='reply' value='yes'>Send Reply</button>";
    echo "</form>";

}else{

    echo "<div style='margin-top:10px;background:#0a3;padding:10px;border-radius:8px;'>";
    echo "<b>Your Reply:</b><br>";
    echo "<small>".$row['user_reply_msg']."</small>";
    echo "</div>";

    echo "<br><a href='?edit=".$row['id']."' class='btn btn-edit'>Edit Reply</a>";
}

echo "</div>";
}
}else{
echo "No notifications";
}
?>

<!-- IMAGE POPUP -->
<div id="imgModal">
    <span class="closeBtn" onclick="closeImage()">✖</span>
    <img id="modalImg">
</div>

<script>
function openImage(src){
    document.getElementById("modalImg").src = src;
    document.getElementById("imgModal").style.display="flex";
}
function closeImage(){
    document.getElementById("imgModal").style.display="none";
}
</script>

</body>
</html>