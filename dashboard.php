<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if(isset($_GET['cancel'])){

$id = $_GET['cancel'];

mysqli_query($conn,
"UPDATE orders SET status='cancelled_user' WHERE id='$id'");
}
/* DEFINE USER FIRST */
$user_id = (int) $_SESSION['user_id'];

$page = $_GET['page'] ?? 'dashboard.php';

/* FETCH USER */
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'")
);

/* UNREAD COUNT */
$unread = 0;
$unread_query = mysqli_query($conn,
"SELECT COUNT(*) as total
 FROM notifications
 WHERE user_id='$user_id' AND is_read=0");

if ($unread_query) {
    $row_unread = mysqli_fetch_assoc($unread_query);
    $unread = $row_unread['total'];
}

/* LATEST UNREAD */
$latest = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM notifications
 WHERE user_id='$user_id'
 AND is_read=0
 ORDER BY id DESC
 LIMIT 1")
);

/* CART COUNT */
$count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst(str_replace('.php','',$page)) ?></title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<?php if($latest): ?>
<div class="popup-notify" id="notifyPopup">

<strong><?php echo $latest['title']; ?></strong>
<p><?php echo $latest['message']; ?></p>

<a href="dashboard.php?page=notification.php&read=<?php echo $latest['id']; ?>">
OK
</a>

</div>
<?php endif; ?>


    <div class="cursor-dot"></div>
    <div class="cursor-ring"></div>



<div class="app">

    <!-- SIDEBAR (SAME IN ALL FILES) -->
    <aside class="sidebar">
        <h2 class="logo">Dash</h2>

        <p class="menu-title">MAIN MENU</p>
        <ul class="nav">
            <li class="nav-link <?= ($page=='dashboard.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=dashboard.php'">Dashboard</li>

            <li class="nav-link <?= ($page=='notification.php') ? 'active' : '' ?>"
               onclick="window.location='dashboard.php?page=notification.php'">Notification</li>
        </ul>

        <p class="menu-title">WORKSPACE</p>
        <ul class="nav">
            <li class="nav-link <?= ($page=='account.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=account.php'">Account</li>

            <li class="nav-link <?= ($page=='product.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=product.php'">Products</li>

            <li class="nav-link <?= ($page=='orders.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=orders.php'">Orders</li>

            <li class="nav-link <?= ($page=='blogs.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=blogs.php'">Blogs</li>
        </ul>

        <p class="menu-title">GENERAL</p>
        <ul class="nav">
            <li class="nav-link <?= ($page=='about.php') ? 'active' : '' ?>"
                onclick="window.location='dashboard.php?page=about.php'">About Us</li>

            <li class="nav-link <?= ($page=='contact.php') ? 'active' : '' ?>"
              onclick="window.location='dashboard.php?page=contact.php'">Contact Us</li>
        </ul>
        
<button id="openChatBtn" type="button">Need help with Dash?</button></aside>

<!-- MAIN CONTENT (CHANGES PER PAGE) -->
    <main class="main">
<?php $count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>

<a href="view_cart.php" class="cart-icon">
    🛒 <span class="cart-count"><?= $count ?></span>
</a>
<!-- Dashboard page content -->
        <?php if ($page == 'dashboard.php'): ?>
<!-- Main Content -->

    <!-- Top Bar -->
    <div class="topbar">
        <?php
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Fetch user */
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id")
);

/* Count products */
$product_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM products")
);

/* Count blogs */
$blog_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM blogs")
);

/* Cart count */
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

/* Latest products */
$latest_products = mysqli_query($conn,
    "SELECT * FROM products ORDER BY id DESC LIMIT 4"
);
?>
<div class="dashboard-container">

    <!-- USER PROFILE -->
    <div class="profile-card">
        <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?> 👋</h2>
        <p>User ID: <?php echo $user['id']; ?></p>
    </div>

    <!-- STATS SECTION -->
    <div class="stats-grid">

        <div class="stat-box">
            <h3><?php echo $product_count; ?></h3>
            <p>Total Products</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $cart_count; ?></h3>
            <p>Items in Cart</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $blog_count; ?></h3>
            <p>Total Blogs</p>
        </div>

        <div class="stat-box">
            <h3>Active</h3>
            <p>Account Status</p>
        </div>

    </div>

    <!-- LATEST PRODUCTS -->
    <h2 class="section-title">Latest Products</h2>

    <div class="product-grid">

        <?php while($row = mysqli_fetch_assoc($latest_products)) { ?>

            <div class="product-card">
                <img src="uploads/<?php echo $row['image']; ?>">
                <h4><?php echo $row['product_name']; ?></h4>
                <p>₹<?php echo $row['price']; ?></p>
            </div>

        <?php } ?>

    </div>

