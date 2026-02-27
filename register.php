<?php
include("./config/db.php");

$message = "";

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO users(name,email,phone,password)
            VALUES('$name','$email','$phone','$password')";

    if ($conn->query($sql)) {
        $message ="<p class='success'>Registration successful 🎉</p>";
    } else {
        $message ="<p class='error'>Email already exists ❌</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family:'Segoe UI', sans-serif;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#141e30,#243b55);
        }

        .container{
            width:100%;
            max-width:400px;
            padding:20px;
        }

        .card{
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            padding:35px;
            border-radius:20px;
            box-shadow:0 8px 25px rgba(0,0,0,0.4);
            color:#fff;
            animation:fadeIn 0.8s ease-in-out;
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            font-weight:600;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:none;
            border-radius:8px;
            outline:none;
            background:rgba(255,255,255,0.15);
            color:#fff;
            font-size:14px;
        }

        input::placeholder{
            color:#ddd;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:linear-gradient(45deg,#00f2ff,#4facfe);
            color:#000;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            transform:translateY(-3px);
            box-shadow:0 5px 15px rgba(0,242,255,0.4);
        }

        .success{
            background:rgba(0,255,0,0.2);
            padding:8px;
            border-radius:6px;
            text-align:center;
            margin-bottom:15px;
        }

        .error{
            background:rgba(255,0,0,0.2);
            padding:8px;
            border-radius:6px;
            text-align:center;
            margin-bottom:15px;
        }

        p{
            text-align:center;
            font-size:14px;
            margin-top:15px;
        }

        a{
            color:#00f2ff;
            text-decoration:none;
        }

        a:hover{
            text-decoration:underline;
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(20px);}
            to{opacity:1; transform:translateY(0);}
        }

        @media(max-width:480px){
            .card{
                padding:25px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Create Account 🚀</h2>

        <?= $message ?>

        <form method="post">
            <input type="text" name="name" placeholder="Enter Name" required>
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="text" name="phone" placeholder="Enter Phone" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="register">Register</button>
        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>
    </div>
</div>

</body>
</html>