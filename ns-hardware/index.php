<?php
session_start();
require_once 'db.php';

// Handle search functionality
$searchTerm = trim($_GET['search'] ?? '');
$searchQuery = '';
$searchResults = 0;

// Fetch all products with categories (with search filter)
$products = [];
if ($searchTerm) {
  $searchEscaped = mysqli_real_escape_string($conn, $searchTerm);
  $sql = "
    SELECT p.*, c.name AS category_name, s.name AS supplier_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id 
    WHERE p.name LIKE '%$searchEscaped%' 
       OR p.description LIKE '%$searchEscaped%'
       OR p.brand LIKE '%$searchEscaped%'
       OR p.material LIKE '%$searchEscaped%'
       OR c.name LIKE '%$searchEscaped%'
    ORDER BY c.name, p.name
  ";
  $searchQuery = " for \"$searchTerm\"";
} else {
  $sql = "
    SELECT p.*, c.name AS category_name, s.name AS supplier_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id 
    ORDER BY c.name, p.name
  ";
}

$result = mysqli_query($conn, $sql);
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
  }
  $searchResults = count($products);
}

// Fetch categories for navigation
$categories = [];
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
  }
}

$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $isLoggedIn ? $_SESSION['name'] : null;
$userRole   = $isLoggedIn ? $_SESSION['role'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hardware Shop - Quality Tools & Equipment</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="container">
      <div class="nav-brand">
        <h1>🔧 Hardware Shop</h1>
        <p class="tagline">Quality Tools & Equipment for Every Project</p>
      </div>
      
      <nav class="top-nav">
        <?php if ($isLoggedIn): ?>
          <span class="user-info">Welcome, <strong><?php echo htmlspecialchars($userName); ?></strong></span>
          <?php if ($userRole === 'admin'): ?>
            <a href="dashboard.php" class="nav-link admin">Admin Dashboard</a>
          <?php else: ?>
            <a href="order_history.php" class="nav-link">My Orders</a>
            <a href="cart.php" class="nav-link cart">🛒 Cart</a>
          <?php endif; ?>
          <a href="logout.php" class="nav-link">Logout</a>
        <?php else: ?>
          <a href="login.php" class="nav-link">Login / Register</a>
          <a href="cart.php" class="nav-link cart">🛒 Cart</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <h2 style="color: white !important;">Find Your Perfect Tool</h2>
        <p>Discover our comprehensive collection of quality hardware - from hand tools to power equipment</p>
        
        <!-- Beautiful Search Bar -->
        <div class="search-container">
          <form method="GET" action="index.php" class="search-form">
            <div class="search-wrapper">
              <div class="search-icon">🔍</div>
              <input type="text" name="search" placeholder="Search for tools, equipment, fasteners..." 
                     value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" 
                     class="search-input">
              <button type="submit" class="search-button">
                <span>Search</span>
              </button>
            </div>
          </form>
        </div>
        
        <a href="#products" class="cta-button">Shop Now</a>
      </div>
    </div>
  </section>

  <!-- Categories Section -->
  <section class="categories">
    <div class="container">
      <h2>Shop by Category</h2>
      <div class="category-grid">
        <?php foreach ($categories as $category): ?>
          <div class="category-card">
            <h3><?php echo htmlspecialchars($category['name']); ?></h3>
            <p><?php echo htmlspecialchars($category['description']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Products Section -->
  <section id="products" class="products <?php echo $searchTerm ? 'search-results' : ''; ?>">
    <div class="container">
      <h2>Our Collection</h2>
      
      <?php if ($searchTerm): ?>
        <div class="search-highlight">
          <h3>🔍 Search Results<?php echo $searchQuery; ?></h3>
          <p>Found <?php echo $searchResults; ?> product<?php echo $searchResults !== 1 ? 's' : ''; ?> matching your search.</p>
          <?php if ($searchResults === 0): ?>
            <p><a href="index.php" style="color: #74b9ff;">← View all products</a></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      
      <?php if (empty($products)): ?>
        <div class="no-products">
          <?php if ($searchTerm): ?>
            <p>No products found matching "<?php echo htmlspecialchars($searchTerm); ?>". Try a different search term.</p>
            <p><a href="index.php" class="nav-link">View All Products</a></p>
          <?php else: ?>
            <p>No products available at the moment. Check back soon!</p>
            <?php if ($userRole === 'admin'): ?>
              <p><a href="products.php" class="nav-link">Add Products</a></p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="product-grid">
          <?php foreach ($products as $product): ?>
            <div class="product-card">
              <div class="product-image">
                <?php if ($product['image_url']): ?>
                  <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                  <div class="placeholder-image">🔧</div>
                <?php endif; ?>
              </div>
              
              <div class="product-info">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="category"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></p>
                <p class="description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                
                <div class="product-details">
                  <?php if ($product['brand']): ?>
                    <span class="brand">Brand: <?php echo htmlspecialchars($product['brand']); ?></span>
                  <?php endif; ?>
                  <?php if ($product['color']): ?>
                    <span class="color">Color: <?php echo htmlspecialchars($product['color']); ?></span>
                  <?php endif; ?>
                  <?php if ($product['material']): ?>
                    <span class="material">Material: <?php echo htmlspecialchars($product['material']); ?></span>
                  <?php endif; ?>
                </div>
                
                <div class="product-footer">
                  <div class="price-stock">
                    <span class="price">LKR <?php echo number_format($product['price'], 2); ?></span>
                    <span class="stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                      <?php echo $product['stock'] > 0 ? $product['stock'] . ' in stock' : 'Out of stock'; ?>
                    </span>
                  </div>
                  
                  <?php if ($product['stock'] > 0): ?>
                    <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                      <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                      <div class="quantity-controls">
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo (int)$product['stock']; ?>" class="quantity-input">
                        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                      </div>
                    </form>
                  <?php else: ?>
                    <button class="out-of-stock-btn" disabled>Out of Stock</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>Hardware Shop</h3>
          <p>Your premier destination for quality tools and hardware. From hand tools to power equipment, we've got your projects covered.</p>
        </div>
        <div class="footer-section">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="#products">Shop</a></li>
            <li><a href="login.php">Account</a></li>
            <li><a href="cart.php">Cart</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Categories</h4>
          <ul>
            <?php foreach (array_slice($categories, 0, 4) as $category): ?>
              <li><?php echo htmlspecialchars($category['name']); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2024 Hardware Shop. All rights reserved.</p>
      </div>
    </div>
  </footer>
</body>
</html>


