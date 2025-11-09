<?php
session_start();

// Sample cart data (normally this comes from DB or session)
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [
    [
        'id' => 1,
        'name' => 'Elegant Silk Saree',
        'price' => 199.99,
        'quantity' => 1,
        'image' => 'https://images.unsplash.com/photo-1601924638867-3ec3e1d2d136?w=400&h=500&fit=crop'
    ],
    [
        'id' => 2,
        'name' => 'Trendy Suit',
        'price' => 149.99,
        'quantity' => 2,
        'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400&h=500&fit=crop'
    ]
];

// Calculate totals
$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.05; // 5% tax example
$total = $subtotal + $tax;
?>

<?php include 'components/header.php'; ?>

<section class="max-w-7xl mx-auto px-4 py-16">
  <h1 class="text-3xl font-light mb-8 text-charcoal">Your Shopping Cart</h1>

  <?php if(empty($cart)): ?>
    <div class="text-center py-20">
      <p class="text-xl text-gray-600">Your cart is empty.</p>
      <a href="shop.php" class="mt-4 inline-block bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition">Continue Shopping</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
      
      <!-- Cart Items -->
      <div class="lg:col-span-2 space-y-6">
        <?php foreach($cart as $item): ?>
          <div class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow-md border">
            <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-24 h-24 object-cover rounded-lg">
            <div class="flex-1">
              <h3 class="text-lg font-medium text-gray-800"><?= $item['name'] ?></h3>
              <p class="text-gray-600 mt-1">$<?= number_format($item['price'],2) ?></p>
              <div class="flex items-center gap-2 mt-2">
                <form method="post" action="update_cart.php">
                  <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                  <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="w-16 border px-2 py-1 rounded-lg">
                  <button type="submit" class="ml-2 bg-purple-600 text-white px-3 py-1 rounded-lg hover:bg-purple-700 transition">Update</button>
                </form>
                <form method="post" action="remove_cart.php">
                  <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                  <button type="submit" class="ml-2 bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition">Remove</button>
                </form>
                <form method="post" action="checkout.php">
                  <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                  <button type="submit" class="ml-2 bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition">Buy Now</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
      <!-- Cart Summary -->
      <div class="bg-white p-6 rounded-2xl shadow-md border space-y-6">
        <h2 class="text-2xl font-medium text-gray-800 mb-4">Summary</h2>
        <div class="flex justify-between">
          <span>Subtotal</span>
          <span>$<?= number_format($subtotal,2) ?></span>
        </div>
        <div class="flex justify-between">
          <span>Tax (5%)</span>
          <span>$<?= number_format($tax,2) ?></span>
        </div>
        <div class="border-t pt-4 flex justify-between font-semibold text-lg">
          <span>Total</span>
          <span>$<?= number_format($total,2) ?></span>
        </div>
        <a href="checkout.php" class="block text-center bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition">Proceed to Checkout</a>
        <a href="shop.php" class="block text-center text-purple-600 border border-purple-600 px-6 py-3 rounded-lg hover:bg-purple-50 transition">Continue Shopping</a>
      </div>
    </div>
  <?php endif; ?>
</section>

<?php include 'components/footer.php'; ?>