</div>
<!-- Notification page content -->
        <?php elseif ($page == 'notification.php'): ?>
          <?php
$user_id = $_SESSION['user_id'];

/* MARK AS READ */
if(isset($_GET['read'])){
$id = (int)$_GET['read'];
mysqli_query($conn,
"UPDATE notifications SET is_read=1 WHERE id=$id");
}

/* DELETE */
if(isset($_GET['delete'])){
$id = (int)$_GET['delete'];
mysqli_query($conn,
"DELETE FROM notifications WHERE id=$id");
}

$result = mysqli_query($conn,
"SELECT * FROM notifications 
 WHERE user_id=$user_id 
 ORDER BY id DESC");
?>
<h2>🔔 Your Notifications</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="notification-card <?php echo $row['type']; ?>">

<strong><?php echo $row['title']; ?></strong>
<p><?php echo $row['message']; ?></p>

<a href="dashboard.php?page=notification.php&read=<?php echo $row['id']; ?>">Mark Read</a>

<a href="dashboard.php?page=notification.php&delete=<?php echo $row['id']; ?>">Delete</a>
</div>


<?php } ?>

<!-- Account page content -->
        <?php elseif ($page == 'account.php'): ?>
<div class="account-container">
    <div class="profile-card">
        <h2>Welcome, <?php echo $user['username']; ?> 👋</h2>

        <div class="details">
            <p><strong>User ID:</strong> <?php echo $user['id']; ?></p>
            <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
        </div>
    </div>
</div>

 <!-- Product page content -->
  <?php elseif ($page == 'product.php'): ?>
    
 <?php
require_once "db.php";

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<h2>All Products</h2>

<div class="products">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <div class="product-card">

        <img src="uploads/<?= $row['image']; ?>" width="200">

        <h4><?= $row['product_name']; ?></h4>
        <p>₹<?= $row['price']; ?></p>
        <p>Stock: <?= $row['stock']; ?></p>

        <?php
        $cartQty = $_SESSION['cart'][$row['id']] ?? 0;
        ?>

        <?php if($row['stock'] > 0): ?>

            <?php if($cartQty == 0): ?>

                <form method="POST" action="cart.php">
                   
                    <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                    <input type="hidden" name="action" value="add">
                    <button class="add-btn">Add to Cart 🛒</button>
                     <input type="hidden" name="redirect_page" value="product.php">
                </form>

            <?php else: ?>

                <?php if($cartQty >= $row['stock']): ?>
                    <p class="stock-over">Stock Over</p>
                <?php endif; ?>

                <div class="qty-box">

                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                        <input type="hidden" name="action" value="decrease">
                         <input type="hidden" name="redirect_page" value="product.php">
                        <button>-</button>
                    </form>

                    <span><?= $cartQty ?></span>

                    <?php if($cartQty < $row['stock']): ?>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                            <input type="hidden" name="action" value="increase">
                             <input type="hidden" name="redirect_page" value="product.php">
                            <button>+</button>
                        </form>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        <?php else: ?>
            <p class="stock-over">Out of Stock</p>
        <?php endif; ?>

    </div>

<?php } ?>

</div>

<!-- orders page content -->
        <?php elseif ($page == 'orders.php'): ?>
<?php

$user_id = $_SESSION['user_id'];

