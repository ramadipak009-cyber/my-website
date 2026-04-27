<?php
session_start();

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];

// Simple random order ID
$order_id = rand(1000,9999);

// Clear cart after order
$_SESSION['cart'] = [];
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Thank You, <?php echo $name; ?>! 🎉</h2>
  
  <p>Your order has been placed successfully.</p>
  <p><b>Order ID:</b> #<?php echo $order_id; ?></p>
  
  <p>📍 Delivery to: <?php echo $address; ?></p>
  <p>📞 Contact: <?php echo $phone; ?></p>

  <h3>Status: Preparing your coffee ☕</h3>

  <a href="index.php" class="btn">Back to Home</a>
</div>