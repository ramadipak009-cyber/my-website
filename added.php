<?php
$name = $_GET['name'];
?>

<link rel="stylesheet" href="style.css">

<div class="container" style="text-align:center; padding:40px;">

  <h2>✅ Added to Cart</h2>
  
  <p><b><?php echo $name; ?></b> has been added to your cart.</p>

  <div style="margin-top:20px;">
    <a href="index.php" class="btn">← Continue Shopping</a>
    <a href="cart.php" class="btn">🛒 View Cart</a>
  </div>

</div>