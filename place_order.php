<?php
session_start();
require_once "db.php";
require(__DIR__ . '/razorpay-php-master/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$api = new Api("rzp_test_SSZR2P4tM4jJy3", "ZXKRgMunBEHqWjZ6Uh31D55T");

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$payment_method = $_POST['payment'] ?? 'cod';

$payment_id = "";
$order_id = "";

// VERIFY UPI PAYMENT
if($payment_method == "upi"){

    $attributes = [
        'razorpay_order_id' => $_POST['razorpay_order_id'],
        'razorpay_payment_id' => $_POST['razorpay_payment_id'],
        'razorpay_signature' => $_POST['razorpay_signature']
    ];

    try {
        $api->utility->verifyPaymentSignature($attributes);

        $payment_id = $_POST['razorpay_payment_id'];
        $order_id = $_POST['razorpay_order_id'];

    } catch(SignatureVerificationError $e) {
        die("Payment Failed");
    }
}

// SAVE ORDER
foreach($cart as $product_id => $qty){

    mysqli_query($conn,"
    INSERT INTO orders
    (user_id, product_id, qty, name, phone, address, payment_method, payment_id, razorpay_order_id, status)
    VALUES
    ('$user_id','$product_id','$qty','$name','$phone','$address','$payment_method','$payment_id','$order_id','placed')
    ");

    mysqli_query($conn,"
    UPDATE products SET stock = stock - $qty WHERE id = $product_id
    ");
}

// CLEAR CART
unset($_SESSION['cart']);

header("Location: dashboard.php?page=orders.php");
exit();