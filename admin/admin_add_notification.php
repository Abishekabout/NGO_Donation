<?php
include("../config/db.php");

$msg = "";

if(isset($_POST['send'])){

    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);

    // Image Upload
    $event_image = "";
    if(isset($_FILES['event_image']) && $_FILES['event_image']['name'] != ""){
        $image_name = time() . "_" . $_FILES['event_image']['name'];
        $tmp = $_FILES['event_image']['tmp_name'];
        $upload_path = "event_images/" . $image_name;

        if(!is_dir("event_images")){
            mkdir("event_images");
        }

        move_uploaded_file($tmp, $upload_path);
        $event_image = $upload_path;
    }

    $sql = "INSERT INTO notifications (user_id, message, event_title, event_date, event_image) 
            VALUES (NULL, '$message', '$event_title', '$event_date', '$event_image')";

    if($conn->query($sql)){
        $msg = "<p class='success'> Notification saved successfully</p>";
    } else {
        $msg = "<p class='error'> Error: ".$conn->error."</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Send Notification</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(-45deg,#0f2027,#203a43,#2c5364,#1c92d2);
    background-size:400% 400%;
    animation:gradientMove 10s ease infinite;
}

.card{
    width:450px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    box-shadow:0 25px 50px rgba(0,0,0,0.5);
    color:#fff;
    position:relative;
    overflow:hidden;
    animation:fadeIn 0.8s ease-in-out;
}

.card::before{
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    background:linear-gradient(to right,#00c6ff,#0072ff);
    border-radius:50%;
    top:-50px;
    right:-50px;
    opacity:0.3;
}

h3{
    text-align:center;
    margin-bottom:25px;
    font-weight:700;
    font-size:22px;
    letter-spacing:1px;
}

textarea, input[type="text"], input[type="date"], input[type="file"]{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:none;
    outline:none;
    font-size:14px;
    margin-top:10px;
    transition:0.3s;
}

textarea{
    height:110px;
    resize:none;
}

textarea:focus, input:focus{
    box-shadow:0 0 12px #00c6ff;
    transform:scale(1.02);
}

button{
    width:100%;
    margin-top:18px;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(to right,#00c6ff,#0072ff);
    color:#fff;
    font-weight:600;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.08);
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

.link{
    display:block;
    text-align:center;
    margin-top:18px;
    color:#00c6ff;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.link:hover{
    color:#fff;
    letter-spacing:1px;
}

.success{
    color:#00ffae;
    font-weight:600;
    margin-bottom:10px;
}

.error{
    color:#ff4d4d;
    font-weight:600;
    margin-bottom:10px;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(25px);}
    to{opacity:1;transform:translateY(0);}
}

@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}
</style>
</head>
<body>

<div class="card">
<h3>Send Notification / Event Invite</h3>

<?= $msg ?>

<form method="post" enctype="multipart/form-data">

    <textarea name="message" placeholder="Enter notification message..." required></textarea>

    <input type="text" name="event_title" placeholder="Event Title (Optional)">

    <input type="date" name="event_date">

    <input type="file" name="event_image">

    <button name="send">Send Notification</button>

    <a class="link" href="read.php">View User Replies</a>
</form>

</div>

</body>
</html>