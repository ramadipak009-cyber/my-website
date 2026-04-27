<?php session_start(); ?>

<link rel="stylesheet" href="style.css">

<h2>Checkout 💳</h2>

<form action="track.php" method="POST" class="container">
    <input type="text" name="name" placeholder="Your Name" required><br><br>
    <input type="text" name="address" placeholder="Address" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>

    <button type="submit" class="btn">Place Order</button>
</form>