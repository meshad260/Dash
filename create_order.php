<?php
session_start();

require(__DIR__ . '/razorpay-php-master/Razorpay.php');

use Razorpay\Api\Api;

$api = new Api("rzp_test_SSZR2P4tM4jJy3", "ZXKRgMunBEHqWjZ6Uh31D55T");

$total = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;

if($total <= 0){
    echo json_encode(["error" => "Invalid amount"]);
    exit;
}

$order = $api->order->create([
    'receipt' => 'order_'.rand(1000,9999),
    'amount' => $total * 100,
    'currency' => 'INR'
]);

echo json_encode([
    "id" => $order['id'],
    "amount" => $order['amount']
]);