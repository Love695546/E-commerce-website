<?php include 'components/header.php'; ?>
<?php
session_start();
require('razorpay-php/Razorpay.php'); // Razorpay SDK
use Razorpay\Api\Api;

// Razorpay API keys
include 'payments/razorpay.php';

// Sample Cart Items (replace with DB/cart session)
$cartItems = [
    ['name' => 'Elegant Silk Saree', 'price' => 19999, 'qty' => 1], // price in paise
    ['name' => 'Trendy Suit', 'price' => 14999, 'qty' => 1],
];

// Calculate total
$totalAmount = 0;
foreach($cartItems as $item){
    $totalAmount += $item['price'] * $item['qty'];
}

// Create Razorpay Order
$orderData = [
    'receipt' => 'order_rcptid_' . rand(1000,9999),
    'amount' => $totalAmount,
    'currency' => 'INR',
    'payment_capture' => 1
];
$razorpayOrder = $api->order->create($orderData);
$order_id = $razorpayOrder['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zudoo Fashion - Checkout</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto px-4 py-16">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Summary -->
        <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow">
            <h2 class="text-2xl font-semibold mb-4">Your Cart</h2>
            <ul class="divide-y divide-gray-200">
                <?php foreach($cartItems as $item): ?>
                <li class="flex justify-between py-4">
                    <div>
                        <p class="font-medium text-gray-700"><?= $item['name'] ?></p>
                        <p class="text-sm text-gray-500">Qty: <?= $item['qty'] ?></p>
                    </div>
                    <div class="text-gray-800 font-semibold">₹<?= number_format($item['price']/100, 2) ?></div>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="flex justify-between font-bold text-lg mt-6">
                <span>Total</span>
                <span>₹<?= number_format($totalAmount/100,2) ?></span>
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">
            <h2 class="text-2xl font-semibold mb-6">Delivery & Payment</h2>

            <!-- Delivery Address -->
            <section class="mb-8">
                <h3 class="text-xl font-medium mb-4">Delivery Address</h3>
                <form id="checkoutForm" method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="fullname" placeholder="Full Name" class="border rounded-lg px-4 py-3 w-full" required>
                        <input type="text" name="phone" placeholder="Phone Number" class="border rounded-lg px-4 py-3 w-full" required>
                        <input type="text" name="address" placeholder="Address" class="border rounded-lg px-4 py-3 w-full col-span-2" required>
                        <input type="text" name="city" placeholder="City" class="border rounded-lg px-4 py-3 w-full" required>
                        <input type="text" name="pincode" placeholder="Pincode" class="border rounded-lg px-4 py-3 w-full" required>
                    </div>
            </section>

            <!-- Payment Options -->
            <section class="mb-8">
                <h3 class="text-xl font-medium mb-4">Payment Method</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button type="button" id="payBtn" class="bg-purple-600 text-white py-3 rounded-xl hover:bg-purple-700 transition">
                        Pay with Razorpay
                    </button>
                    <button type="submit" name="payment_method" value="cod" class="bg-gray-800 text-white py-3 rounded-xl hover:bg-gray-900 transition">
                        Cash on Delivery
                    </button>
                    <button type="button" class="bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition">
                        PayPal / UPI
                    </button>
                </div>
            </section>

            <!-- Order Summary -->
            <section>
                <h3 class="text-xl font-medium mb-4">Order Summary</h3>
                <ul class="divide-y divide-gray-200">
                    <?php foreach($cartItems as $item): ?>
                    <li class="flex justify-between py-2">
                        <span><?= $item['name'] ?> x <?= $item['qty'] ?></span>
                        <span>₹<?= number_format($item['price']/100,2) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="flex justify-between font-bold text-lg mt-4">
                    <span>Total Payable</span>
                    <span>₹<?= number_format($totalAmount/100,2) ?></span>
                </div>
            </section>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('payBtn').onclick = function(e){
        var options = {
            "key": "<?= $apiKey ?>",
            "amount": "<?= $totalAmount ?>",
            "currency": "INR",
            "name": "Zudoo Fashion",
            "description": "Purchase",
            "order_id": "<?= $order_id ?>",
            "handler": function (response){
                alert("Payment Successful! Payment ID: " + response.razorpay_payment_id);
            },
            "method": {
                "card": true,
                "netbanking": true,
                "upi": true,
                "wallet": true
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
        e.preventDefault();
    }
});

</script>

<?php include 'components/footer.php'; ?>
