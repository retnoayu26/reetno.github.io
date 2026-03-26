<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins', sans-serif;
}

body{
min-height:100vh;
background: linear-gradient(
135deg,
#0f172a,
#1d4ed8,
#0ea5a4,
#22d3ee
);
color:white;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 40px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
border-bottom:1px solid rgba(255,255,255,0.2);
}

.navbar h2{
font-weight:600;
}

.navbar button{
padding:8px 16px;
border:none;
border-radius:8px;
background:white;
color:#0f172a;
cursor:pointer;
}

.container{
padding:40px;
}

.welcome{
margin-bottom:30px;
animation:fadeIn 1s ease;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
gap:20px;
}

.card{
padding:20px;
border-radius:15px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
border:1px solid rgba(255,255,255,0.3);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card h3{
margin-bottom:10px;
}

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}
</style>
</head>

<body>

<div class="navbar">
<h2>My Dashboard</h2>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

<div class="container">

<div class="welcome">
<h1>Welcome 👋 <?php echo $_SESSION["username"]; ?></h1>
<p>Selamat datang di dashboard kamu</p>
</div>

<div class="cards">

<div class="card">
<h3>Profile</h3>
</div>

<div class="card">
<h3>Data</h3>
</div>

<div class="card">
<h3>Settings</h3>
</div>

<div class="card">
<h3>Reports</h3>
</div>

</div>

</div>

</body>
</html>