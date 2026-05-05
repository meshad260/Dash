<?php
include "ad_db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Get user by username only
    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Verify hashed password
        if (password_verify($pass, $row['password'])) {

            $message = "Login Successful";
            session_start();
$_SESSION['username'] = $user;
header("Location: admin.php");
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
    <title>Admin Login</title>
    <link rel="stylesheet" href="ad_login.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <h2>Admin Login</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
                 <?php if($message): ?>
                <p class="msg"><?php echo $message; ?></p>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
