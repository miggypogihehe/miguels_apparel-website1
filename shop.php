<?php
session_start();
include 'db.php';

/* ADD TO CART */
if(isset($_GET['add'])){
    $item = $_GET['item'];
    $price = $_GET['price'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = [
        'item' => $item,
        'price' => $price
    ];

    header("Location: shop.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Miguel's Apparel - Shop</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#111;
    color:white;
}
.container{
    padding:40px;
    text-align:center;
}
.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    max-width:1600px;
    margin:auto;
}
.card{
    background:rgba(255,255,255,.12);
    padding:20px;
    border-radius:20px;
    transition:.3s;
}
.card:hover{
    transform:scale(1.05);
}
.card img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:15px;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#222;
    color:white;
    cursor:pointer;
}
button:hover{
    background:#333;
}
.cart-btn{
    display:inline-block;
    margin-bottom:30px;
    padding:15px 30px;
    background:white;
    color:black;
    text-decoration:none;
    border-radius:10px;
}
</style>
</head>
<body>

<div class="container">
<h1>Miguel's Apparel Luxury Collection</h1>

<a class="cart-btn" href="cart.php">
View Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
</a>

<div class="products">

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQWL5xsucCpsHiyNz2mh8y6m2BFiDwP72wSQ&s">
<h2>DBTK Shirt</h2>
<p>$45</p>
<a href="?add=1&item=DBTK Shirt&price=45"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrnK8IoS7TkTY--nQj9nX4TMkB8C659wzAKg&s">
<h2>Chrome Hearts Hoodie</h2>
<p>$250</p>
<a href="?add=1&item=Chrome Hearts Hoodie&price=250"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzhWupFBKRDqi8IdvKnIfzIgEOzFeR_1Wv_w&s">
<h2>Nike Air Force 1</h2>
<p>$120</p>
<a href="?add=1&item=Nike Air Force 1&price=120"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvCjRPL25Q5Tmvob8gPBl9kNPsQn5AR7cXsA&s">
<h2>Balenciaga Triple S</h2>
<p>$890</p>
<a href="?add=1&item=Balenciaga Triple S&price=890"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQZ8HBa4xx7uRrsR1pwGRbUfM0ex-onb1FePA&s">
<h2>Saint Laurent Jeans</h2>
<p>$90</p>
<a href="?add=1&item=Balenciaga Triple S&price=890"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://www.fashiola.ph/product-list/62511734.webp">
<h2>Prada Premmium shirt</h2>
<p>$500</p>
<a href="?add=1&item=Prada Premmium shirt&price=500"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://scene7.zumiez.com/is/image/zumiez/product_main_medium/Dickies-Thomasville-Relaxed-Fit-Chambray-Light-Blue-Denim-Jeans-_386173-alt6-US.jpg">
<h2>Dickies Denim Jeans</h2>
<p>$89</p>
<a href="?add=1&item=Dickies Denim Jeans&price=89"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQMf33i0a_sIlukOqwCU7Z7mhvlJEw6s1GAzw&s">
<h2>Louis Vuitton Coat</h2>
<p>$170</p>
<a href="?add=1&item=Louis Vuitton Coat&item=&price=170"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://cdn-images.farfetch-contents.com/28/80/64/51/28806451_58066541_1000.jpg">
<h2>Gucci Leather Jacket</h2>
<p>$100</p>
<a href="?add=1&item=Gucci Leather Jacket&price=100"><button>Add to Cart</button></a>
</div>

<div class="card">
<img src="https://static.nike.com/a/images/t_web_pdp_936_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/986bcf87-f594-4ec4-a015-f0d63a78a6ee/NIKE+SB+DUNK+LOW+PRO.png">
<h2>Nike SB dunk</h2>
<p>$90</p>
<a href="?add=1&item=Nike SB dunk&price=90"><button>Add to Cart</button></a>
</div>

</div>
</div>

</body>
</html>