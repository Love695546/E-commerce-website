
<!-- Start header -->
<?php include 'components/header.php'; ?> 
<!-- End header -->

<body class="font-sofia">
  <!-- Navbar Container -->
  <div id="navbar-container" data-source="components/navbar.html" data-id="navbar-wrapper">
    <!-- navbar will be injected -->
  </div>

  <!-- Hero Section -->
  <section class="relative h-screen flex items-center justify-center overflow-hidden" data-id="hero-section">
    <div class="absolute inset-0 z-0" data-id="hero-background">
      <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1200&h=800&fit=crop" 
           alt="Fashion Hero" 
           class="w-full h-full object-cover" 
           data-id="hero-image">
      <div class="absolute inset-0 bg-black bg-opacity-40" data-id="hero-overlay"></div>
    </div>
    
    <div class="relative z-10 text-center text-white px-4 max-w-4xl" data-id="hero-content">
      <h1 class="text-5xl md:text-7xl font-light mb-6 tracking-wide" data-id="hero-title">
        ZudooFashion
      </h1>
      <p class="text-xl md:text-2xl mb-8 font-light opacity-90" data-id="hero-subtitle">
        Discover Your Style with Premium Ladies Clothing
      </p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center" data-id="hero-buttons">
        <a href="shop.html" 
           class="bg-white text-charcoal px-8 py-4 text-lg font-medium hover:bg-gray-100 transition-colors duration-300"
           data-id="shop-now-btn">
          Shop Now
        </a>
        <a href="collections.html" 
           class="border-2 border-white text-white px-8 py-4 text-lg font-medium hover:bg-white hover:text-charcoal transition-colors duration-300"
           data-id="view-collections-btn">
          View Collections
        </a>
      </div>
    </div>
  </section>

  <!-- Featured Categories -->
  <section class="py-20 px-4" data-id="featured-categories">
    <div class="max-w-7xl mx-auto" data-id="categories-container">
      <h2 class="text-4xl font-light text-center mb-16 text-charcoal" data-id="categories-title">
        Shop by Category
      </h2>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-id="categories-grid">
        <div class="group relative overflow-hidden cursor-pointer" data-id="category-dresses">
          <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400&h=500&fit=crop" 
               alt="Dresses" 
               class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
            <div class="text-white">
              <h3 class="text-2xl font-medium mb-2">Dresses</h3>
              <p class="opacity-90">Elegant & Casual</p>
            </div>
          </div>
        </div>
        
        <div class="group relative overflow-hidden cursor-pointer" data-id="category-tops">
          <img src="https://images.unsplash.com/photo-1564257577817-f31b1c2c5fd1?w=400&h=500&fit=crop" 
               alt="Tops" 
               class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
            <div class="text-white">
              <h3 class="text-2xl font-medium mb-2">Tops</h3>
              <p class="opacity-90">Chic & Comfortable</p>
            </div>
          </div>
        </div>
        
        <div class="group relative overflow-hidden cursor-pointer" data-id="category-accessories">
          <img src="https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?w=400&h=500&fit=crop" 
               alt="Accessories" 
               class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
            <div class="text-white">
              <h3 class="text-2xl font-medium mb-2">Accessories</h3>
              <p class="opacity-90">Complete Your Look</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- Offers Carousel -->
