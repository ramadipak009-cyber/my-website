<?php session_start(); ?>

<link rel="stylesheet" href="style.css">

<h2>Your Cart 🛒</h2>

<div class="container">

<?php
$total = 0;

if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $id => $item){
        $subtotal = $item['price'] * $item['qty'];
        $total += $subtotal;
?>

<div class="card">
    <img src="<?php echo $item['image']; ?>" width="80">
    <h3><?php echo $item['name']; ?></h3>
    <p>Qty: <?php echo $item['qty']; ?></p>
    <p>Rs <?php echo $subtotal; ?></p>
</div>

<?php }} else { ?>
<p>Cart is empty 😢</p>
<?php } ?>

<h3>Total: Rs <?php echo $total; ?></h3>

<a href="checkout.php" class="btn">Proceed to Checkout</a>

</div>