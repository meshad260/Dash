<?php
require_once "ad_db.php";

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update_product'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    mysqli_query($conn, "UPDATE products 
        SET product_name='$name', price='$price', stock='$stock'
        WHERE id=$id");

    header("Location: ad_products.php");
}
?>

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="product_name" value="<?= $product['product_name']; ?>">
    <input type="number" step="0.01" name="price" value="<?= $product['price']; ?>">
    <input type="number" name="stock" value="<?= $product['stock']; ?>">
    <button name="update_product">Update</button>
</form>