<section class="py-20 bg-gray-100" data-id="offers-carousel">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-light text-center mb-12 text-charcoal">Special Offers</h2>

    <!-- Swiper -->
    <div class="swiper offersSwiper">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
          <img src="https://images.unsplash.com/photo-1556741533-f6acd6476a06?w=1200&h=500&fit=crop"
               alt="Offer 1" class="w-full h-60 object-cover rounded-lg shadow-md">
        </div>
        <!-- Slide 2 -->
        <div class="swiper-slide">
          <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&h=500&fit=crop"
               alt="Offer 2" class="w-full h-60 object-cover rounded-lg shadow-md">
        </div>
        <!-- Slide 3 -->
        <div class="swiper-slide">
          <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=1200&h=500&fit=crop"
               alt="Offer 3" class="w-full h-60 object-cover rounded-lg shadow-md">
        </div>
        <!-- Slide 4 -->
        <div class="swiper-slide">
          <img src="https://images.unsplash.com/photo-1544441893-675973e3198e?w=1200&h=500&fit=crop"
               alt="Offer 4" class="w-full h-60 object-cover rounded-lg shadow-md">
        </div>
      </div>

      <!-- Navigation buttons -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>

      <!-- Pagination dots -->
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>


  <!-- Latest Products -->
  <section class="py-20 bg-gray-50" data-id="latest-products">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-4xl font-light text-center mb-12 text-charcoal">Latest Products</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Example product -->
        <div class="bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden">
          <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=400&h=500&fit=crop" 
               alt="Latest Product" class="w-full h-80 object-cover">
          <div class="p-6">
            <h3 class="text-lg font-medium mb-2">Trendy Skirt</h3>
            <p class="text-gray-600 mb-3">Hot on trend</p>
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
          </div>
        </div>
        <!-- Repeat -->
      </div>
    </div>
  </section>

  <!-- Discounted Products -->
<section class="py-20 bg-rose-50" data-id="discount-products">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-light text-center mb-12 text-charcoal">Discount Offers</h2>
    
    <div class="flex gap-6 overflow-x-auto whitespace-nowrap scrollbar-hide">
      
      <!-- Product Card -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1559563362-c667ba5f5480?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-30%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Casual Hoodie</h3>
          <p class="text-gray-600 mb-3">Comfortable & cozy</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$49.99</p>
            <p class="text-gray-500 line-through">$69.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>


      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>


      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>


      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>

      <!-- Another Product -->
      <div class="inline-block min-w-[250px] bg-white shadow hover:shadow-lg transition rounded-lg overflow-hidden relative">
        <img src="https://images.unsplash.com/photo-1556909213-72d7b56bdfd6?w=400&h=500&fit=crop" 
             alt="Discount Product" class="w-full h-64 object-cover">
        <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 text-sm rounded">-40%</span>
        <div class="p-4">
          <h3 class="text-lg font-medium mb-2">Denim Jacket</h3>
          <p class="text-gray-600 mb-3">Stylish wear</p>
          <div class="flex items-center gap-2">
            <p class="text-xl font-semibold text-charcoal">$59.99</p>
            <p class="text-gray-500 line-through">$99.99</p>
          </div>
        </div>
      </div>
      <!-- aur products add karte jao... -->

    </div>
  </div>
</section>

  <!-- Top Deals -->
<section class="py-20 bg-gradient-to-r from-pink-50 via-rose-100 to-fuchsia-50" data-id="top-deals">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-light text-center mb-12 text-charcoal">Top Deals</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      
      <!-- Example product -->
      <div class="bg-white text-charcoal rounded-lg overflow-hidden shadow hover:shadow-lg transition">
        <img src="https://images.unsplash.com/photo-1514996937319-344454492b37?w=400&h=500&fit=crop" 
             alt="Top Deal Product" class="w-full h-80 object-cover">
        <div class="p-6">
          <h3 class="text-lg font-medium mb-2">Designer Bag</h3>
          <p class="text-gray-600 mb-3">Luxury deal</p>
          <p class="text-xl font-semibold text-red-600">$199.99</p>
        </div>
      </div>
      
      <!-- aur products add kar lo -->
      
    </div>
  </div>
