<?php
session_start();
include 'db.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm   = trim($_POST['confirm_password'] ?? '');
    if(!$username || !$password || !$confirm) {
        $error = "All fields required!";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM user WHERE username=?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO user(username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $password); // Use password_hash in production!
            if ($stmt->execute()) {
                $success = "Registration successful! <a href='login.php'>Login</a>";
            } else {
                $error = "Registration failed.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Sign Up - Electronic Store</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<div class="split-left">
    <div class="login-content">
        <h2>Create your account</h2>
        <?php
            if($error) echo "<p style='color:crimson;text-align:center;'>$error</p>";
            if($success) echo "<p style='color:green;text-align:center;'>$success</p>";
        ?>
        <form method="POST" action="register.php">
            <label>UserName</label><br />
            <input type="text" name="username" required /><br />
            <label>Password</label><br />
            <input type="password" name="password" required /><br />
            <label>Confirm Password</label><br />
            <input type="password" name="confirm_password" required /><br />
            <button class="btn" type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="login.php">Sign in</a></p>
    </div>
</div>
<div class="split-right">
    <div class="illustration"></div>
</div>
</body>
</html>
