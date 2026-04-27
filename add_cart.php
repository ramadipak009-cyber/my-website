<?php
session_start();
$conn = new mysqli("localhost","root","","coffee_store");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM coffee WHERE id=$id");
$product = $result->fetch_assoc();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]['qty']++;
} else {
    $_SESSION['cart'][$id] = [
        "name" => $product['name'],
        "price" => $product['price'],
        "image" => $product['image'],
        "qty" => 1
    ];
}

// Redirect to confirmation page
header("Location: added.php?name=" . urlencode($product['name']));
?>