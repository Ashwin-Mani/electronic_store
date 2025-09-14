<?php
session_start();
include 'db.php';

// Capture search term
$searchTerm = trim($_GET['search'] ?? '');

if ($searchTerm !== "") {
    $likeTerm = "%" . $searchTerm . "%";
    $stmt = $conn->prepare("SELECT id, name, price, image, description, stock FROM product WHERE name LIKE ? OR description LIKE ?");
    $stmt->bind_param('ss', $likeTerm, $likeTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, name, price, image, description, stock FROM product");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ElectroStore - Products</title>
    <link rel="stylesheet" href="assets/css/product-cards.css">
</head>
<body>
<header>
  <div class="header-content">
    <div class="logo">
      <span class="logo-ico">&#9889;</span>
      <span class="logo-label">ElectronicStore</span>
    </div>
    <form class="search-bar" method="get" action="index.php">
      <input
        type="search"
        name="search"
        placeholder="Search electronics..."
        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
      />
      <button type="submit" class="search-btn">Search</button>
    </form>
    <div class="header-actions">
      <a href="cart.php" class="cart-ico" title="Cart">
         🛒
      </a>
      <?php if (isset($_SESSION['username'])): ?>
        <a href="logout.php" class="logout-btn">Logout</a>
      <?php else: ?>
        <a href="login.php" class="login-btn">Login</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="container">
    <h1 style="text-align:center; margin: 20px 0; color:#e0dff7; font-weight:800;">
        <?php echo $searchTerm ? "Search results for '".htmlspecialchars($searchTerm)."'" : "All Products"; ?>
    </h1>
    <div class="card-grid">
    <?php
    if ($result && $result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            echo '<div class="product-card">';
            echo '<img src="assets/images/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '" class="product-image">';
            echo '<div class="product-card-body">';
            echo '<h3 class="product-head">' . htmlspecialchars($product['name']) . '</h3>';
            echo '<div class="product-desc">' . htmlspecialchars($product['description']) . '</div>';
            echo '<span class="product-price">₹' . htmlspecialchars($product['price']) . '</span>';
            echo '<span class="product-stock">' . intval($product['stock']) . ' in stock</span>';
            echo '<a class="view-btn" href="product_detail.php?id=' . $product['id'] . '">View Details</a>';
            echo '</div></div>';
        }
    } else {
        echo '<p style="text-align:center; color:#bbb9f7; font-size:1.2rem; margin-top:60px;">No products found. Try another search.</p>';
    }
    ?>
    </div>
</div>
</body>
</html>
