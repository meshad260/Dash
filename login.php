<?php
session_start();
include "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($pass, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];        // 🔥 important
            $_SESSION['username'] = $row['username'];

            header("Location: dashboard.php?page=account.php");
            exit();

        } else {
            $message = "Invalid User ID or Password";
        }

    } else {
        $message = "Invalid User ID or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="background">
    <div class="login-box">

        <div class="logo-section">
            <img src="rca-logo.png">
        </div>

        <form method="post">
            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" name="username" placeholder="User Name / ID" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="options">
                <label><input type="checkbox"> Stay signed in</label>
                <a href="#">Forgot User ID or Password?</a>
            </div>

            <button class="login-btn">LOGIN</button>

            <div class="register">
                Not registered yet? <a href="register.php">Create your account</a>
            </div>

            <?php if($message): ?>
                <p class="msg"><?php echo $message; ?></p>
            <?php endif; ?>
        </form>

    </div>
</div>

</body>
</html>
