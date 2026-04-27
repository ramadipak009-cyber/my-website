<?php
session_start();
$conn = new mysqli("localhost","root","","coffee_store");
$result = $conn->query("SELECT * FROM coffee");
?>

<link rel="stylesheet" href="style.css">

<!-- Navbar -->
<header class="navbar">
  <div class="nav-left">
    <!-- Replace with actual image file -->
    <img src="https://img.freepik.com/premium-vector/coffee-logo-tea-logo-vector-design_1023431-474.jpg" class="logo-img">
    <div class="logo-text">
      Gaule <span>Coffee House</span>
    </div>
  </div>

  <a href="cart.php" class="cart">🛒</a>
</header>

<!-- Hero -->
<section class="hero">
  <h1>Welcome to Gaule Coffee House ☕</h1>
  <p>Crafted coffee. Cozy moments. Just for you.</p>
</section>

<!-- Products -->
<main class="container">
  <div class="grid">
  <?php while($row=$result->fetch_assoc()){ ?>
    <div class="card">
      <img src="<?php echo $row['image']; ?>">

      <div class="card-body">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>

        <div class="card-footer">
          <span>Rs <?php echo $row['price']; ?></span>
          <a href="add_cart.php?id=<?php echo $row['id']; ?>" class="btn">Add</a>
        </div>
      </div>
    </div>
  <?php } ?>
  </div>
</main>
<script id="u8k2zm">
function addToCart(id) {
  fetch("add_cart.php?id=" + id)
    .then(response => response.text())
    .then(data => {
      showToast("☕ Item added to cart!");
    });
}

function showToast(message) {
  let toast = document.createElement("div");
  toast.className = "toast";
  toast.innerText = message;

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.classList.add("show");
  }, 100);

  setTimeout(() => {
    toast.remove();
  }, 3000);
}
</script>