</section>

  <!-- Featured Products -->
  <section class="py-20 bg-dusty-pink" data-id="featured-products">
    <div class="max-w-7xl mx-auto px-4" data-id="products-container">
      <h2 class="text-4xl font-light text-center mb-16 text-charcoal" data-id="products-title">
        Featured Products
      </h2>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" data-id="products-grid">
        <div class="bg-white group cursor-pointer transition-shadow duration-300 hover:shadow-lg" data-id="product-1">
          <div class="relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=300&h=400&fit=crop" 
                 alt="Floral Dress" 
                 class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
            <div class="absolute top-4 right-4 bg-rose-gold text-white px-2 py-1 text-sm">New</div>
          </div>
          <div class="p-6">
            <h3 class="text-lg font-medium mb-2">Floral Summer Dress</h3>
            <p class="text-gray-600 mb-3">Perfect for summer occasions</p>
            <p class="text-xl font-medium text-charcoal">$89.99</p>
          </div>
        </div>
        
        <div class="bg-white group cursor-pointer transition-shadow duration-300 hover:shadow-lg" data-id="product-2">
          <div class="relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=300&h=400&fit=crop" 
                 alt="Silk Blouse" 
                 class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-lg font-medium mb-2">Silk Blouse</h3>
            <p class="text-gray-600 mb-3">Elegant office wear</p>
            <p class="text-xl font-medium text-charcoal">$124.99</p>
          </div>
        </div>
        
        <div class="bg-white group cursor-pointer transition-shadow duration-300 hover:shadow-lg" data-id="product-3">
          <div class="relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1506629905607-45c2b66bb623?w=300&h=400&fit=crop" 
                 alt="Casual Jeans" 
                 class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
            <div class="absolute top-4 right-4 bg-red-500 text-white px-2 py-1 text-sm">Sale</div>
          </div>
          <div class="p-6">
            <h3 class="text-lg font-medium mb-2">High-Waist Jeans</h3>
            <p class="text-gray-600 mb-3">Comfortable fit</p>
            <div class="flex items-center gap-2">
              <p class="text-xl font-medium text-charcoal">$79.99</p>
              <p class="text-gray-500 line-through">$99.99</p>
            </div>
          </div>
        </div>
        
        <div class="bg-white group cursor-pointer transition-shadow duration-300 hover:shadow-lg" data-id="product-4">
          <div class="relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=300&h=400&fit=crop" 
                 alt="Leather Handbag" 
                 class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-lg font-medium mb-2">Leather Handbag</h3>
            <p class="text-gray-600 mb-3">Premium quality leather</p>
            <p class="text-xl font-medium text-charcoal">$149.99</p>
          </div>
        </div>
      </div>
      
      <div class="text-center mt-12" data-id="view-all-container">
        <a href="shop.html" 
           class="bg-charcoal text-white px-8 py-4 text-lg font-medium hover:bg-gray-800 transition-colors duration-300"
           data-id="view-all-btn">
          View All Products
        </a>
      </div>
    </div>
  </section>

  <!-- Newsletter -->
  <section class="py-20 bg-charcoal text-white" data-id="newsletter-section">
    <div class="max-w-4xl mx-auto text-center px-4" data-id="newsletter-container">
      <h2 class="text-4xl font-light mb-4" data-id="newsletter-title">Stay in Style</h2>
      <p class="text-xl mb-8 opacity-90" data-id="newsletter-subtitle">
        Subscribe to our newsletter for the latest fashion trends and exclusive offers
      </p>
      
      <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto" data-id="newsletter-form">
        <input type="email" 
               placeholder="Enter your email" 
               class="flex-1 px-6 py-4 text-charcoal text-lg"
               data-id="newsletter-email">
        <button type="submit" 
                class="bg-rose-gold text-white px-8 py-4 text-lg font-medium hover:bg-opacity-90 transition-colors duration-300"
                data-id="newsletter-submit">
          Subscribe
        </button>
      </form>
    </div>
  </section>

  <!-- Footer Container -->
  <!-- <div id="footer-container" data-source="components/footer.html" data-id="footer-wrapper"> -->
    <!-- footer will be injected -->
  </div>

<script type="module">
    import { loadComponent } from './scripts/components/loader.js';
    import { initializeHome } from './scripts/pages/home.js';
    
    // Load all shared components
    await loadComponent('#navbar-container');
    await loadComponent('#footer-container');
    
    // Initialize page functionality
    initializeHome();
    
    // Initialize icons after components are loaded
    lucide.createIcons();
  </script>
</body> 


<!-- Start Footer -->
<?php include 'components/footer.php'; ?>  
<!-- End Footer -->