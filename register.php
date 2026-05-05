<?php

$conn = mysqli_connect("localhost", "root", "", "login_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username already exists!'); window.location='register.php';</script>";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {

        // Redirect to login page
        header("Location: login.php");
        exit();

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="register-container">

    <!-- LEFT SIDE -->
    <div class="left-side">
        <h1>Join Us Today</h1>
        <p>
            Create your account to access exclusive features, manage orders,
            and enjoy a seamless shopping experience.
        </p>
    </div>

    <!-- RIGHT SIDE FORM -->
    <div class="right-side">
        <div class="form-box">
            <h2>Create Account</h2>

            <form method="POST">
                
    <div class="input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="username" placeholder="Username" required>
    </div>

    <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit" class="btn">Create Account</button>

    <p class="login-link">
        Already have an account? 
        <a href="login.php">Login</a>
    </p>

</form>

        </div>
    </div>

</div>

</body>
</html>
