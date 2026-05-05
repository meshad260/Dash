<?php
include "db.php";

/* SHIP ORDER */

if(isset($_GET['ship'])){
$id = (int)$_GET['ship'];

mysqli_query($conn,
"UPDATE orders 
SET status='shipped' 
WHERE id='$id' AND status='placed'");

header("Location: ad_orders.php");
exit();
}

/* DELIVER ORDER */

if(isset($_GET['deliver'])){
$id = (int)$_GET['deliver'];

mysqli_query($conn,
"UPDATE orders 
SET status='delivered' 
WHERE id='$id' AND status='shipped'");

header("Location: ad_orders.php");
exit();
}

/* CANCEL ORDER */

if(isset($_GET['cancel'])){
$id = (int)$_GET['cancel'];

mysqli_query($conn,
"UPDATE orders 
SET status='cancelled_dealer' 
WHERE id='$id' AND status!='delivered'");

header("Location: ad_orders.php");
exit();
}
?>
<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">ADMIN</h2>

        <ul class="menu">
           <li class="nav-link <?= ($page=='admin.php') ? 'active' : '' ?>"
                onclick="window.location='admin.php'">Dashboard</li>

            <li class="nav-link <?= ($page=='ad_notification.php') ? 'active' : '' ?>"
                onclick="window.location='ad_notification.php'">Notification</li>
            <li class="nav-link <?= ($page=='ad_account.php') ? 'active' : '' ?>"
                onclick="window.location='ad_account.php'">Account</li>

            <li class="nav-link <?= ($page=='ad_products.php') ? 'active' : '' ?>"
                onclick="window.location='ad_products.php'">Products</li>

            <li class="nav-link <?= ($page=='ad_orders.php') ? 'active' : '' ?>"
                onclick="window.location='ad_orders.php'">Orders</li>

            <li class="nav-link <?= ($page=='ad_blogs.php') ? 'active' : '' ?>"
                onclick="window.location='ad_blogs.php'">Blogs</li>
          <li class="nav-link <?= ($page=='ad_about.php') ? 'active' : '' ?>"
                onclick="window.location='ad_about.php'">About Us</li>

            <li class="nav-link <?= ($page=='ad_contact.php') ? 'active' : '' ?>"
                onclick="window.location='ad_contact.php'">Contact Us</li>
        </ul>
    </aside>

    <!-- MAIN CONTENT (CHANGES PER PAGE) -->
    <main class="main">

        <?php if ($page == 'admin.php'): ?>
            <h2>Dashboard</h2>
            <p>Welcome to your dashboard.</p>

        <?php elseif ($page == 'ad_notification.php'): ?>
          <?php
include "db.php";
$message = "";

/* SEND NOTIFICATION */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $msg   = mysqli_real_escape_string($conn, $_POST['message']);
    $type  = $_POST['type'];
    $user_id = $_POST['user_id'];

    $sql = "INSERT INTO notifications (user_id, title, message, type)
            VALUES ('$user_id', '$title', '$msg', '$type')";

    if (mysqli_query($conn, $sql)) {
        $message = "Notification Sent!";
    }
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM notifications WHERE id=$id");
    header("Location: ad_notification.php");
    exit();
}

/* USERS LIST */
$users = mysqli_query($conn, "SELECT * FROM users");

/* ALL NOTIFICATIONS */
$all = mysqli_query($conn,
    "SELECT n.*, u.username 
     FROM notifications n 
     JOIN users u ON n.user_id = u.id
     ORDER BY n.id DESC");
?>
<div class="admin-notify-wrapper">

<h2>📢 Send Notification</h2>

<?php if($message): ?>
<div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST">

<select name="user_id" required>
<option value="">Select User</option>
<?php while($u = mysqli_fetch_assoc($users)) { ?>
<option value="<?php echo $u['id']; ?>">
<?php echo $u['username']; ?>
</option>
<?php } ?>
</select>

<input type="text" name="title" placeholder="Title" required>
<textarea name="message" placeholder="Message" required></textarea>

<select name="type">
<option value="info">Info</option>
<option value="success">Success</option>
<option value="warning">Warning</option>
</select>

<button type="submit">Send</button>
</form>

<hr>

<h3>All Notifications</h3>

<?php while($row = mysqli_fetch_assoc($all)) { ?>
<div class="admin-notify-card">

<div>
<strong><?php echo $row['username']; ?></strong>
<p><?php echo $row['title']; ?></p>
</div>

<a class="delete-btn"
href="ad_notification.php?delete=<?php echo $row['id']; ?>">
🗑
</a>

</div>
<?php } ?>

</div>

        <?php elseif ($page == 'ad_account.php'): ?>
            <h2>My Account</h2>
            <form>
                <input type="text" placeholder="Username">
                <input type="email" placeholder="Email">
                <button>Save</button>
            </form>

        <?php elseif ($page == 'ad_products.php'): ?>
<?php
session_start();
require_once "ad_db.php";

/* DELETE PRODUCT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: ad_products.php");
    exit();
}

/* ADD PRODUCT */
if(isset($_POST['add_product'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];
    $folder = "uploads/" . $imageName;

    move_uploaded_file($tempName, $folder);

    $stmt = $conn->prepare("INSERT INTO products (product_name, price, stock, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $name, $price, $stock, $imageName);
    $stmt->execute();

    header("Location: ad_products.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<h2>Manage Products</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <input type="file" name="image" required>
    <button name="add_product">Add Product</button>
</form>

<hr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div style="margin-bottom:10px;">
        <img src="uploads/<?= $row['image']; ?>" width="50">
        <?= $row['product_name']; ?> 
        - ₹<?= $row['price']; ?> 
        - Stock: <?= $row['stock']; ?>

        <a href="edit_product.php?id=<?= $row['id']; ?>">✏ Edit</a>
        <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete?')">🗑 Delete</a>
    </div>
<?php } ?>


        <?php elseif ($page == 'ad_orders.php'): ?>
            <?php
include "db.php";
$result = mysqli_query($conn,
"SELECT orders.*, users.username
FROM orders
JOIN users ON orders.user_id = users.id
ORDER BY orders.id DESC");

?>

<h2>Manage Orders</h2>

<table>

<tr>
<th>ID</th>
<th>User</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td>
<?php

$status = $row['status'];

if($status=="cancelled_user"){
echo "Cancelled by User";
}
elseif($status=="cancelled_dealer"){
echo "Cancelled by Dealer";
}
else{
echo ucfirst($status);
}

?>
</td>

<td>

<?php if($row['status']=="placed"){ ?>

<a href="?ship=<?php echo $row['id']; ?>">Ship</a>
<a href="?cancel=<?php echo $row['id']; ?>">Cancel</a>

<?php } ?>

<?php if($row['status']=="shipped"){ ?>

<a href="?deliver=<?php echo $row['id']; ?>">Deliver</a>

<?php } ?>

<?php if($row['status']=="cancelled_user"){ ?>
Cancelled by User
<?php } ?>

<?php if($row['status']=="cancelled_dealer"){ ?>
Cancelled by Dealer
<?php } ?>

<?php if($row['status']=="delivered"){ ?>
Delivered
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

        <?php elseif ($page == 'ad_blogs.php'): ?>
            <?php
include "db.php";

$edit_mode = false;

if (isset($_GET['edit'])) {

    $edit_id = (int) $_GET['edit'];

    $result = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$edit_id");
    $edit_blog = mysqli_fetch_assoc($result);

    if ($edit_blog) {
        $edit_mode = true;
    }
}
?>
           <?php
include "db.php";
$message = "";

/* DELETE BLOG */
if (isset($_GET['delete'])) {

    $delete_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM blogs WHERE id=$delete_id");

    header("Location: ad_blogs.php");
    exit();
}

/* FETCH BLOG FOR EDIT */
if (isset($_POST['update_blog'])) {

    $update_id = (int) $_POST['update_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "UPDATE blogs 
            SET title='$title', description='$description'
            WHERE id=$update_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: ad_blogs.php");
        exit();
    } else {
        echo "Update Failed: " . mysqli_error($conn);
    }
}


/* ADD OR UPDATE BLOG */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    /* UPDATE */
    if (isset($_POST['update_id'])) {

        $update_id = (int) $_POST['update_id'];

        $sql = "UPDATE blogs 
                SET title='$title', description='$description'
                WHERE id=$update_id";

        mysqli_query($conn, $sql);
        $message = "Blog Updated Successfully!";

    } else {

        /* INSERT */
        $image_name = $_FILES['image']['name'];
        $temp_name  = $_FILES['image']['tmp_name'];
        $folder = "uploads/" . $image_name;

        move_uploaded_file($temp_name, $folder);

        $sql = "INSERT INTO blogs (title, description, image) 
                VALUES ('$title', '$description', '$image_name')";

        mysqli_query($conn, $sql);
        $message = "Blog Published Successfully!";
    }
}
?>
<div class="admin-blog-wrapper">

    <h2><?php echo $edit_mode ? "✏ Edit Blog" : "📝 Create New Blog"; ?></h2>

    <?php if($message) { ?>
        <div class="success-msg"><?php echo $message; ?></div>
    <?php } ?>

   <form method="POST" enctype="multipart/form-data">

    <input type="text" name="title"
           value="<?php echo $edit_mode ? $edit_blog['title'] : ''; ?>"
           placeholder="Blog Title" required>

    <textarea name="description" rows="10" required>
<?php echo $edit_mode ? $edit_blog['description'] : ''; ?>
    </textarea>

    <?php if ($edit_mode): ?>
        <input type="hidden" name="update_id"
               value="<?php echo $edit_blog['id']; ?>">
        <button type="submit" name="update_blog">
            Update Blog
        </button>
    <?php else: ?>
        <input type="file" name="image" required>
        <button type="submit" name="add_blog">
            Publish Blog
        </button>
    <?php endif; ?>

</form>

    <hr>

    <h3>📚 All Blogs</h3>

    <?php
    $all_blogs = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");

    while($row = mysqli_fetch_assoc($all_blogs)) {
    ?>

        <div class="admin-blog-list">

            <div>
                <strong><?php echo $row['title']; ?></strong>
                <p><?php echo substr($row['description'],0,80); ?>...</p>
            </div>

            <div class="admin-actions">
<a href="ad_blogs.php?edit=<?php echo $row['id']; ?>">
    ✏ Edit
</a>               <a href="ad_blogs.php?delete=<?php echo $row['id']; ?>"
   onclick="return confirm('Delete this blog?')">Delete</a>
            </div>

        </div>

    <?php } ?>

</div>


        <?php elseif ($page == 'ad_about.php'): ?>
            <h2>About Us</h2>
            <p>Company details.</p>

        <?php elseif ($page == 'ad_contact.php'): ?>
            <h2>Contact Us</h2>
            <p>Contact information.</p>
        <?php endif; ?>

    </main>

</div>

</body>
</html>
