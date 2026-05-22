<?php
session_start();
include 'db.php';

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<style>
body{
    font-family:Arial;
    background:#111;
    color:white;
    text-align:center;
    padding:50px;
}
.box{
    width:500px;
    margin:auto;
    background:rgba(255,255,255,.12);
    padding:30px;
    border-radius:20px;
}
button{
    width:100%;
    padding:12px;
    background:white;
    color:black;
    border:none;
    border-radius:10px;
}
</style>
</head>
<body>

<div class="box">
<h1>Your Cart</h1>

<?php
if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
    foreach($_SESSION['cart'] as $product){
        echo "<p>{$product['item']} - $".$product['price']."</p>";
        $total += $product['price'];
    }

    echo "<h2>Total: $$total</h2>";
?>
<a href="checkout.php"><button>Checkout</button></a>
<?php
}else{
    echo "<p>Your cart is empty.</p>";
}
?>

</div>

</body>
</html>