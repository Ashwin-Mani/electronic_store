<?php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE username=?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($db_password);
    if ($stmt->fetch()) {
        if ($password === $db_password) { // For real apps, use password_hash and password_verify!
            $_SESSION['admin_username'] = $username;
            header("Location: admin_add_product.php");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Admin not found.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Electronic Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="split-left">
    <div class="login-content">
        <h2>Admin Login</h2>
        <?php if($error) echo "<p style='color:crimson;text-align:center;'>$error</p>"; ?>
        <form method="POST">
            <label>Username</label><br>
            <input type="text" name="username" required><br>
            <label>Password</label><br>
            <input type="password" name="password" required><br>
            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</div>
<div class="split-right">
    <div class="illustration"></div>
</div>
</body>
</html>
