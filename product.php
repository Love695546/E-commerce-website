<?php include "components/header.php"; ?>

<!-- Product Details -->
<main class="pt-20 pb-16" data-id="product-main">
  <div class="max-w-7xl mx-auto px-4" data-id="product-container">
    <!-- Breadcrumb -->
    <nav class="mb-8" data-id="breadcrumb">
      <ol class="flex items-center space-x-2 text-sm text-gray-600">
        <li><a href="index.php" class="hover:text-rose-gold">Home</a></li>
        <li><i data-lucide="chevron-right" class="h-4 w-4"></i></li>
        <li><a href="shop.php" class="hover:text-rose-gold">Shop</a></li>
        <li><i data-lucide="chevron-right" class="h-4 w-4"></i></li>
        <li class="text-charcoal" data-id="breadcrumb-product">Product</li>
      </ol>
    </nav>

    <!-- Product Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12" data-id="product-content">
      <!-- Product Images -->
      <div class="space-y-4" data-id="product-images">
        <div class="relative" data-id="main-image-container">
          <img src="" alt="" class="w-full h-96 lg:h-[600px] object-cover" data-id="main-image">
          <button class="absolute top-4 right-4 bg-white p-2 rounded-full shadow-lg hover:shadow-xl transition-shadow" data-id="wishlist-btn">
            <i data-lucide="heart" class="h-5 w-5 text-gray-600"></i>
          </button>
        </div>
        <div class="grid grid-cols-4 gap-2" data-id="thumbnail-grid">
          <!-- Thumbnails will be loaded here -->
        </div>
      </div>

      <!-- Product Info -->
      <div class="space-y-6" data-id="product-info">
        <div data-id="product-header">
          <h1 class="text-3xl font-light text-charcoal mb-2" data-id="product-title">Product Name</h1>
          <div class="flex items-center space-x-4 mb-4" data-id="product-meta">
            <div class="flex items-center space-x-1" data-id="rating">
              <div class="flex">
                <i data-lucide="star" class="h-4 w-4 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-4 w-4 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-4 w-4 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-4 w-4 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-4 w-4 text-gray-300"></i>
              </div>
              <span class="text-sm text-gray-600">(4.2)</span>
            </div>
            <span class="text-sm text-gray-600" data-id="review-count">24 reviews</span>
          </div>
        </div>

        <div class="space-y-4" data-id="product-pricing">
          <div data-id="price-container">
            <p class="text-3xl font-medium text-charcoal" data-id="product-price">$89.99</p>
            <p class="text-lg text-gray-500 line-through" data-id="original-price" style="display: none;">$99.99</p>
          </div>
          <p class="text-green-600 text-sm" data-id="stock-status">In Stock</p>
        </div>

        <div class="space-y-4" data-id="product-options">
          <!-- Size Selection -->
          <div data-id="size-selection">
            <label class="block text-sm font-medium text-charcoal mb-2">Size</label>
            <div class="flex flex-wrap gap-2" data-id="size-options">
              <!-- Size buttons will be loaded here -->
            </div>
          </div>

          <!-- Color Selection (if applicable) -->
          <div data-id="color-selection" style="display: none;">
            <label class="block text-sm font-medium text-charcoal mb-2">Color</label>
            <div class="flex gap-2" data-id="color-options">
              <!-- Color options will be loaded here -->
            </div>
          </div>

          <!-- Quantity Selection -->
          <div data-id="quantity-selection">
            <label class="block text-sm font-medium text-charcoal mb-2">Quantity</label>
            <div class="flex items-center space-x-3" data-id="quantity-controls">
              <button class="border border-gray-300 px-3 py-2 hover:bg-gray-100" data-id="quantity-decrease">-</button>
              <span class="px-4 py-2 border border-gray-300 min-w-12 text-center" data-id="quantity-display">1</span>
              <button class="border border-gray-300 px-3 py-2 hover:bg-gray-100" data-id="quantity-increase">+</button>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-4" data-id="product-actions">
          <button class="w-full bg-charcoal text-white py-4 px-8 text-lg font-medium hover:bg-gray-800 transition-colors duration-300" data-id="add-to-cart-btn">
            Add to Cart
          </button>
          <button class="w-full border-2 border-charcoal text-charcoal py-4 px-8 text-lg font-medium hover:bg-charcoal hover:text-white transition-colors duration-300" data-id="buy-now-btn">
            Buy Now
          </button>
        </div>

        <!-- Product Description -->
        <div class="border-t pt-6" data-id="product-description">
          <h3 class="text-lg font-medium text-charcoal mb-3">Description</h3>
          <p class="text-gray-600 leading-relaxed" data-id="description-text">
            Product description will be loaded here...
          </p>
        </div>

        <!-- Product Details -->
        <div class="border-t pt-6" data-id="product-details">
          <h3 class="text-lg font-medium text-charcoal mb-3">Details</h3>
          <ul class="space-y-2 text-gray-600" data-id="details-list">
            <!-- Details will be loaded here -->
          </ul>
        </div>

        <!-- Care Instructions -->
        <div class="border-t pt-6" data-id="care-instructions">
          <h3 class="text-lg font-medium text-charcoal mb-3">Care Instructions</h3>
          <ul class="space-y-1 text-gray-600" data-id="care-list">
            <li>• Machine wash cold</li>
            <li>• Gentle cycle</li>
            <li>• Do not bleach</li>
            <li>• Tumble dry low</li>
            <li>• Cool iron if needed</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <section class="mt-20" data-id="related-products">
      <h2 class="text-3xl font-light text-center text-charcoal mb-12">You May Also Like</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" data-id="related-grid">

        <!-- Related Product 1 -->
        <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border group">
          <div class="relative">
            <img src="https://images.unsplash.com/photo-1601924638867-3ec3e1d2d136?w=400&h=500&fit=crop"
              alt="Saree" class="w-full h-72 object-cover group-hover:scale-105 transition duration-500">
            <span class="absolute top-3 left-3 bg-red-600 text-white text-xs px-2 py-1 rounded">New</span>
          </div>
          <div class="p-4">
            <h4 class="font-medium text-gray-800 group-hover:text-purple-600">Elegant Silk Saree</h4>
            <p class="text-gray-600">$199.99</p>
          </div>
        </a>

        <!-- Related Product 2 -->
        <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border group">
          <div class="relative">
            <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400&h=500&fit=crop"
              alt="Suit" class="w-full h-72 object-cover group-hover:scale-105 transition duration-500">
            <span class="absolute top-3 left-3 bg-green-600 text-white text-xs px-2 py-1 rounded">-20%</span>
          </div>
          <div class="p-4">
            <h4 class="font-medium text-gray-800 group-hover:text-purple-600">Trendy Designer Suit</h4>
            <p class="text-gray-600">$149.99 <span class="line-through text-sm text-gray-500">$189.99</span></p>
          </div>
        </a>

        <!-- Related Product 3 -->
        <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border group">
          <div class="relative">
            <img src="https://images.unsplash.com/photo-1520975922071-a37d3497bda5?w=400&h=500&fit=crop"
              alt="Punjabi Suit" class="w-full h-72 object-cover group-hover:scale-105 transition duration-500">
          </div>
          <div class="p-4">
            <h4 class="font-medium text-gray-800 group-hover:text-purple-600">Classic Punjabi Suit</h4>
            <p class="text-gray-600">$129.99</p>
          </div>
        </a>

        <!-- Related Product 4 -->
        <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border group">
          <div class="relative">
            <img src="https://images.unsplash.com/photo-1514996937319-344454492b37?w=400&h=500&fit=crop"
              alt="Gown" class="w-full h-72 object-cover group-hover:scale-105 transition duration-500">
            <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs px-2 py-1 rounded">Hot</span>
          </div>
          <div class="p-4">
            <h4 class="font-medium text-gray-800 group-hover:text-purple-600">Party Wear Gown</h4>
            <p class="text-gray-600">$179.99</p>
          </div>
        </a>
      </div>
    </section>
  </div>
</main>

</div>
<?php include 'components/footer.php'; ?>
<!-- Footer Container -->