if(isset($_GET['cancel'])){

$id = (int)$_GET['cancel'];

/* ensure user cancels only their own order */

mysqli_query($conn,
"UPDATE orders 
SET status='cancelled_user' 
WHERE id='$id' AND user_id='$user_id'");

}

/* FETCH ORDERS */

$result = mysqli_query($conn,"
SELECT orders.*, products.product_name, products.image, products.price
FROM orders
JOIN products ON orders.product_id = products.id
WHERE orders.user_id='$user_id'
ORDER BY orders.id DESC
");

?>

<h2>📦 My Orders</h2>

<div class="orders-container">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="order-card">
    <div class="track-bar">

<div class="step <?php if($row['status']=="placed" || $row['status']=="shipped" || $row['status']=="delivered") echo "active"; ?>">
Placed
</div>

<div class="step <?php if($row['status']=="shipped" || $row['status']=="delivered") echo "active"; ?>">
Shipped
</div>

<div class="step <?php if($row['status']=="delivered") echo "active"; ?>">
Delivered
</div>

</div>

<img src="uploads/<?php echo $row['image']; ?>">

<div class="order-info">

<h3><?php echo $row['product_name']; ?></h3>

<p>Qty: <?php echo $row['qty']; ?></p>

<p>Price: ₹<?php echo $row['price']; ?></p>

<<p>Status: 
<span class="order-status <?php echo $row['status']; ?>">
<?php

$status = $row['status'];

if($status == "cancelled_user"){
echo "Cancelled by User";
}
elseif($status == "cancelled_dealer"){
echo "Cancelled by Dealer";
}
else{
echo ucfirst($status);
}

?>
</span>
</p>


<?php if($row['status']=="placed"){ ?>

<a href="dashboard.php?page=orders.php&cancel=<?php echo $row['id']; ?>" class="cancel-btn">
Cancel Order
</a>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

<!-- Blogs page content -->
        <?php elseif ($page == 'blogs.php'): ?>

<?php
include "db.php";

/* IF FULL BLOG REQUESTED */
if (isset($_GET['blog_id'])) {

    $id = (int) $_GET['blog_id'];
    $sql = "SELECT * FROM blogs WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $blog = mysqli_fetch_assoc($result);

    if ($blog) {
?>

        <div class="blog-detail-container">
            <h1><?php echo $blog['title']; ?></h1>

            <span class="blog-date">
                <?php echo date("d M Y", strtotime($blog['created_at'])); ?>
            </span>

            <img src="uploads/<?php echo $blog['image']; ?>" class="blog-detail-img">

            <div class="blog-full-content">
                <?php echo nl2br($blog['description']); ?>
            </div>

            <a href="dashboard.php?page=blogs.php" class="back-btn">
                ← Back to Blogs
            </a>
        </div>

<?php
    }

} else {

/* SHOW BLOG LIST */

    $sql = "SELECT * FROM blogs ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
?>

    <h1 class="heading">Latest Blogs</h1>

    <div class="blog-container">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="blog-card">

            <img src="uploads/<?php echo $row['image']; ?>">

            <div class="blog-content">
                <h3><?php echo $row['title']; ?></h3>

                <p>
                    <?php echo substr($row['description'], 0, 120); ?>...
                </p>

                <a href="dashboard.php?page=blogs.php&blog_id=<?php echo $row['id']; ?>" 
                   class="read-more">
                    Read More →
                </a>

                <span class="date">
                    <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                </span>
            </div>

        </div>

    <?php } ?>

    </div>

<?php } ?>

<!-- About page content -->
        <?php elseif ($page == 'about.php'): ?>
            <h2>About Us</h2>
            <p>We are a customer-focused company committed to delivering quality products that make everyday life easier and better. Founded with the vision of combining innovation, design, and affordability, our goal is to create solutions that truly add value to our customers’ lives.

At our core, we believe that great products are built by understanding real needs. That’s why we carefully design, source, and test every item to ensure it meets high standards of performance, durability, and style. From electronics and home essentials to lifestyle accessories, we continuously expand our collection to match modern trends and evolving customer expectations.

We are driven by transparency, reliability, and continuous improvement. Our team works closely with trusted partners and suppliers to maintain consistent quality while keeping prices accessible. Customer satisfaction is not just a promise—it’s the foundation of everything we do.

As we grow, we remain dedicated to innovation, sustainability, and long-term relationships with our customers. We’re excited to be part of your journey and look forward to serving you with products you can trust.</p>
<!-- Contact page content -->
        <?php elseif ($page == 'contact.php'): ?>
<main class="main contact-page">

    <!-- Page Title -->
    <div class="page-header">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you. Please fill out the form below.</p>
    </div>

    <div class="contact-container">

        <!-- Contact Info -->
        <div class="contact-info">
            <div class="info-box">
                <h4>📍 Address</h4>
                <p>123 Business Street,<br>Jaipur, Rajasthan</p>
            </div>

            <div class="info-box">
                <h4>📞 Phone</h4>
                <p>+91 9876543210</p>
            </div>

            <div class="info-box">
                <h4>📧 Email</h4>
                <p>support@dash.com</p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form">
            <form method="post">
                <div class="form-row">
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="Your Email" required>
                </div>

                <input type="text" placeholder="Subject" required>

                <textarea rows="5" placeholder="Your Message" required></textarea>

                <button type="submit" class="send-btn">Send Message</button>
            </form>
        </div>

    </div>

</main>

        <?php endif; ?>

    </main>

</div>
<script src="script.js"></script>
</body>
</html>
