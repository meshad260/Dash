<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="checkout.css">
</head>

<body>

<div class="checkout-container">

<h1>Secure Checkout</h1>

<form method="POST" action="place_order.php" id="checkout-form">

<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<textarea name="address" placeholder="Full Address" required></textarea>

<h3>Payment Method</h3>

<label>
<input type="radio" name="payment" value="cod" checked> COD
</label>

<label>
<input type="radio" name="payment" value="upi"> UPI
</label>

<button type="button" id="pay-btn">Place Order</button>

</form>

<hr>

<h2>Order Summary</h2>

<?php
foreach($cart as $id=>$qty){
    $product = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));
    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
    echo "<p>{$product['product_name']} x $qty = ₹$subtotal</p>";
}
?>

<h3>Total: ₹<?php echo $total; ?></h3>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('pay-btn').onclick = function(e){

    var paymentMethod = document.querySelector('input[name="payment"]:checked').value;

    if(paymentMethod === "cod"){
        document.getElementById("checkout-form").submit();
        return;
    }

    let totalAmount = <?php echo $total; ?>;

    fetch("create_order.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "amount=" + totalAmount
    })
    .then(res => res.json())
    .then(order => {

        if(order.error){
            alert(order.error);
            return;
        }

        var options = {
            "key": "rzp_test_SSZR2P4tM4jJy3",
            "amount": order.amount,
            "currency": "INR",
            "order_id": order.id,

            "handler": function (response){

                let form = document.getElementById("checkout-form");

                form.innerHTML += `
                <input type="hidden" name="payment" value="upi">
                <input type="hidden" name="razorpay_payment_id" value="${response.razorpay_payment_id}">
                <input type="hidden" name="razorpay_order_id" value="${response.razorpay_order_id}">
                <input type="hidden" name="razorpay_signature" value="${response.razorpay_signature}">
                `;

                form.submit();
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    });

    e.preventDefault();
}
</script>

</body>
</html>