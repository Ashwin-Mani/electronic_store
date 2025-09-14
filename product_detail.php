<?php
session_start();
include 'db.php';

// Require login
if (!isset($_SESSION['username'])) {
    header("Location: login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Invalid product");

$sql = "SELECT id, name, price, description, stock, image FROM product WHERE id=$id";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("Product not found");
$product = $result->fetch_assoc();

$success_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['buy'])) {
        if ($product['stock'] > 0) {
            $newStock = $product['stock'] - 1;
            $conn->query("UPDATE product SET stock=$newStock WHERE id=$id");
            $success_message = "Thank you for your purchase!";
            $product['stock'] = $newStock;
        }
    }
    
    if (isset($_POST['add_cart'])) {
        $cart = $_SESSION['cart'] ?? [];
        // If product already in cart, increase count, else add with qty 1
        if (isset($cart[$product['id']])) {
            $cart[$product['id']] += 1;
        } else {
            $cart[$product['id']] = 1;
        }
        $_SESSION['cart'] = $cart;
        $success_message = "Added to cart!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($product['name']); ?> - Details</title>
    <link rel="stylesheet" href="assets/css/product-cards.css">
</head>
<body>
<div class="details-panel">
    <?php if ($success_message): ?>
        <div class="success-msg"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>
    <img src="assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <h2 style="margin:0 0 10px 0"><?= htmlspecialchars($product['name']) ?></h2>
    <div style="margin-bottom: 12px; color:#b1b1ce"><?= htmlspecialchars($product['description']) ?></div>
    <div>
        <span style="font-size:1.24rem;font-weight:bold;color:#9b8eff;">
            ₹<?= htmlspecialchars($product['price']) ?>
        </span>
        <span style="float:right; font-size:1rem; color:#aaa8c8;"><?= intval($product['stock']) ?> in stock</span>
    </div>
    <form method="post" class="btn-row">
        <button type="submit" class="d-btn" name="add_cart">&#128722; Add to Cart</button>
        <button type="submit" class="d-btn buy" name="buy">&#128179; Buy</button>
        <a class="d-btn back" href="index.php">Back to Products</a>
    </form>
</div>
</body>
</html>
