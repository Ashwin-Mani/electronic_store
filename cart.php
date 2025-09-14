<?php
session_start();
include 'db.php';

// Get cart array from session
$cart = $_SESSION['cart'] ?? [];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart - ElectroStore</title>
    <link rel="stylesheet" href="assets/css/product-cards.css">
    <style>
        .cart-table {
            width: 100%;
            margin: 32px 0;
            background: #2f2e63;
            border-radius: 12px;
        }
        .cart-table th, .cart-table td {
            padding: 14px 12px;
            text-align: left;
            color: #e0dff7;
        }
        .cart-table th {
            background: #6f63e7;
        }
        .cart-table td {
            border-bottom: 1px solid #45427a;
        }
        .cart-img {
            width: 70px;
            border-radius: 7px;
            vertical-align: middle;
        }
        .cart-actions {
            margin-top: 24px;
        }
        .btn {
            background: #6f63e7;
            border: none;
            color: white;
            padding: 8px 19px;
            border-radius: 7px;
            cursor: pointer;
            margin-right: 8px;
            font-size: 16px;
        }
        .btn:hover {
            background: #5547c9;
        }
    </style>
</head>
<body>
<header>
    <div class="header-content">
        <div class="logo">
            <span class="logo-ico">&#9889;</span>
            <span class="logo-label">ElectroStore</span>
        </div>
        <div class="header-actions">
            <a href="index.php" class="nav-btn">Products</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="logout.php" class="nav-btn logout-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-btn login-btn">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="container">
    <h1>Your Cart</h1>
    <?php
    if (empty($cart)) {
        echo "<p>Your cart is empty.</p>";
    } else {
        // Prepare for SQL IN clause
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $sql = "SELECT id, name, price, image FROM product WHERE id IN ($ids)";
        $result = $conn->query($sql);

        $total = 0;

        if ($result && $result->num_rows > 0) {
            echo "<table class='cart-table'><tr><th>Product</th><th>Name</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>";
            while ($row = $result->fetch_assoc()) {
                $qty = $cart[$row['id']];
                $subtotal = $qty * $row['price'];
                $total += $subtotal;
                echo "<tr>";
                echo "<td><img class='cart-img' src='assets/images/".htmlspecialchars($row['image'])."' alt=''></td>";
                echo "<td>".htmlspecialchars($row['name'])."</td>";
                echo "<td>₹".htmlspecialchars($row['price'])."</td>";
                echo "<td>$qty</td>";
                echo "<td>₹".number_format($subtotal, 2)."</td>";
                echo "</tr>";
            }
            echo "<tr><th colspan='4' style='text-align:right;'>Total:</th><th style='color:#4ae2b4; font-size:1.2rem;'>₹".number_format($total, 2)."</th></tr>";
            echo "</table>";
            echo "<div class='cart-actions'><a href='index.php' class='btn'>Continue Shopping</a>";
            echo "<a href='#' class='btn'>Checkout (demo!)</a></div>";
        } else {
            echo "<p>Error fetching cart items.</p>";
        }
    }
    ?>
</div>
</body>
</html>
