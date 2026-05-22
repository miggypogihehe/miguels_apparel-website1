<?php
session_start();
include 'db.php';

if(isset($_POST['signup'])){
    $_SESSION['user'] = $_POST['username'];
    $_SESSION['password'] = $_POST['password'];
    header('Location: shop.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Miguel's Apparel - Sign Up</title>
<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url('https://images.unsplash.com/photo-1441986300917-64674bd600d8') no-repeat center center/cover;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.signup-box{
    width:400px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    padding:40px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.4);
    text-align:center;
    color:white;
}

.logo{
    font-size:32px;
    font-weight:bold;
    margin-bottom:10px;
}

.tagline{
    font-size:14px;
    margin-bottom:30px;
    color:#ddd;
}

input{
    width:100%;
    padding:14px;
    margin:12px 0;
    border:none;
    border-radius:12px;
    font-size:16px;
    outline:none;
}

button{
    width:100%;
    padding:14px;
    background:#111;
    color:white;
    border:none;
    border-radius:12px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#333;
    transform:scale(1.03);
}

.fashion-text{
    margin-top:20px;
    font-size:13px;
    color:#ccc;
}
</style>
</head>
<body>

<div class="signup-box">
    <div class="logo">Miguel's Apparel</div>
    <div class="tagline">Create Your Fashion Account</div>

    <form method="POST">
        <input type="text" name="username" placeholder="Create Username" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit" name="signup">Sign Up</button>
    </form>

    <div class="fashion-text">
        Join us and discover premium apparel trends
    </div>
</div>

</body>
</html>