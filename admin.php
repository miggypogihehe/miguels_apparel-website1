<?php
session_start();
include 'db.php';

$error = "";

/* LOGIN */
if(isset($_POST['login'])){
    if($_POST['username']=="admin" && $_POST['password']=="admin123"){
        $_SESSION['admin']=true;
        header("Location: admin.php");
        exit();
    } else {
        $error="Invalid login!";
    }
}

/* LOGOUT */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: Apparel_front.html");
    exit();
}

/* DELETE ORDER */
if(isset($_GET['delete_order']) && isset($_SESSION['admin'])){
    $id=intval($_GET['delete_order']);
    mysqli_query($conn,"DELETE FROM orders WHERE id=$id");
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Miguel's Apparel Admin</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#0f0f0f;
    color:white;
}
.sidebar{
    width:220px;
    height:100vh;
    background:#1a1a1a;
    position:fixed;
    padding:20px;
}
.sidebar h2{
    text-align:center;
}
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    margin:10px 0;
    background:#222;
    border-radius:10px;
}
.sidebar a:hover{
    background:#333;
}
.main{
    margin-left:250px;
    padding:30px;
}
.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}
.card{
    flex:1;
    background:#1e1e1e;
    padding:25px;
    border-radius:20px;
    text-align:center;
}
.card h3{
    font-size:30px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#1e1e1e;
    border-radius:20px;
    overflow:hidden;
}
th,td{
    padding:15px;
    border-bottom:1px solid #333;
}
th{
    background:#222;
}
.login-box{
    width:400px;
    margin:120px auto;
    background:#1e1e1e;
    padding:30px;
    border-radius:20px;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:white;
    cursor:pointer;
}
</style>
</head>
<body>

<?php if(!isset($_SESSION['admin'])): ?>

<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

<?php else: ?>

<div class="sidebar">
    <h2>Miguel Admin</h2>
    <a href="#">Dashboard</a>
    <a href="#orders">Orders</a>
    <a href="?logout=1">Logout</a>
</div>

<div class="main">

<?php
$orderCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
$totalSales = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) as total FROM orders"))['total'];
?>

<h1>Dashboard</h1>

<div class="cards">
    <div class="card">
        <p>Total Orders</p>
        <h3><?php echo $orderCount; ?></h3>
    </div>

    <div class="card">
        <p>Total Sales</p>
        <h3>$<?php echo $totalSales ? $totalSales : 0; ?></h3>
    </div>
</div>

<h2 id="orders">Customer Orders</h2>

<table>
<tr>
<th>ID</th>
<th>Customer Name</th>
<th>Total Amount</th>
<th>Order Date</th>
<th>Action</th>
</tr>

<?php
$orders=mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");

while($row=mysqli_fetch_assoc($orders)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['username']}</td>
<td>$ {$row['total']}</td>
<td>{$row['order_date']}</td>
<td><a style='color:red;' href='?delete_order={$row['id']}'>Delete</a></td>
</tr>";
}
?>

</table>

</div>

<?php endif; ?>

</body>
</html>