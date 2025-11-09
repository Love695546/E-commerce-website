<?php include '../new-E commerce/components/header.php'; ?>

<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="flex gap-10">
    
    <!-- Sidebar (Filters) -->
    <aside id="filterSidebar" class="hidden md:block w-72 bg-white p-6 shadow-lg rounded-2xl border border-gray-200 space-y-8">
      <h3 class="text-2xl font-semibold text-charcoal mb-6">Filters</h3>

      <!-- Category -->
      <div>
        <h4 class="font-medium mb-3 text-gray-700">Categories</h4>
        <ul class="space-y-2 text-gray-600">
          <li class="flex items-center gap-2"><input type="checkbox"> Sarees</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Suits</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Punjabi Suits</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Kurtis</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Accessories</li>
        </ul>
      </div>

      <!-- Price -->
      <div>
        <h4 class="font-medium mb-3 text-gray-700">Price Range</h4>
        <input type="range" min="0" max="500" class="w-full accent-purple-600">
        <p class="text-sm text-gray-500 mt-2">Up to $500</p>
      </div>

      <!-- Brand -->
      <div>
        <h4 class="font-medium mb-3 text-gray-700">Brands</h4>
        <ul class="space-y-2 text-gray-600">
          <li class="flex items-center gap-2"><input type="checkbox"> FabIndia</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Biba</li>
          <li class="flex items-center gap-2"><input type="checkbox"> Zara</li>
          <li class="flex items-center gap-2"><input type="checkbox"> H&M</li>
        </ul>
      </div>

      <!-- Cloth Type -->
      <div>
        <h4 class="font-medium mb-3 text-gray-700">Cloth Type</h4>
        <div class="flex flex-wrap gap-2">
          <button class="px-3 py-1 border rounded-lg hover:bg-purple-50">Cotton</button>
          <button class="px-3 py-1 border rounded-lg hover:bg-purple-50">Silk</button>
          <button class="px-3 py-1 border rounded-lg hover:bg-purple-50">Georgette</button>
          <button class="px-3 py-1 border rounded-lg hover:bg-purple-50">Wool</button>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
  <main class="flex-1">

  <!-- Header + Filter -->
  <div class="flex items-center justify-between mb-8 md:mb-12">
    <h2 class="text-3xl font-light tracking-wide text-charcoal">Shop All Products</h2>
    <div class="flex items-center gap-4">
      <button id="filterBtn" class="md:hidden border px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
        Filters
      </button>
      <select class="border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500">
        <option>Sort by</option>
        <option>Price: Low to High</option>
        <option>Price: High to Low</option>
        <option>Newest</option>
      </select>
    </div>
  </div>

  <!-- Sarees Section -->
  <section class="mb-16 bg-gradient-to-r from-purple-50 to-white p-8 rounded-2xl shadow-sm">
    <h3 class="text-2xl font-semibold mb-6 text-purple-700">Sarees</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border">
        <img src="https://images.unsplash.com/photo-1601924638867-3ec3e1d2d136?w=400&h=500&fit=crop" 
             alt="Saree" class="w-full h-72 object-cover">
        <div class="p-4">
          <h4 class="font-medium">Elegant Silk Saree</h4>
          <p class="text-gray-600">$199.99</p>
        </div>
      </a>
    </div>
  </section>

  <!-- Suits Section -->
  <section class="mb-16 bg-gradient-to-r from-pink-50 to-white p-8 rounded-2xl shadow-sm">
    <h3 class="text-2xl font-semibold mb-6 text-pink-700">Suits</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border">
        <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400&h=500&fit=crop" 
             alt="Suit" class="w-full h-72 object-cover">
        <div class="p-4">
          <h4 class="font-medium">Trendy Suit</h4>
          <p class="text-gray-600">$149.99</p>
        </div>
      </a>
    </div>
  </section>

  <!-- Punjabi Suits Section -->
  <section class="mb-16 bg-gradient-to-r from-indigo-50 to-white p-8 rounded-2xl shadow-sm">
    <h3 class="text-2xl font-semibold mb-6 text-indigo-700">Punjabi Suits</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <a href="product.php" class="bg-white rounded-xl shadow hover:shadow-xl overflow-hidden border">
        <img src="https://images.unsplash.com/photo-1520975922071-a37d3497bda5?w=400&h=500&fit=crop" 
             alt="Punjabi Suit" class="w-full h-72 object-cover">
        <div class="p-4">
          <h4 class="font-medium">Classic Punjabi Suit</h4>
          <p class="text-gray-600">$129.99</p>
        </div>
      </a>
    </div>
  </section>

</main>
  </div>
</section>

<script>
  // Mobile filter toggle
  const filterBtn = document.getElementById('filterBtn');
  const filterSidebar = document.getElementById('filterSidebar');
  if(filterBtn){
    filterBtn.addEventListener('click', () => {
      filterSidebar.classList.toggle('hidden');
    });
  }
</script>

<?php include '../new-E commerce/components/footer.php'; ?>
