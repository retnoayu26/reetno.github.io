<?php
session_start();

$user_benar = "admin";
$pass_benar = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $user_benar && $password === $pass_benar) {
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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
background: linear-gradient(
135deg,
#0f172a,
#1d4ed8,
#0ea5a4,
#22d3ee
);
}

.login-box{
width:380px;
padding:40px;
border-radius:20px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,0.3);
box-shadow:0 15px 35px rgba(0,0,0,0.25);
color:white;
animation:loginFade 0.8s ease;
}

@keyframes loginFade{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.login-box h2{
text-align:center;
margin-bottom:30px;
font-weight:600;
}

.input-group{
margin-bottom:18px;
}

.input-group label{
font-size:14px;
}

.input-group input{
width:100%;
padding:12px;
margin-top:6px;
border:none;
border-radius:10px;
background:rgba(255,255,255,0.25);
color:white;
outline:none;
transition:0.3s;
}

.input-group input:focus{
background:rgba(255,255,255,0.35);
}

.input-group input::placeholder{
color:#e5e7eb;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:12px;
background:white;
color:#0f172a;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 8px 15px rgba(0,0,0,0.2);
}

.extra{
text-align:center;
margin-top:18px;
font-size:13px;
}

.extra a{
color:white;
text-decoration:none;
}

.extra a:hover{
text-decoration:underline;
}
</style>
</head>

<body>

<div class="login-box">

<h2>Login</h2>

<form method="POST">

<div class="input-group">
<label>Username</label>
<input type="text" name="username" placeholder="Enter your username" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter your password" required>
</div>

<button type="submit">Sign In</button>

<div class="extra">
Don't have an account? <a href="#">Register</a>
</div>

</form>

</div>

</body>
</html>