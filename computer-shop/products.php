<?php

include("db.php");
include("header.php");

$sql = "SELECT * FROM products";

$stmt = $conn->query($sql);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2>Our Products</h2>

<div class="products">

<?php foreach($products as $product): ?>

<div class="card">
 <img src="keyboard.jpg" width="500">
    
    <img src="Image.jpg" width="500">

    <h3><?php echo $product['name']; ?></h3>

    <p>$<?php echo $product['price']; ?></p>

    <button>Buy Now</button>

</div>

<?php endforeach; ?>

</div>

<?php include("footer.php"); ?>