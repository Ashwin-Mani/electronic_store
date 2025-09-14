<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit;
}
include 'db.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);

    // File upload logic
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = 'assets/images/';
        $imageName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $imageName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $error = "Failed to upload image.";
        }
    }

    if (!$error) {
$stmt = $conn->prepare("INSERT INTO product (name, price, description, stock, image) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    die("MySQL Prepare failed: " . $conn->error);
}
$stmt->bind_param('sdsis', $name, $price, $description, $stock, $imageName);

        if ($stmt->execute()) {
            $success = "Product added successfully!";
        } else {
            $error = "Database error.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login-content textarea { width:98%; min-height:80px; }
    </style>
</head>
<body>
<div class="split-left">
    <div class="login-content">
        <h2>Add Product</h2>
        <?php if ($error) echo "<p style='color:crimson;'>$error</p>"; ?>
        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Product Name</label><br>
            <input type="text" name="name" required><br>
            <label>Price</label><br>
            <input type="number" name="price" step="0.01" required><br>
            <label>Description</label><br>
            <textarea name="description" required></textarea><br>
            <label>Stock</label><br>
            <input type="number" name="stock" required><br>
            <label>Image</label><br>
            <input type="file" name="image" accept="image/*" required><br><br>
            <button class="btn" type="submit">Add Product</button>
        </form>
        <br><a href="logout.php">Logout</a>
    </div>
</div>
<div class="split-right">
    <div class="illustration"></div>
</div>
</body>
</html>
