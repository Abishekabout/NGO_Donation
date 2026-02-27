<?php
session_start();
include("./config/db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            padding:0;
            font-family:'Segoe UI', sans-serif;
            background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            color:#fff;
        }

        .profile-container{
            width:100%;
            max-width:500px;
            padding:20px;
        }

        .profile-card{
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 25px rgba(0,0,0,0.4);
            animation:fadeIn 0.8s ease-in-out;
        }

        .profile-card h2{
            text-align:center;
            margin-bottom:30px;
            font-weight:600;
            letter-spacing:1px;
        }

        .profile-info{
            font-size:15px;
            margin-bottom:18px;
            padding:12px 15px;
            border-radius:10px;
            background:rgba(255,255,255,0.08);
        }

        .profile-info b{
            color:#00f2ff;
        }

        .btn-group{
            text-align:center;
            margin-top:30px;
        }

        .btn{
            display:inline-block;
            padding:12px 22px;
            margin:6px;
            text-decoration:none;
            border-radius:25px;
            font-size:14px;
            font-weight:600;
            transition:.3s;
        }

        .btn-edit{
            background:linear-gradient(45deg,#007bff,#00f2ff);
            color:#000;
        }

        .btn-back{
            background:linear-gradient(45deg,#ff416c,#ff4b2b);
            color:#fff;
        }

        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(20px);}
            to{opacity:1; transform:translateY(0);}
        }

        @media(max-width:480px){
            .profile-card{
                padding:25px;
            }
        }
    </style>
</head>
<body>

<div class="profile-container">
    <div class="profile-card">

        <h2>My Profile 👤</h2>

        <p class="profile-info"><b>Name:</b> <?= htmlspecialchars($user['name']) ?></p>
        <p class="profile-info"><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
        <p class="profile-info"><b>Phone:</b> <?= htmlspecialchars($user['phone']) ?></p>

        <div class="btn-group">
            <a href="edit_profile.php" class="btn btn-edit"> Edit Profile</a>
            <a href="index.php" class="btn btn-back"> Back</a>
        </div>

    </div>
</div>

</body>
</html>