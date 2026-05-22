<?php
session_start();
include 'db.php';

$total = 0;

/* CALCULATE TOTAL */
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $product){
        $total += $product['price'];
    }
}

/* PLACE ORDER */
if(isset($_POST['checkout'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    $sql = "INSERT INTO orders (username, total)
            VALUES ('$username', '$total')";

    if(mysqli_query($conn, $sql)){
        unset($_SESSION['cart']);

        echo "<script>
            alert('Order placed successfully!');
            window.location='Apparel_front.html';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout | Miguel's Apparel</title>
<style>
body{
    font-family:Arial;
    background:#111;
    color:white;
    text-align:center;
    padding:80px;
}

.box{
    background:rgba(255,255,255,.12);
    padding:30px;
    border-radius:20px;
    width:500px;
    margin:auto;
}

input,button{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
}

input{
    background:white;
}

button{
    background:white;
    color:black;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#ddd;
}

.item{
    text-align:left;
    margin:8px 0;
    padding:10px;
    background:rgba(255,255,255,.08);
    border-radius:10px;
}
</style>
</head>
<body>

<div class="box">
    <h1>Checkout</h1>

    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

        <h3>Your Items</h3>

        <?php foreach($_SESSION['cart'] as $product): ?>
            <div class="item">
                <?php echo $product['item']; ?> - $<?php echo $product['price']; ?>
            </div>
        <?php endforeach; ?>

        <h2>Total: $<?php echo $total; ?></h2>

        <form method="POST">

<input type="text" name="username" placeholder="Your Name" required>

<input type="text" name="address" placeholder="Your Address" required>

<button name="checkout">Place Order</button>

</form>

    <?php else: ?>
        <p>Your cart is empty.</p>
        <a href="Apparel_front.html">
            <button>Back to the Apparel_front</button>
        </a>
    <?php endif; ?>

</div>

</body>
</html>