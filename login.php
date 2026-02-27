<?php
session_start();
include("./config/db.php");

$message = "";

if (isset($_POST['login'])) {

    $input = trim($_POST['email']);   // Email or Username
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $input);
    $stmt->execute();
    $adminRes = $stmt->get_result();

    if ($adminRes->num_rows == 1) {

        $admin = $adminRes->fetch_assoc();

        if ($password === $admin['password']) {

            $_SESSION['admin'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: ./admin/dashboard.php");
            exit();
        } else {
            $message = "<p class='error'>Wrong Password ❌</p>";
        }

    } else {

        $stmt2 = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt2->bind_param("s", $input);
        $stmt2->execute();
        $userRes = $stmt2->get_result();

        if ($userRes->num_rows == 1) {

            $user = $userRes->fetch_assoc();

            if (md5($password) == $user['password']) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                header("Location: index.php");
                exit();
            } else {
                $message = "<p class='error'>Wrong Password ❌</p>";
            }

        } else {
            $message = "<p class='error'>User / Admin not found ❌</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;

    /* Animated Background Image */
    background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb') no-repeat center center/cover;
}

/* Dark overlay */
body::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    backdrop-filter:blur(4px);
    z-index:0;
}

/* Floating animation circles */
body::after{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    background:radial-gradient(circle at 20% 30%, rgba(255,0,150,0.3), transparent 40%),
               radial-gradient(circle at 80% 70%, rgba(0,200,255,0.3), transparent 40%);
    animation:moveBg 12s linear infinite alternate;
    z-index:0;
}

@keyframes moveBg{
    from{transform:translate(-10%, -10%) rotate(0deg);}
    to{transform:translate(10%, 10%) rotate(10deg);}
}

/* CARD */
.card{
    position:relative;
    z-index:1;
    width:350px;
    padding:35px;
    border-radius:15px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    box-shadow:0 8px 25px rgba(0,0,0,0.4);
    color:#fff;
    animation:fadeIn 0.8s ease-in-out;
}

.card h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:1px;
}

/* INPUTS */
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

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:linear-gradient(45deg,#ff416c,#ff4b2b);
    color:#fff;
    font-size:15px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 5px 15px rgba(255,75,43,0.4);
}

/* ERROR */
.error{
    background:rgba(255,0,0,0.2);
    padding:8px;
    border-radius:6px;
    text-align:center;
    margin-bottom:15px;
}

/* REGISTER LINK */
.register{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.register a{
    color:#00f2ff;
    text-decoration:none;
}

.register a:hover{
    text-decoration:underline;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:400px){
    .card{
        width:90%;
        padding:25px;
    }
}
</style>
</head>
<body>

<div class="card">

<h2>Welcome Back 👋</h2>

<?= $message ?>

<form method="post">
    <input type="text" name="email" placeholder="Email / Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login 🚀</button>
</form>

<div class="register">
New user? <a href="register.php">Register here</a>
</div>

</div>

</body>
</html>