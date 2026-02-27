<?php
session_start();
include("./config/db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['update'])) {
    $name  = $_POST['name'];
    $phone = $_POST['phone'];

    $conn->query("UPDATE users SET name='$name', phone='$phone' WHERE id='$user_id'");
    header("Location: profile.php");
    exit();
}

$res = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family:'Segoe UI', sans-serif;
            background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            color:#fff;
        }

        .edit-container{
            width:100%;
            max-width:500px;
            padding:20px;
        }

        .edit-card{
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 25px rgba(0,0,0,0.4);
            animation:fadeIn 0.8s ease-in-out;
        }

        .edit-card h2{
            text-align:center;
            margin-bottom:30px;
            font-weight:600;
        }

        label{
            font-weight:600;
            display:block;
            margin-bottom:8px;
            color:#00f2ff;
        }

        input{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            margin-bottom:20px;
            font-size:14px;
            background:rgba(255,255,255,0.15);
            color:#fff;
            outline:none;
        }

        input:focus{
            box-shadow:0 0 8px rgba(0,242,255,0.6);
        }

        .btn-group{
            text-align:center;
            margin-top:15px;
        }

        .btn{
            display:inline-block;
            padding:12px 24px;
            border-radius:25px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
            margin:6px;
            border:none;
            cursor:pointer;
            transition:.3s;
        }

        .btn-update{
            background:linear-gradient(45deg,#28a745,#5aff9c);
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
            .edit-card{
                padding:25px;
            }
        }
    </style>
</head>
<body>

<div class="edit-container">
    <div class="edit-card">

        <h2>Edit Profile ✏</h2>

        <form method="post">

            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>

            <div class="btn-group">
                <button type="submit" name="update" class="btn btn-update">Update</button>
                <a href="profile.php" class="btn btn-back">Back</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>