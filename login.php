<?php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $stmt = $conn->prepare("SELECT password FROM user WHERE username=?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($db_password);
    if ($stmt->fetch()) {
        if ($password === $db_password) { // For security, use password_verify with hash in production!
            $_SESSION['username'] = $username;
            $redirect = $_GET['redirect'] ?? "index.php";
            header("Location: $redirect");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "User not found.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Electronic Store</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<div class="split-left">
    <div class="login-content">
        <h2>Welcome back</h2>
        <p>Please enter your details</p>
        <?php if($error) echo "<p style='color:crimson;text-align:center;'>$error</p>"; ?>
        <form method="POST" action="login.php<?php if(isset($_GET['redirect'])) echo '?redirect='.urlencode($_GET['redirect']); ?>">
            <label>UserName</label><br />
            <input type="text" name="username" required /><br />
            <label>Password</label><br />
            <input type="password" name="password" required /><br />
            <div class="row">
                <input type="checkbox" name="remember" /> Remember for 30 days
            </div><br />
            <button class="btn" type="submit">Sign in</button>
        </form>
        <p>Don't have an account? <a href="register.php">Sign up</a></p>
    </div>
</div>
<div class="split-right">
    <div class="illustration"></div>
</div>
</body>
</html>
