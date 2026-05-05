<?php
session_start();
require_once "db.php";

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>

<div class="cart-container">
    <h2>🛒 Your Shopping Cart</h2>

    <?php if (!empty($cart)) { ?>

        <div class="cart-items">

           <?php
foreach($cart as $id => $qty){

    $id = (int)$id;

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);

    if($product){

        $total += $product['price'] * $qty;
?>
        <div class="cart-card">
            <div class="item-details">
                <h4><?php echo $product['product_name']; ?></h4>
                <p class="price">
                    ₹<?php echo $product['price']; ?> × <?php echo $qty; ?>
                </p>
            </div>
<div class="actions">

    <!-- Decrease -->
    <form method="POST" action="cart.php" style="display:inline;">
        <input type="hidden" name="redirect_page" value="view_cart.php">
        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
        <input type="hidden" name="action" value="decrease">
        <button class="qty-btn">-</button>
    </form>

    <span class="qty-number"><?php echo $qty; ?></span>

    <!-- Increase -->
    <?php if($qty < $product['stock']): ?>
        <form method="POST" action="cart.php" style="display:inline;">
            <input type="hidden" name="redirect_page" value="view_cart.php">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            <input type="hidden" name="action" value="increase">
            <button class="qty-btn">+</button>
        </form>
    <?php else: ?>
        <span class="stock-over">Stock Over</span>
    <?php endif; ?>

</div>
        </div>
<?php
    }
}
?>
        </div>

        <div class="cart-summary">
            <h3>Total: ₹<?php echo $total; ?></h3>
            <a href="checkout.php" class="checkout-btn">
Proceed to Checkout →
</a>
        </div>

    <?php } else { ?>

        <div class="empty-cart">
            <h3>Your cart is empty 😢</h3>
            <a href="product.php" class="shop-btn">Continue Shopping</a>
        </div>

    <?php } ?>

</div>
<?php $_SESSION['total'] = $total; ?>
</body>
</html>